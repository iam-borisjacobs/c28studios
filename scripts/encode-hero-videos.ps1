param(
    [string]$FfmpegPath = "",
    [int]$TargetWidth = 800,
    [int]$TargetHeight = 794,
    [int]$Framerate = 30
)

$ErrorActionPreference = "Stop"

# Resolve FFmpeg binary (PATH first, then known local installs)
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
    throw "FFmpeg not found. Pass -FfmpegPath <path-to-ffmpeg.exe> or install FFmpeg on PATH (e.g. winget install Gyan.FFmpeg)."
}

$repoRoot = Split-Path -Parent $PSScriptRoot
$mediaDir = Join-Path $repoRoot "public\media"
$darkFrames = Join-Path $mediaDir "hero-frames\ezgif-frame-%03d.jpg"
$lightFrames = Join-Path $mediaDir "hero-frames-light\ezgif-frame-%03d.jpg"

if (-not (Test-Path (Join-Path $mediaDir "hero-frames\ezgif-frame-001.jpg"))) {
    throw "Missing dark source sequence at $mediaDir\hero-frames"
}
if (-not (Test-Path (Join-Path $mediaDir "hero-frames-light\ezgif-frame-001.jpg"))) {
    throw "Missing light source sequence at $mediaDir\hero-frames-light"
}

Write-Host "Using FFmpeg: $FfmpegPath"
Write-Host "Output directory: $mediaDir"

# Create exact vertical multiply normalization gradient PNG for light-mode frames
# Matches the 5 stops from the legacy canvas renderer so the background normalizes uniformly to #D1DACF
Add-Type -AssemblyName System.Drawing
$gradPath = Join-Path $env:TEMP "c28-hero-light-grad-$PID.png"
$bmp = New-Object System.Drawing.Bitmap(1066, 1058, [System.Drawing.Imaging.PixelFormat]::Format24bppRgb)
$gfx = [System.Drawing.Graphics]::FromImage($bmp)
$rect = New-Object System.Drawing.Rectangle(0, 0, 1066, 1058)
$brush = New-Object System.Drawing.Drawing2D.LinearGradientBrush(
    (New-Object System.Drawing.Point(0, 0)),
    (New-Object System.Drawing.Point(0, 1058)),
    [System.Drawing.ColorTranslator]::FromHtml("#e7ece6"),
    [System.Drawing.ColorTranslator]::FromHtml("#d5dbd4")
)
$blend = New-Object System.Drawing.Drawing2D.ColorBlend
$blend.Colors = @(
    [System.Drawing.ColorTranslator]::FromHtml("#e7ece6"),
    [System.Drawing.ColorTranslator]::FromHtml("#e5eae4"),
    [System.Drawing.ColorTranslator]::FromHtml("#dee3dd"),
    [System.Drawing.ColorTranslator]::FromHtml("#d6dcd5"),
    [System.Drawing.ColorTranslator]::FromHtml("#d5dbd4")
)
$blend.Positions = @(0.0, 0.25, 0.50, 0.75, 1.0)
$brush.InterpolationColors = $blend
$gfx.FillRectangle($brush, $rect)
$bmp.Save($gradPath, [System.Drawing.Imaging.ImageFormat]::Png)
$brush.Dispose()
$gfx.Dispose()
$bmp.Dispose()

