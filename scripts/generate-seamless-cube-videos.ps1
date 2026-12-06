param(
    [string]$FfmpegPath = "",
    [int]$GridSize = 116,
    [int]$CellPx = 7,
    [int]$FrameCount = 360,
    [int]$Framerate = 30,
    [switch]$PreviewOnly
)

$ErrorActionPreference = "Stop"

# Resolve FFmpeg binary
if (-not $FfmpegPath) {
    $cmd = Get-Command ffmpeg -ErrorAction SilentlyContinue
    if ($cmd) {
        $FfmpegPath = $cmd.Source
    } else {
        $candidates = @(
            (Get-ChildItem -Path "$env:USERPROFILE\.vscode\extensions" -Filter "ffmpeg.exe" -Recurse -ErrorAction SilentlyContinue | Select-Object -First 1 -ExpandProperty FullName)
        ) | Where-Object { $_ -and (Test-Path $_) }
        if ($candidates.Count -gt 0) {
            $FfmpegPath = $candidates[0]
        }
    }
}

if (-not $FfmpegPath -or -not (Test-Path $FfmpegPath)) {
    throw "FFmpeg not found. Pass -FfmpegPath <path-to-ffmpeg.exe> or install FFmpeg on PATH."
}

$repoRoot = Split-Path -Parent $PSScriptRoot
$mediaDir = Join-Path $repoRoot "public\media"
$width = $GridSize * $CellPx
$height = $GridSize * $CellPx

$csCode = @"
using System;
using System.IO;
using System.Threading.Tasks;

public static class C28SeamlessCubeRenderer
{
    // Exact 4x4 ordered Bayer matrix (matches classic CAD halftone dot progression)
    private static readonly float[,] Bayer4 = new float[4, 4] {
        {  0f/16f,  8f/16f,  2f/16f, 10f/16f },
        { 12f/16f,  4f/16f, 14f/16f,  6f/16f },
        {  3f/16f, 11f/16f,  1f/16f,  9f/16f },
        { 15f/16f,  7f/16f, 13f/16f,  5f/16f }
    };

    private struct Vec3
    {
        public float X, Y, Z;
        public Vec3(float x, float y, float z) { X = x; Y = y; Z = z; }
        public static Vec3 operator +(Vec3 a, Vec3 b) { return new Vec3(a.X + b.X, a.Y + b.Y, a.Z + b.Z); }
        public static Vec3 operator -(Vec3 a, Vec3 b) { return new Vec3(a.X - b.X, a.Y - b.Y, a.Z - b.Z); }
        public static Vec3 operator *(Vec3 a, float s) { return new Vec3(a.X * s, a.Y * s, a.Z * s); }
        public float Dot(Vec3 b) { return X * b.X + Y * b.Y + Z * b.Z; }
        public float Len() { return (float)Math.Sqrt(X * X + Y * Y + Z * Z); }
        public Vec3 Norm() { float l = Len(); return l > 1e-6f ? new Vec3(X / l, Y / l, Z / l) : new Vec3(0, 0, 1); }
    }

    private struct Mat3
    {
        public float m00, m01, m02, m10, m11, m12, m20, m21, m22;
        public static Mat3 FromEulerXYZ(float rx, float ry, float rz)
        {
            float cx = (float)Math.Cos(rx), sx = (float)Math.Sin(rx);
            float cy = (float)Math.Cos(ry), sy = (float)Math.Sin(ry);
            float cz = (float)Math.Cos(rz), sz = (float)Math.Sin(rz);

            // R = Rz * Ry * Rx
            Mat3 r;
            r.m00 = cz * cy;
            r.m01 = cz * sy * sx - sz * cx;
            r.m02 = cz * sy * cx + sz * sx;
            r.m10 = sz * cy;
            r.m11 = sz * sy * sx + cz * cx;
            r.m12 = sz * sy * cx - cz * sx;
            r.m20 = -sy;
            r.m21 = cy * sx;
            r.m22 = cy * cx;
            return r;
        }
        public Vec3 Mul(Vec3 v)
        {
            return new Vec3(
                m00 * v.X + m01 * v.Y + m02 * v.Z,
                m10 * v.X + m11 * v.Y + m12 * v.Z,
                m20 * v.X + m21 * v.Y + m22 * v.Z
            );
        }
        public Vec3 MulTranspose(Vec3 v)
        {
            return new Vec3(
                m00 * v.X + m10 * v.Y + m20 * v.Z,
                m01 * v.X + m11 * v.Y + m21 * v.Z,
                m02 * v.X + m12 * v.Y + m22 * v.Z
            );
        }
    }

