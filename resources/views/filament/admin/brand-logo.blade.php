@php
    $logoPath = '';
    try {
        $logoPath = trim((string) \App\Models\SiteSetting::getValue('brand.logo_top', ''));
    } catch (\Throwable) {
        $logoPath = '';
    }

    $logoUrl = asset('favicon.png');
    if ($logoPath !== '') {
        if (str_starts_with($logoPath, 'http://') || str_starts_with($logoPath, 'https://') || str_starts_with($logoPath, '/')) {
            $logoUrl = $logoPath;
        } elseif (file_exists(public_path('storage/' . ltrim($logoPath, '/')))) {
            $logoUrl = asset('storage/' . ltrim($logoPath, '/'));
        }
    }
@endphp

<div class="flex items-center gap-2.5 select-none">
    <img
        src="{{ $logoUrl }}"
        alt="C28 Studios Logo"
        class="h-8 w-8 object-contain shrink-0 rounded-md"
    />
    <div class="flex items-center gap-2 leading-none">
        <span class="text-base font-extrabold tracking-tight text-gray-950 dark:text-white">
            C28 Control Plane
        </span>
        <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-mono font-bold uppercase tracking-wider bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 ring-1 ring-emerald-500/30">
            Studio CMS
        </span>
    </div>
</div>