try {
    $darkVf = "crop=1066:1058:10:10,scale=${TargetWidth}:${TargetHeight}:flags=lanczos"
    $lightFilterComplex = "[0:v]crop=1066:1058:10:10,format=rgb24[base];[1:v]format=rgb24[grad];[base][grad]blend=all_mode=multiply:shortest=1,scale=${TargetWidth}:${TargetHeight}:flags=lanczos,format=yuv420p[out]"
    $lightPosterFilter = "[0:v]crop=1066:1058:10:10,format=rgb24[base];[1:v]format=rgb24[grad];[base][grad]blend=all_mode=multiply,scale=${TargetWidth}:${TargetHeight}:flags=lanczos[out]"

    # 1. Dark Posters (WebP + JPG)
    Write-Host "[1/6] Encoding dark posters..."
    & $FfmpegPath -y -hide_banner -loglevel warning -i (Join-Path $mediaDir "hero-frames\ezgif-frame-001.jpg") -vf $darkVf -c:v libwebp -quality 78 (Join-Path $mediaDir "hero-cubes-dark-poster.webp")
    if ($LASTEXITCODE -ne 0) { throw "Failed dark WebP poster" }
    & $FfmpegPath -y -hide_banner -loglevel warning -i (Join-Path $mediaDir "hero-frames\ezgif-frame-001.jpg") -vf $darkVf -q:v 6 (Join-Path $mediaDir "hero-cubes-dark-poster.jpg")
    if ($LASTEXITCODE -ne 0) { throw "Failed dark JPG poster" }

    # 2. Dark MP4 (H.264 High +faststart)
    Write-Host "[2/6] Encoding hero-cubes-dark.mp4 (H.264)..."
    & $FfmpegPath -y -hide_banner -loglevel warning -framerate $Framerate -i $darkFrames -vf "${darkVf},format=yuv420p" -c:v libx264 -profile:v high -level 4.1 -preset slow -crf 27 -pix_fmt yuv420p -colorspace bt709 -color_primaries bt709 -color_trc bt709 -movflags +faststart -an (Join-Path $mediaDir "hero-cubes-dark.mp4")
    if ($LASTEXITCODE -ne 0) { throw "Failed dark MP4" }

    # 3. Dark WebM (VP9)
    Write-Host "[3/6] Encoding hero-cubes-dark.webm (VP9)..."
    & $FfmpegPath -y -hide_banner -loglevel warning -framerate $Framerate -i $darkFrames -vf "${darkVf},format=yuv420p" -c:v libvpx-vp9 -b:v 0 -crf 39 -deadline good -cpu-used 3 -row-mt 1 -pix_fmt yuv420p -colorspace bt709 -color_primaries bt709 -color_trc bt709 -an (Join-Path $mediaDir "hero-cubes-dark.webm")
    if ($LASTEXITCODE -ne 0) { throw "Failed dark WebM" }

    # 4. Light Posters (WebP + JPG, with baked multiply normalization)
    Write-Host "[4/6] Encoding light posters..."
    & $FfmpegPath -y -hide_banner -loglevel warning -i (Join-Path $mediaDir "hero-frames-light\ezgif-frame-001.jpg") -i $gradPath -filter_complex $lightPosterFilter -map "[out]" -c:v libwebp -quality 78 (Join-Path $mediaDir "hero-cubes-light-poster.webp")
    if ($LASTEXITCODE -ne 0) { throw "Failed light WebP poster" }
    & $FfmpegPath -y -hide_banner -loglevel warning -i (Join-Path $mediaDir "hero-frames-light\ezgif-frame-001.jpg") -i $gradPath -filter_complex $lightPosterFilter -map "[out]" -q:v 6 (Join-Path $mediaDir "hero-cubes-light-poster.jpg")
    if ($LASTEXITCODE -ne 0) { throw "Failed light JPG poster" }

    # 5. Light MP4 (H.264 High +faststart)
    Write-Host "[5/6] Encoding hero-cubes-light.mp4 (H.264)..."
    & $FfmpegPath -y -hide_banner -loglevel warning -framerate $Framerate -i $lightFrames -loop 1 -framerate $Framerate -i $gradPath -filter_complex $lightFilterComplex -map "[out]" -frames:v 235 -c:v libx264 -profile:v high -level 4.1 -preset slow -crf 27 -pix_fmt yuv420p -colorspace bt709 -color_primaries bt709 -color_trc bt709 -movflags +faststart -an (Join-Path $mediaDir "hero-cubes-light.mp4")
    if ($LASTEXITCODE -ne 0) { throw "Failed light MP4" }

    # 6. Light WebM (VP9)
    Write-Host "[6/6] Encoding hero-cubes-light.webm (VP9)..."
    & $FfmpegPath -y -hide_banner -loglevel warning -framerate $Framerate -i $lightFrames -loop 1 -framerate $Framerate -i $gradPath -filter_complex $lightFilterComplex -map "[out]" -frames:v 235 -c:v libvpx-vp9 -b:v 0 -crf 39 -deadline good -cpu-used 3 -row-mt 1 -pix_fmt yuv420p -colorspace bt709 -color_primaries bt709 -color_trc bt709 -an (Join-Path $mediaDir "hero-cubes-light.webm")
    if ($LASTEXITCODE -ne 0) { throw "Failed light WebM" }

    Write-Host "Done! Generated asset sizes:"
    Get-ChildItem -Path $mediaDir -Filter "hero-cubes-*" | Select-Object Name, @{Name='KB';Expression={[math]::Round($_.Length/1KB,1)}} | Format-Table -AutoSize
} finally {
    if (Test-Path $gradPath) {
        Remove-Item -Force $gradPath
    }
}