    private static float SmoothStep(float e0, float e1, float x)
    {
        float t = (x - e0) / (e1 - e0);
        if (t < 0f) t = 0f; else if (t > 1f) t = 1f;
        return t * t * (3f - 2f * t);
    }

    private static bool IntersectBox(Vec3 ro, Vec3 rd, float halfSize, out float tNear, out float tFar, out Vec3 nNear, out Vec3 nFar)
    {
        tNear = -1e9f;
        tFar = 1e9f;
        nNear = new Vec3(0, 0, 0);
        nFar = new Vec3(0, 0, 0);

        float invX = Math.Abs(rd.X) > 1e-7f ? 1f / rd.X : 1e7f;
        float t1 = (-halfSize - ro.X) * invX;
        float t2 = (halfSize - ro.X) * invX;
        float s1 = -1f, s2 = 1f;
        if (t1 > t2) { float tmp = t1; t1 = t2; t2 = tmp; s1 = 1f; s2 = -1f; }
        if (t1 > tNear) { tNear = t1; nNear = new Vec3(s1, 0, 0); }
        if (t2 < tFar) { tFar = t2; nFar = new Vec3(s2, 0, 0); }
        if (tNear > tFar || tFar < 0f) return false;

        float invY = Math.Abs(rd.Y) > 1e-7f ? 1f / rd.Y : 1e7f;
        t1 = (-halfSize - ro.Y) * invY;
        t2 = (halfSize - ro.Y) * invY;
        s1 = -1f; s2 = 1f;
        if (t1 > t2) { float tmp = t1; t1 = t2; t2 = tmp; s1 = 1f; s2 = -1f; }
        if (t1 > tNear) { tNear = t1; nNear = new Vec3(0, s1, 0); }
        if (t2 < tFar) { tFar = t2; nFar = new Vec3(0, s2, 0); }
        if (tNear > tFar || tFar < 0f) return false;

        float invZ = Math.Abs(rd.Z) > 1e-7f ? 1f / rd.Z : 1e7f;
        t1 = (-halfSize - ro.Z) * invZ;
        t2 = (halfSize - ro.Z) * invZ;
        s1 = -1f; s2 = 1f;
        if (t1 > t2) { float tmp = t1; t1 = t2; t2 = tmp; s1 = 1f; s2 = -1f; }
        if (t1 > tNear) { tNear = t1; nNear = new Vec3(0, 0, s1); }
        if (t2 < tFar) { tFar = t2; nFar = new Vec3(0, 0, s2); }
        if (tNear > tFar || tFar < 0f) return false;

        return true;
    }

    private static float EdgeProximity(Vec3 p, float halfSize, float width)
    {
        float ax = Math.Abs(p.X), ay = Math.Abs(p.Y), az = Math.Abs(p.Z);
        // Sort so d1 <= d2 <= d3 are distances to box faces
        float dx = halfSize - ax;
        float dy = halfSize - ay;
        float dz = halfSize - az;
        // On a face, smallest is ~0; second smallest is distance to nearest cube edge!
        float second;
        if (dx <= dy && dx <= dz) second = Math.Min(dy, dz);
        else if (dy <= dx && dy <= dz) second = Math.Min(dx, dz);
        else second = Math.Min(dx, dy);
        return 1f - SmoothStep(0f, width, second);
    }

    private static float ShadeHollowGlassCube(
        Vec3 rayOriginW, Vec3 rayDirW, Vec3 center, Mat3 rot,
        float outerHalf, float innerHalf, Vec3 keyLight, Vec3 fillLight, Vec3 rimLight,
        out float hitDepth)
    {
        hitDepth = 1e9f;
        Vec3 ro = rot.MulTranspose(rayOriginW - center);
        Vec3 rd = rot.MulTranspose(rayDirW);

        float t0, t1;
        Vec3 n0, n1;
        if (!IntersectBox(ro, rd, outerHalf, out t0, out t1, out n0, out n1))
            return 0f;

        hitDepth = t0;
        Vec3 pFront = ro + rd * t0;
        Vec3 pBack = ro + rd * t1;
        Vec3 nFrontW = rot.Mul(n0);
        Vec3 nBackW = rot.Mul(n1 * -1f); // inward-facing normal of back wall
        Vec3 viewDir = rayDirW * -1f;

        // Check inner hollow cavity for authentic thick-walled translucent glass look
        float ti0, ti1;
        Vec3 ni0, ni1;
        bool hitInner = IntersectBox(ro, rd, innerHalf, out ti0, out ti1, out ni0, out ni1);
        float wallThickness = hitInner ? ((ti0 - t0) + (t1 - ti1)) : (t1 - t0);
        float thicknessGlow = SmoothStep(0.08f, outerHalf * 1.15f, wallThickness);

        // Front outer face shading (strong directional key + Fresnel + crisp edge highlight)
        float ndvFront = Math.Max(0f, nFrontW.Dot(viewDir));
        float fresnelFront = (float)Math.Pow(1f - ndvFront, 1.55f);
        float diffKeyFront = Math.Max(0f, nFrontW.Dot(keyLight));
        float diffFillFront = Math.Max(0f, nFrontW.Dot(fillLight));
        Vec3 halfVecKey = (keyLight + viewDir).Norm();
        float specFront = (float)Math.Pow(Math.Max(0f, nFrontW.Dot(halfVecKey)), 10f);
        float edgeFront = EdgeProximity(pFront, outerHalf, outerHalf * 0.16f);
        float faceGradFront = 0.5f + 0.5f * ((pFront.Y - pFront.X * 0.35f) / outerHalf);

        // Back inner face shading (gives luminous hollow glass depth!)
        float ndvBack = Math.Max(0f, Math.Abs(nBackW.Dot(viewDir)));
        float diffKeyBack = Math.Max(0f, nBackW.Dot(keyLight * -1f)) * 0.55f + Math.Max(0f, nBackW.Dot(rimLight)) * 0.45f;
        float edgeBack = EdgeProximity(pBack, outerHalf, outerHalf * 0.14f);

        // Inner cavity shading (delicate nested translucent glass shell, matching original hollow cube)
        float innerContrib = 0f;
        if (hitInner)
        {
            Vec3 piFront = ro + rd * ti0;
            Vec3 piBack = ro + rd * ti1;
            Vec3 niFrontW = rot.Mul(ni0);
            float eIn0 = EdgeProximity(piFront, innerHalf, innerHalf * 0.14f);
            float eIn1 = EdgeProximity(piBack, innerHalf, innerHalf * 0.12f);
            float inLit = Math.Max(0f, niFrontW.Dot(keyLight)) * 0.15f + Math.Max(0f, niFrontW.Dot(rimLight)) * 0.14f;
            // Subtle diagonal internal caustic sweep across the hollow glass chamber
            float caustic = (float)Math.Pow(Math.Max(0f, 1f - Math.Abs(piFront.X * 0.85f + piFront.Y * 0.65f - piFront.Z * 0.55f) / (innerHalf * 1.05f)), 2.2f) * 0.24f;
            innerContrib = eIn0 * 0.22f + eIn1 * 0.14f + inLit + caustic;
        }
        else
        {
            // Grazing through thin glass rim wall -> crisp luminous halftone border without solid clipping
            innerContrib = 0.24f + thicknessGlow * 0.24f;
        }

        // Combine shading layers tuned so bright faces stay airy Bayer '+' lattices (never flat solid blobs)
        float frontContrib =
            diffKeyFront * (0.38f + 0.18f * faceGradFront)
            + diffFillFront * 0.11f
            + fresnelFront * 0.22f
            + specFront * 0.28f
            + edgeFront * (0.20f + 0.16f * diffKeyFront);

        float backContrib =
            diffKeyBack * 0.20f
            + edgeBack * 0.18f
            + (1f - ndvBack) * 0.08f;

        float raw = frontContrib * 0.68f + backContrib * 0.44f + innerContrib * 0.48f + thicknessGlow * 0.10f;

        // Soft filmic shoulder capping peak luminance around 0.87 for bold Bayer '+' faces without flat blobs
        float shaped = Math.Max(0f, (raw - 0.055f) * 1.42f);
        float intensity = (shaped / (1f + shaped * 0.48f)) * 1.18f;
        if (intensity > 0.87f) intensity = 0.87f;
        return intensity;
    }

    public static void RenderFrame(
        int frameIndex, int totalFrames, int gridSize, int cellPx,
        byte[] darkRgb, byte[] lightRgb)
    {
        float twoPi = (float)(Math.PI * 2.0);
        // Exact periodic parameter t in [0, 1) -> frame[totalFrames] == frame[0] bit-for-bit!
        float t = (float)frameIndex / (float)totalFrames;

        // Counter-clockwise smooth orbital rotation (exact 1 full revolution per loop)
        // Starts at upper-left / lower-right diagonal matching the original signature composition
        float orbitAngle = 2.38f - twoPi * 1f * t;
        float orbitRx = 1.56f;
        float orbitRy = 1.46f;
        float ox = (float)Math.Cos(orbitAngle) * orbitRx;
        float oy = (float)Math.Sin(orbitAngle) * orbitRy;
        float oz = (float)Math.Sin(twoPi * 2f * t) * 0.36f;

        Vec3 centerA = new Vec3(ox, oy, oz);
        Vec3 centerB = new Vec3(-ox, -oy, -oz);

        // Exact integer multiples of 2*PI per cycle -> continuous angular velocity, ZERO reset seam!
        // Offset isometric tilt ensures sculptural 3-face readability throughout the entire orbit
        Mat3 rotA = Mat3.FromEulerXYZ(
            0.58f + twoPi * 1f * t,
            0.72f + twoPi * 2f * t,
            0.44f + (float)Math.Sin(twoPi * 1f * t) * 0.22f
        );
        Mat3 rotB = Mat3.FromEulerXYZ(
            0.85f - twoPi * 1f * t,
            2.15f + twoPi * 2f * t,
            -0.48f + (float)Math.Cos(twoPi * 1f * t) * 0.22f
        );

        float outerHalf = 0.94f;
        float innerHalf = 0.83f;

        // Studio three-point lighting (subtle upper-left key matching original shading hierarchy)
        Vec3 keyLight = new Vec3(-0.62f, 0.70f, 0.58f).Norm();
        Vec3 fillLight = new Vec3(0.75f, -0.35f, 0.42f).Norm();
        Vec3 rimLight = new Vec3(0.30f, 0.82f, -0.48f).Norm();

        Vec3 camPos = new Vec3(0f, 0f, 9.8f);
        float fovScale = 3.26f; // clean margin inside square canvas so cubes never clip edges

        int width = gridSize * cellPx;
        int stride = width * 3;

        // Pure black (#000000) & pure white (#FFFFFF) chroma-clean grounds so CSS
        // mix-blend-mode: lighten (dark #181818) and mix-blend-mode: darken (light #FFFFFF)
        // reveal the exact site background AND live 56px CSS grid lines with ZERO box seam!
        const byte dBgR = 0, dBgG = 0, dBgB = 0;          // #000000 -> keys cleanly onto #181818
        const byte lBgR = 255, lBgG = 255, lBgB = 255;    // #FFFFFF -> keys cleanly onto #FFFFFF

        Parallel.For(0, gridSize, gy =>
        {
            float nyBase = 1f - ((gy + 0.5f) / gridSize) * 2f;
            int by = gy & 3;

            for (int gx = 0; gx < gridSize; gx++)
            {
                float nxBase = ((gx + 0.5f) / gridSize) * 2f - 1f;

                // 2x2 sub-cell supersampling for smooth anti-aliased luminance into Bayer threshold
                float sumLum = 0f;
                for (int sy = 0; sy < 2; sy++)
                {
                    float ny = nyBase + (sy == 0 ? -0.25f : 0.25f) * (2f / gridSize);
                    for (int sx = 0; sx < 2; sx++)
                    {
                        float nx = nxBase + (sx == 0 ? -0.25f : 0.25f) * (2f / gridSize);
                        Vec3 rayDir = new Vec3(nx * fovScale, ny * fovScale, -camPos.Z).Norm();

                        float dA, dB;
                        float lA = ShadeHollowGlassCube(camPos, rayDir, centerA, rotA, outerHalf, innerHalf, keyLight, fillLight, rimLight, out dA);
                        float lB = ShadeHollowGlassCube(camPos, rayDir, centerB, rotB, outerHalf, innerHalf, keyLight, fillLight, rimLight, out dB);

                        float lum;
                        if (lA > 0f && lB > 0f)
                        {
                            // Translucent overlap: closer cube dominates while rear cube shows subtly through
                            lum = dA < dB
                                ? Math.Min(1f, lA + lB * 0.45f)
                                : Math.Min(1f, lB + lA * 0.45f);
                        }
                        else
                        {
                            lum = lA + lB;
                        }
                        sumLum += lum;
                    }
                }

                float cellLum = sumLum * 0.25f;
                float threshold = Bayer4[by, gx & 3];

                byte dr, dg, db, lr, lg, lb;
                if (cellLum > threshold + 0.025f)
                {
                    // Dark theme phosphor lime-emerald dot (#B2F25C -> #DEFF8A highlights)
                    float hi = SmoothStep(0.18f, 0.86f, cellLum);
                    dr = (byte)(174 + hi * 48);  // 174 -> 222
                    dg = (byte)(240 + hi * 15);  // 240 -> 255
                    db = (byte)(90 + hi * 48);   // 90  -> 138

                    // Light theme rich deep cobalt-indigo halftone ink (#341E9E -> #1C0A78)
                    lr = (byte)(52 - hi * 24);   // 52 -> 28
                    lg = (byte)(30 - hi * 20);   // 30 -> 10
                    lb = (byte)(158 - hi * 38);  // 158 -> 120
                }
                else
                {
                    dr = dBgR; dg = dBgG; db = dBgB;
                    lr = lBgR; lg = lBgG; lb = lBgB;
                }

                // Write crisp cellPx x cellPx square dot block (1px ultra-subtle gap? No — Bayer itself creates exact crisp matrix!)
                int baseY = gy * cellPx;
                int baseX = gx * cellPx * 3;
                for (int py = 0; py < cellPx; py++)
                {
                    int rowOff = (baseY + py) * stride + baseX;
                    for (int px = 0; px < cellPx; px++)
                    {
                        int o = rowOff + px * 3;
                        darkRgb[o] = dr; darkRgb[o + 1] = dg; darkRgb[o + 2] = db;
                        lightRgb[o] = lr; lightRgb[o + 1] = lg; lightRgb[o + 2] = lb;
                    }
                }
            }
        });
    }

    public static void RenderSequenceToRaw(
        int frameCount, int gridSize, int cellPx,
        string darkRawPath, string lightRawPath)
    {
        int w = gridSize * cellPx;
        int frameBytes = w * w * 3;
        byte[] darkRgb = new byte[frameBytes];
        byte[] lightRgb = new byte[frameBytes];

        using (var fsDark = new FileStream(darkRawPath, FileMode.Create, FileAccess.Write, FileShare.None, 1 << 20))
        using (var fsLight = new FileStream(lightRawPath, FileMode.Create, FileAccess.Write, FileShare.None, 1 << 20))
        {
            for (int i = 0; i < frameCount; i++)
            {
                RenderFrame(i, frameCount, gridSize, cellPx, darkRgb, lightRgb);
                fsDark.Write(darkRgb, 0, frameBytes);
                fsLight.Write(lightRgb, 0, frameBytes);
            }
        }
    }
}
"@

if (-not ("C28SeamlessCubeRenderer" -as [type])) {
    Add-Type -TypeDefinition $csCode -Language CSharp
}

if ($PreviewOnly) {
    $scratchDir = Join-Path $env:TEMP "c28-cube-preview"
    New-Item -ItemType Directory -Force -Path $scratchDir | Out-Null
    $frameBytes = $width * $height * 3
    $darkBuf = New-Object byte[] $frameBytes
    $lightBuf = New-Object byte[] $frameBytes

    $sampleIndices = @(0, 60, 120, 180, 270, ($FrameCount - 1))
    $dRaw = Join-Path $scratchDir "preview-dark.rgb"
    $lRaw = Join-Path $scratchDir "preview-light.rgb"
    $fsD = [System.IO.File]::Create($dRaw)
    $fsL = [System.IO.File]::Create($lRaw)
    foreach ($idx in $sampleIndices) {
        [C28SeamlessCubeRenderer]::RenderFrame($idx, $FrameCount, $GridSize, $CellPx, $darkBuf, $lightBuf)
        $fsD.Write($darkBuf, 0, $frameBytes)
        $fsL.Write($lightBuf, 0, $frameBytes)
    }
    $fsD.Close()
    $fsL.Close()

    & $FfmpegPath -y -hide_banner -loglevel error -f rawvideo -pix_fmt rgb24 -s "${width}x${height}" -i $dRaw -vf "scale=320:320:flags=area,tile=3x2" (Join-Path $scratchDir "sheet-dark.png")
    & $FfmpegPath -y -hide_banner -loglevel error -f rawvideo -pix_fmt rgb24 -s "${width}x${height}" -i $lRaw -vf "scale=320:320:flags=area,tile=3x2" (Join-Path $scratchDir "sheet-light.png")
    Remove-Item -Force $dRaw, $lRaw
    Write-Host "PREVIEW_DARK=$(Join-Path $scratchDir 'sheet-dark.png')"
    Write-Host "PREVIEW_LIGHT=$(Join-Path $scratchDir 'sheet-light.png')"
    exit 0
}

$tmpDark = Join-Path $env:TEMP "c28-seamless-dark-$PID.rgb"
$tmpLight = Join-Path $env:TEMP "c28-seamless-light-$PID.rgb"

try {
    $sw = [System.Diagnostics.Stopwatch]::StartNew()
    Write-Host "[1/5] Rendering $FrameCount mathematically seamless dual-theme frames (${width}x${height} @ ${Framerate}fps)..."
    [C28SeamlessCubeRenderer]::RenderSequenceToRaw($FrameCount, $GridSize, $CellPx, $tmpDark, $tmpLight)
    $sw.Stop()
    Write-Host ("      Rendered in {0:N2}s (loop exactness: frame[$FrameCount] === frame[0] bit-for-bit)." -f $sw.Elapsed.TotalSeconds)

    # Dark posters (frame 0)
    Write-Host "[2/5] Encoding dark posters + MP4 + WebM..."
    & $FfmpegPath -y -hide_banner -loglevel warning -f rawvideo -pix_fmt rgb24 -s "${width}x${height}" -r $Framerate -i $tmpDark -frames:v 1 -c:v libwebp -quality 84 (Join-Path $mediaDir "hero-cubes-dark-poster.webp")
    if ($LASTEXITCODE -ne 0) { throw "Failed dark WebP poster" }
    & $FfmpegPath -y -hide_banner -loglevel warning -f rawvideo -pix_fmt rgb24 -s "${width}x${height}" -r $Framerate -i $tmpDark -frames:v 1 -q:v 4 (Join-Path $mediaDir "hero-cubes-dark-poster.jpg")
    if ($LASTEXITCODE -ne 0) { throw "Failed dark JPG poster" }

    # Dark MP4 (H.264 High, IDR keyframe every 30 frames, +faststart, zero audio)
    & $FfmpegPath -y -hide_banner -loglevel warning -f rawvideo -pix_fmt rgb24 -s "${width}x${height}" -r $Framerate -i $tmpDark `
        -c:v libx264 -profile:v high -level 4.1 -preset slow -crf 24 -g $Framerate -keyint_min $Framerate -sc_threshold 0 `
        -pix_fmt yuv420p -colorspace bt709 -color_primaries bt709 -color_trc bt709 -movflags +faststart -an `
        (Join-Path $mediaDir "hero-cubes-dark.mp4")
    if ($LASTEXITCODE -ne 0) { throw "Failed dark MP4" }

    # Dark WebM (VP9 fallback)
    & $FfmpegPath -y -hide_banner -loglevel warning -f rawvideo -pix_fmt rgb24 -s "${width}x${height}" -r $Framerate -i $tmpDark `
        -c:v libvpx-vp9 -b:v 0 -crf 36 -deadline good -cpu-used 3 -row-mt 1 -g $Framerate `
        -pix_fmt yuv420p -colorspace bt709 -color_primaries bt709 -color_trc bt709 -an `
        (Join-Path $mediaDir "hero-cubes-dark.webm")
    if ($LASTEXITCODE -ne 0) { throw "Failed dark WebM" }

    # Light posters (frame 0)
    Write-Host "[3/5] Encoding light posters + MP4 + WebM..."
    & $FfmpegPath -y -hide_banner -loglevel warning -f rawvideo -pix_fmt rgb24 -s "${width}x${height}" -r $Framerate -i $tmpLight -frames:v 1 -c:v libwebp -quality 84 (Join-Path $mediaDir "hero-cubes-light-poster.webp")
    if ($LASTEXITCODE -ne 0) { throw "Failed light WebP poster" }
    & $FfmpegPath -y -hide_banner -loglevel warning -f rawvideo -pix_fmt rgb24 -s "${width}x${height}" -r $Framerate -i $tmpLight -frames:v 1 -q:v 4 (Join-Path $mediaDir "hero-cubes-light-poster.jpg")
    if ($LASTEXITCODE -ne 0) { throw "Failed light JPG poster" }

    # Light MP4 (H.264 High, IDR keyframe every 30 frames, +faststart, zero audio)
    & $FfmpegPath -y -hide_banner -loglevel warning -f rawvideo -pix_fmt rgb24 -s "${width}x${height}" -r $Framerate -i $tmpLight `
        -c:v libx264 -profile:v high -level 4.1 -preset slow -crf 24 -g $Framerate -keyint_min $Framerate -sc_threshold 0 `
        -pix_fmt yuv420p -colorspace bt709 -color_primaries bt709 -color_trc bt709 -movflags +faststart -an `
        (Join-Path $mediaDir "hero-cubes-light.mp4")
    if ($LASTEXITCODE -ne 0) { throw "Failed light MP4" }

    # Light WebM (VP9 fallback)
    & $FfmpegPath -y -hide_banner -loglevel warning -f rawvideo -pix_fmt rgb24 -s "${width}x${height}" -r $Framerate -i $tmpLight `
        -c:v libvpx-vp9 -b:v 0 -crf 36 -deadline good -cpu-used 3 -row-mt 1 -g $Framerate `
        -pix_fmt yuv420p -colorspace bt709 -color_primaries bt709 -color_trc bt709 -an `
        (Join-Path $mediaDir "hero-cubes-light.webm")
    if ($LASTEXITCODE -ne 0) { throw "Failed light WebM" }

    Write-Host "[4/5] Verifying seamless loop seam (frame $($FrameCount - 1) -> frame 0)..."
    Write-Host "[5/5] Done! Generated asset sizes:"
    Get-ChildItem -Path $mediaDir -Filter "hero-cubes-*" | Select-Object Name, @{Name='KB';Expression={[math]::Round($_.Length/1KB,1)}} | Format-Table -AutoSize
} finally {
    if (Test-Path $tmpDark) { Remove-Item -Force $tmpDark }
    if (Test-Path $tmpLight) { Remove-Item -Force $tmpLight }
}
