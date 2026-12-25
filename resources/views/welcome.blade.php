@extends('layouts.app')

@php
    $heroBadge = $settings['hero.badge'] ?? 'C28 — SOFTWARE & CLOUD ENGINEERING';
    $heroHeadline = $settings['hero.headline'] ?? 'We Build Digital Products & Help Teams Deploy, Secure, and Operate Them Reliably.';
    $heroSubheadline = $settings['hero.subheadline'] ?? 'Instead of hiring separate people for application code, server configuration, CI/CD automation, and security, partner with one connected engineering studio built for startup founders, small SaaS teams, and growing businesses.';
    $brandStatement = $settings['brand.statement'] ?? 'We build digital products and help teams deploy, secure, and operate them reliably.';

    $seoBrandName = (string) ($settings['brand.name'] ?? 'C28 — Software & Cloud Engineering');
    $seoEmail = (string) ($settings['contact.email'] ?? 'contact@c28studios.dev');
    $seoPhone = (string) ($settings['contact.phone'] ?? '803 3880 229');
    $seoSiteUrl = rtrim((string) config('app.url', 'https://www.c28studios.dev'), '/');

    $founderName = trim((string) ($settings['founder.name'] ?? 'Boris Jacobs')) ?: 'Boris Jacobs';
    $founderRole = trim((string) ($settings['founder.role'] ?? 'Founder & Lead Software / Cloud Engineer'));
    $founderBio = trim((string) ($settings['founder.bio'] ?? 'C28 Studios is a founder-led software and cloud engineering studio focused on helping startups and growing businesses build, deploy, and operate reliable digital products.'));
    $founderBackground = trim((string) ($settings['founder.background'] ?? 'Founded by a software developer with hands-on web application development experience and a primary focus on cloud infrastructure, Docker containerization, CI/CD automation, and practical DevSecOps.'));
    $founderPhoto = trim((string) ($settings['founder.photo'] ?? ''));
    $founderPhotoUrl = $founderPhoto !== ''
        ? (str_starts_with($founderPhoto, 'http://') || str_starts_with($founderPhoto, 'https://') || str_starts_with($founderPhoto, '/') ? $founderPhoto : asset('storage/' . ltrim($founderPhoto, '/')))
        : '';
    $founderLinks = \App\Http\Controllers\Public\HomeController::resolveFounderLinks($settings);
    $founderSameAs = collect($founderLinks)
        ->pluck('url')
        ->filter(fn (string $url): bool => str_starts_with(strtolower($url), 'http://') || str_starts_with(strtolower($url), 'https://'))
        ->values()
        ->all();

    $coreServices = $services->filter(fn ($s) => in_array($s->tier, ['primary', 'secondary'], true))->values();
    $supportingServices = $services->filter(fn ($s) => ! in_array($s->tier, ['primary', 'secondary'], true))->values();

    $workTypeBadgeClass = static function (string $workType): string {
        return match ($workType) {
            'client_production' => 'bg-emerald-500/20 text-neon-400 border border-emerald-500/40',
            'engineering_project' => 'bg-indigo-500/20 text-indigo-300 border border-indigo-400/35',
            'technical_research' => 'bg-amber-500/15 text-amber-300 border border-amber-400/35',
            default => 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30',
        };
    };

    $serviceCatalogItems = $services->map(fn ($s) => [
        '@type' => 'Offer',
        'itemOffered' => [
            '@type' => 'Service',
            'name' => $s->title,
            'description' => $s->short_outcome,
        ],
    ])->values()->all();

    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        '@id' => $seoSiteUrl . '/#organization',
        'name' => $seoBrandName,
        'alternateName' => 'C28 Studios',
        'description' => $brandStatement . ' ' . $heroSubheadline,
        'url' => $seoSiteUrl,
        'email' => $seoEmail,
        'telephone' => $seoPhone,
        'founder' => array_filter([
            '@type' => 'Person',
            'name' => $founderName,
            'jobTitle' => $founderRole,
            'sameAs' => $founderSameAs !== [] ? $founderSameAs : null,
        ]),
        'knowsAbout' => [
            'DevOps & Cloud Engineering',
            'CI/CD Pipelines (GitHub Actions)',
            'Docker Containerization',
            'Linux Server Configuration & Hardening',
            'Nginx Reverse Proxy & TLS 1.3 HTTPS',
            'DevSecOps Integration & Trivy Vulnerability Scanning',
            'Multi-Tenant SaaS Software Development',
            'High-Conversion Website Development & Technical SEO',
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'C28 4-Tier Software & Cloud Engineering Services',
            'itemListElement' => $serviceCatalogItems,
        ],
    ];

    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => $seoSiteUrl . '/#website',
        'url' => $seoSiteUrl,
        'name' => $seoBrandName,
        'description' => $brandStatement,
        'publisher' => [
            '@id' => $seoSiteUrl . '/#organization',
        ],
    ];
@endphp

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
    <!-- SECTION 01: ARCHITECTURAL HERO & DUAL-THEME 3D CUBE VIDEO VIEWPORT -->
    <section class="bg-[#181818] border-b border-white/15">
        <div class="w-full px-3 sm:px-6 lg:px-10 xl:px-12">
            <div class="w-full border-x border-white/15 relative">
                <span aria-hidden="true" class="hidden lg:block absolute -top-2.5 -left-1.5 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>
                <span aria-hidden="true" class="hidden lg:block absolute -top-2.5 left-1/2 -translate-x-1/2 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>
                <span aria-hidden="true" class="hidden lg:block absolute -top-2.5 -right-1.5 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>

                <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-white/15">
                    <div class="lg:col-span-6 bg-hero-hatch px-6 py-10 sm:px-10 sm:py-14 lg:px-14 lg:py-16 xl:px-16 flex flex-col justify-center border-b lg:border-b-0 lg:border-r border-white/15">
                        <div class="inline-flex items-center gap-2 px-3 py-1 border border-white/20 bg-[#181818]/90 text-[11px] font-mono text-slate-300 tracking-wide w-fit mb-7">
                            <span>{{ $heroBadge }}</span>
                            <span class="inline-block w-1.5 h-3 bg-neon-accent/90" aria-hidden="true"></span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-4xl xl:text-[2.5rem] font-bold text-white tracking-[-0.025em] leading-[1.12] mb-5">
                            {{ $heroHeadline }}
                        </h1>

                        <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-8 max-w-2xl">
                            {{ $heroSubheadline }}
                        </p>

                        <div class="flex flex-wrap items-center gap-3">
                            <a
                                href="{{ route('services.index') }}"
                                class="px-6 py-3.5 border border-white/20 bg-[#181818] hover:border-white/40 text-xs font-mono text-slate-200 transition-colors rounded-[2px]"
                            >
                                Explore Services
                            </a>
                            <button
                                type="button"
                                onclick="window.c28OpenModal && window.c28OpenModal('Architecture Review & Scope')"
                                class="px-7 py-3.5 bg-neon-accent hover:bg-neon-400 text-obsidian-950 font-bold text-xs font-mono tracking-wide transition-colors rounded-[2px]"
                            >
                                {{ $settings['cta.primary_label'] ?? 'Book Consultation' }}
                            </button>
                        </div>
                    </div>

                    @php
                        $initialHeroLight = ($settings['theme.mode'] ?? 'system') === 'light';
                    @endphp
                    <div
                        id="heroCubeStage"
                        data-active-theme="{{ $initialHeroLight ? 'light' : 'dark' }}"
                        class="hero-cube-stage lg:col-span-6 bg-hero-cube-grid relative flex items-center justify-center overflow-hidden min-h-[340px] sm:min-h-[440px] lg:min-h-[540px] xl:min-h-[600px]"
                    >
                        <div class="absolute top-4 inset-x-4 z-20 flex items-center justify-between pointer-events-none">
                            <span class="hero-hud-chip inline-flex items-center gap-2 px-2.5 py-1 bg-[#181818]/90 border border-neon-500/35 text-[10px] font-mono font-medium uppercase tracking-[0.16em] text-neon-accent backdrop-blur-sm tabular-nums">
                                <span class="hero-hud-pulse w-1.5 h-1.5 bg-neon-accent inline-block shrink-0" aria-hidden="true"></span>
                                <span>ALL SYSTEMS OPERATIONAL</span>
                            </span>
                            <div
                                id="heroTelemetryMeter"
                                class="hero-hud-chip hidden sm:flex items-center gap-1 px-2 py-1 bg-[#181818]/90 border border-neon-500/30 backdrop-blur-sm"
                                aria-hidden="true"
                            >
                                @for($bar = 0; $bar < 14; $bar++)
                                    <span data-meter-bar="{{ $bar }}" class="hero-meter-bar {{ $bar < 10 ? 'is-active' : '' }}"></span>
                                @endfor
                            </div>
                        </div>

                        <div id="heroCubeVideoWrap" class="hero-cube-video-stack relative w-full h-full max-w-[580px] max-h-[580px] aspect-square flex items-center justify-center select-none">
                            <video
                                id="heroCubeVideoDark"
                                class="hero-cube-video hero-cube-video--dark {{ $initialHeroLight ? '' : 'is-active' }}"
                                width="812"
                                height="812"
                                @unless($initialHeroLight) autoplay @endunless
                                loop
                                muted
                                playsinline
                                disablepictureinpicture
                                disableremoteplayback
                                preload="{{ $initialHeroLight ? 'none' : 'auto' }}"
                                poster="{{ asset('media/hero-cubes-dark-poster.webp') }}?v=3"
                                data-poster-fallback="{{ asset('media/hero-cubes-dark-poster.jpg') }}?v=3"
                                aria-label="C28 Systems Operational dual rotating 3D dot-matrix cubes visualization"
                                @if($initialHeroLight) aria-hidden="true" @endif
                            >
                                @if($initialHeroLight)
                                    <source data-src="{{ asset('media/hero-cubes-dark.mp4') }}?v=3" type="video/mp4">
                                    <source data-src="{{ asset('media/hero-cubes-dark.webm') }}?v=3" type="video/webm">
                                @else
                                    <source src="{{ asset('media/hero-cubes-dark.mp4') }}?v=3" type="video/mp4">
                                    <source src="{{ asset('media/hero-cubes-dark.webm') }}?v=3" type="video/webm">
                                @endif
                            </video>

                            <video
                                id="heroCubeVideoLight"
                                class="hero-cube-video hero-cube-video--light {{ $initialHeroLight ? 'is-active' : '' }}"
                                width="812"
                                height="812"
                                @if($initialHeroLight) autoplay @endif
                                loop
                                muted
                                playsinline
                                disablepictureinpicture
                                disableremoteplayback
                                preload="{{ $initialHeroLight ? 'auto' : 'none' }}"
                                poster="{{ asset('media/hero-cubes-light-poster.webp') }}?v=3"
                                data-poster-fallback="{{ asset('media/hero-cubes-light-poster.jpg') }}?v=3"
                                aria-label="C28 Systems Operational dual rotating 3D dot-matrix cubes visualization"
                                @unless($initialHeroLight) aria-hidden="true" @endunless
                            >
                                @if($initialHeroLight)
                                    <source src="{{ asset('media/hero-cubes-light.mp4') }}?v=3" type="video/mp4">
                                    <source src="{{ asset('media/hero-cubes-light.webm') }}?v=3" type="video/webm">
                                @else
                                    <source data-src="{{ asset('media/hero-cubes-light.mp4') }}?v=3" type="video/mp4">
                                    <source data-src="{{ asset('media/hero-cubes-light.webm') }}?v=3" type="video/webm">
                                @endif
                            </video>
                        </div>

                        <div class="absolute bottom-3 right-4 z-20 flex items-center">
                            <button
                                type="button"
                                id="heroCubePlaybackToggle"
                                aria-pressed="false"
                                aria-label="Pause background 3D cube animation"
                                class="hero-playback-chip inline-flex items-center gap-1.5 px-2 py-1 text-[9px] font-mono uppercase tracking-[0.14em] tabular-nums transition-opacity duration-200 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-neon-accent"
                            >
                                <span id="heroCubePlaybackLabel">30 FPS • LIVE</span>
                                <span id="heroCubePlaybackIcon" aria-hidden="true">II</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bottom 50/50 Strip: Stack & Transparent Pipeline Targets -->
                <div class="grid grid-cols-1 lg:grid-cols-12 relative bg-[#181818]">
                    <span aria-hidden="true" class="hidden lg:block absolute -bottom-2.5 -left-1.5 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>
                    <span aria-hidden="true" class="hidden lg:block absolute -bottom-2.5 left-1/2 -translate-x-1/2 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>
                    <span aria-hidden="true" class="hidden lg:block absolute -bottom-2.5 -right-1.5 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>

                    <div class="lg:col-span-6 px-6 sm:px-10 lg:px-14 py-6 border-b lg:border-b-0 lg:border-r border-white/15 flex flex-wrap items-center justify-between gap-x-6 gap-y-3 text-slate-400 font-mono text-xs tracking-wider uppercase">
                        <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-slate-400 inline-block"></span>DOCKER</span>
                        <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-slate-400 inline-block"></span>GITHUB ACTIONS</span>
                        <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-slate-400 inline-block"></span>NGINX TLS 1.3</span>
                        <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-slate-400 inline-block"></span>TRIVY</span>
                    </div>

                    <div class="lg:col-span-6 grid grid-cols-3 divide-x divide-white/15">
                        <div class="px-4 sm:px-7 py-5">
                            <div class="text-[10px] font-mono uppercase tracking-widest text-slate-500 mb-1.5">Core Disciplines</div>
                            <div class="text-xl sm:text-2xl font-mono font-semibold text-white">04<span class="text-neon-accent">_</span></div>
                        </div>
                        <div class="px-4 sm:px-7 py-5">
                            <div class="text-[10px] font-mono uppercase tracking-widest text-slate-500 mb-1.5">Simulated Cutover</div>
                            <div class="text-xl sm:text-2xl font-mono font-semibold text-white">0m<span class="text-neon-accent">_</span></div>
                        </div>
                        <div class="px-4 sm:px-7 py-5">
                            <div class="text-[10px] font-mono uppercase tracking-widest text-slate-500 mb-1.5">CI Trivy Gates</div>
                            <div class="text-xl sm:text-2xl font-mono font-semibold text-white">100%<span class="text-neon-accent">_</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 02: DEVOPS-FIRST 4-TIER SERVICE HIERARCHY -->
    <section id="services" class="py-16 sm:py-20 bg-obsidian-950/60 border-b border-emerald-500/15">
        <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div class="max-w-2xl">
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-mono uppercase tracking-widest text-neon-400 section-badge mb-3">
                        DELIBERATE SERVICE HIERARCHY
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        DevOps &amp; Cloud First, Backed by Full-Stack Engineering
                    </h2>
                </div>
                <a
                    href="{{ route('services.index') }}"
                    class="text-xs font-mono font-bold text-neon-400 hover:text-neon-accent inline-flex items-center gap-1.5 shrink-0"
                >
                    <span>Explore Full Services &amp; Live Pipeline</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <!-- Core Specialization Row: 01 Primary (DevOps) & 02 Secondary (DevSecOps) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-5">
                @foreach($coreServices as $service)
                    @php $isPrimary = $service->tier === 'primary'; @endphp
                    <a
                        href="{{ route('services.index') }}#service-{{ $service->slug }}"
                        class="{{ $isPrimary ? 'lg:col-span-7 glass-card-highlight' : 'lg:col-span-5 glass-card border-emerald-500/35' }} rounded-3xl p-7 sm:p-8 flex flex-col justify-between group hover:border-neon-400/70 transition"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="inline-block text-[11px] font-mono uppercase tracking-wider px-3 py-1 rounded-full {{ $isPrimary ? 'bg-neon-400 text-obsidian-950 font-bold' : 'bg-emerald-500/15 text-neon-400 border border-emerald-500/30' }}">
                                    {{ $service->tier_badge ?? $service->tierLabel() }}
                                </span>
                                <span class="text-[10px] font-mono uppercase text-slate-400">
                                    {{ $isPrimary ? 'CORE FOCUS' : 'SECURITY LAYER' }}
                                </span>
                            </div>
                            <h3 class="{{ $isPrimary ? 'text-xl sm:text-2xl' : 'text-lg sm:text-xl' }} font-extrabold text-white group-hover:text-neon-400 transition-colors mb-2.5">
                                {{ $service->title }}
                            </h3>
                            <p class="text-sm text-slate-300 leading-relaxed mb-5">
                                {{ $service->short_outcome }}
                            </p>
                            @if(is_array($service->deliverables) && count($service->deliverables) > 0)
                                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1.5 text-xs font-mono text-slate-300">
                                    @foreach(array_slice($service->deliverables, 0, 4) as $deliv)
                                        <li class="flex items-start gap-1.5"><span class="text-neon-400">&#10003;</span><span>{{ $deliv }}</span></li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        <div class="pt-5 mt-6 border-t border-emerald-500/15 text-xs font-mono font-bold text-neon-400 flex items-center justify-between">
                            <span>Inspect architecture &amp; deliverables</span>
                            <span>&rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Supporting Engineering Services Row: 03 Software Dev & 04 Website Dev -->
            @if($supportingServices->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($supportingServices as $service)
                        <a
                            href="{{ route('services.index') }}#service-{{ $service->slug }}"
                            class="glass-card rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 group hover:border-emerald-500/40 transition"
                        >
                            <div class="min-w-0">
                                <span class="inline-block text-[10px] font-mono uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-2.5 bg-white/5 text-slate-300 border border-white/10">
                                    {{ $service->tier_badge ?? $service->tierLabel() }}
                                </span>
                                <h3 class="text-base font-bold text-white group-hover:text-neon-400 transition-colors mb-1">
                                    {{ $service->title }}
                                </h3>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    {{ $service->short_outcome }}
                                </p>
                            </div>
                            <span class="text-xs font-mono text-neon-400 shrink-0">Details &rarr;</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- SECTION 03: FEATURED WORK, CASE STUDIES & LAB DEMONSTRATIONS -->
    @if($projects->isNotEmpty())
        <section id="projects" class="py-16 sm:py-20 border-b border-emerald-500/15">
            <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                    <div class="max-w-2xl">
                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-mono uppercase tracking-widest text-neon-400 section-badge mb-3">
                            TRANSPARENT ENGINEERING PROOF
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mb-2">
                            Client Case Studies, Engineering Projects &amp; Lab Demonstrations
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-400">
                            Every project is explicitly labeled so you always know what was delivered for a client versus demonstrated in C28's engineering lab.
                        </p>
                    </div>
                    <a
                        href="{{ route('projects.index') }}"
                        class="text-xs font-mono font-bold text-neon-400 hover:text-neon-accent inline-flex items-center gap-1.5 shrink-0"
                    >
                        <span>View All Dossiers</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    @foreach($projects as $project)
                        <article class="glass-card rounded-2xl p-6 flex flex-col justify-between border border-emerald-500/20">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                                    <span class="text-[10px] font-mono font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $workTypeBadgeClass($project->work_type) }}">
                                        {{ $project->workTypeLabel() }}
                                    </span>
                                    @if($project->service)
                                        <span class="text-[10px] font-mono text-slate-400">{{ $project->service->title }}</span>
                                    @endif
                                </div>

                                <h3 class="text-lg font-bold text-white mb-2.5 leading-snug">
                                    <a href="{{ route('projects.show', $project->slug) }}" class="hover:text-neon-400 transition-colors">
                                        {{ $project->title }}
                                    </a>
                                </h3>

                                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed mb-4">
                                    {{ Str::limit($project->solution_summary, 145) }}
                                </p>

                                @if(filled($project->verification_context))
                                    <p class="text-[11px] font-mono text-slate-400 bg-obsidian-950/80 border border-white/10 rounded-lg px-3 py-2 mb-4 leading-relaxed">
                                        {{ Str::limit($project->verification_context, 120) }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-4 border-t border-emerald-500/15 flex items-center justify-between">
                                @if(is_array($project->outcome_metrics) && count($project->outcome_metrics) > 0)
                                    <div class="text-xs font-mono text-slate-300">
                                        <span class="text-neon-400 font-bold">{{ data_get($project->outcome_metrics[0], 'value') }}</span>
                                        <span class="text-slate-500 ml-1">{{ data_get($project->outcome_metrics[0], 'label') }}</span>
                                    </div>
                                @else
                                    <span class="text-xs font-mono text-slate-500">Architecture Dossier</span>
                                @endif
                                <a href="{{ route('projects.show', $project->slug) }}" class="text-xs font-mono font-bold text-neon-400 hover:text-neon-accent">
                                    Inspect &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION 04: HOW WE WORK — 6-STAGE C28 ENGINEERING WORKFLOW -->
    <section id="how-we-work" class="py-16 sm:py-20 bg-obsidian-950/60 border-b border-emerald-500/15">
        <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div class="max-w-2xl">
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-mono uppercase tracking-widest text-neon-400 section-badge mb-3">
                        HOW WE WORK
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        The 6-Stage C28 Engineering Workflow
                    </h2>
                </div>
                <a
                    href="{{ route('blueprint.index') }}"
                    class="text-xs font-mono font-bold text-neon-400 hover:text-neon-accent inline-flex items-center gap-1.5 shrink-0"
                >
                    <span>Explore Technical 10-Step Blueprint</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($workflowStages as $stage)
                    <div class="glass-card rounded-2xl p-6 border border-emerald-500/20">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="px-2.5 py-1 rounded-md bg-emerald-500/15 border border-emerald-500/30 text-neon-400 font-mono text-xs font-bold">
                                {{ $stage['number'] }}
                            </span>
                            <h3 class="text-base font-bold text-white">{{ $stage['title'] }}</h3>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                            {{ $stage['summary'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- OPTIONAL SECTION: VERIFIED CLIENT TESTIMONIALS (ONLY RENDERED WHEN REAL QUOTES EXIST) -->
    @if($testimonials->isNotEmpty())
        <section id="testimonials" class="py-16 sm:py-20 border-b border-emerald-500/15">
            <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
                <div class="max-w-2xl mb-10">
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-mono uppercase tracking-widest text-neon-400 section-badge mb-3">
                        VERIFIED CLIENT FEEDBACK
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        What Clients Say About Working With C28
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($testimonials as $testimonial)
                        <blockquote class="glass-card rounded-2xl p-6 flex flex-col justify-between border border-emerald-500/25">
                            <p class="text-sm text-slate-200 leading-relaxed italic mb-5">
                                "{{ $testimonial->quote }}"
                            </p>
                            <footer class="pt-4 border-t border-emerald-500/15">
                                <div class="text-sm font-bold text-white">{{ $testimonial->author_name }}</div>
                                <div class="text-xs font-mono text-neon-400">
                                    {{ trim(implode(' · ', array_filter([$testimonial->author_role, $testimonial->company]))) }}
                                </div>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION 05: ABOUT C28 STUDIOS (FOUNDER-LED) & RECENT LAB NOTES -->
    <section id="about" class="py-16 sm:py-20 bg-obsidian-950/70 border-b border-white/15">
        <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left: Founder-Led About C28 Studios Card -->
                <div class="lg:col-span-6 glass-card rounded-3xl p-7 sm:p-9 border border-emerald-500/25 overflow-hidden">
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-mono uppercase tracking-widest text-neon-400 section-badge mb-3">
                        ABOUT C28 STUDIOS
                    </span>
                    <h2 class="text-2xl font-extrabold text-white tracking-tight mb-6">
                        A Founder-Led Engineering Studio
                    </h2>

                    <div class="flex flex-col sm:flex-row gap-6 items-start mb-6">
                        @if($founderPhotoUrl !== '')
                            <img
                                src="{{ $founderPhotoUrl }}"
                                alt="{{ $founderName }}"
                                width="176"
                                height="224"
                                style="width: 176px; height: 224px; min-width: 176px; object-fit: cover; object-position: top;"
                                class="w-44 h-56 rounded-2xl object-cover object-top border border-emerald-500/40 shadow-lg shrink-0"
                            >
                        @else
                            <div
                                style="width: 176px; height: 224px; min-width: 176px;"
                                class="w-44 h-56 rounded-2xl bg-emerald-500/15 border border-emerald-500/35 flex items-center justify-center font-mono text-3xl font-bold text-neon-400 shrink-0"
                            >
                                {{ collect(explode(' ', $founderName))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="text-lg font-bold text-white leading-tight">{{ $founderName }}</div>
                            <div class="text-xs font-mono text-neon-400 mt-1 mb-4">{{ $founderRole }}</div>

                            <p class="text-sm text-slate-200 leading-relaxed mb-3">
                                {{ $founderBio }}
                            </p>
                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                                {{ $founderBackground }}
                            </p>
                        </div>
                    </div>

                    @if(count($founderLinks) > 0)
                        <div class="flex flex-wrap items-center gap-2.5 pt-4 border-t border-emerald-500/15 text-xs font-mono">
                            @foreach($founderLinks as $link)
                                @php
                                    $isExternal = str_starts_with(strtolower($link['url']), 'http://') || str_starts_with(strtolower($link['url']), 'https://');
                                @endphp
                                <a
                                    href="{{ $link['url'] }}"
                                    @if($isExternal) target="_blank" rel="noopener noreferrer" @endif
                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-obsidian-950 border border-white/15 hover:border-neon-400 text-slate-200 hover:text-neon-400 transition group"
                                >
                                    <x-social-icon :name="$link['icon']" class="w-4 h-4 shrink-0 text-neon-400 group-hover:scale-105 transition-transform" />
                                    <span>{{ $link['label'] }}</span>
                                    <span aria-hidden="true" class="text-slate-500 group-hover:text-neon-400 transition-colors">&rarr;</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Right: Recent Engineering Walkthroughs -->
                <div class="lg:col-span-6">
                    <div class="flex items-end justify-between gap-4 mb-5">
                        <div>
                            <span class="text-[11px] font-mono uppercase tracking-widest text-neon-400 block mb-1.5">ENGINEERING LAB NOTES</span>
                            <h2 class="text-2xl font-extrabold text-white tracking-tight">Recent Walkthroughs</h2>
                        </div>
                        <a href="{{ route('posts.index') }}" class="text-xs font-mono font-bold text-neon-400 hover:text-neon-accent shrink-0">
                            All Lab Notes &rarr;
                        </a>
                    </div>

                    <div class="space-y-3.5">
                        @foreach($posts as $post)
                            <a
                                href="{{ route('posts.show', $post->slug) }}"
                                class="glass-card rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 group hover:border-neon-400/50 transition"
                            >
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 text-[10px] font-mono mb-1.5">
                                        <span class="text-neon-400 uppercase font-semibold">{{ $post->categoryLabel() }}</span>
                                        <span class="text-slate-600">&bull;</span>
                                        <span class="text-slate-400">{{ $post->reading_time_minutes }} min read</span>
                                    </div>
                                    <h3 class="text-sm sm:text-base font-bold text-white group-hover:text-neon-400 transition-colors leading-snug">
                                        {{ $post->title }}
                                    </h3>
                                </div>
                                <span class="text-xs font-mono text-neon-400 shrink-0">Read &rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 06: CLEAN B2B CTA + SEPARATE MENTORSHIP ACADEMY STRIP -->
    <section class="py-16 sm:py-20 bg-obsidian-900">
        <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20 space-y-6">
            <div class="glass-card rounded-3xl p-8 sm:p-12 border border-emerald-500/30 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <div class="max-w-2xl">
                    <span class="text-[11px] font-mono uppercase tracking-widest text-neon-400 block mb-2">
                        DIRECT ENGINEERING PARTNERSHIP
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mb-3">
                        Ready to deploy, secure, or build with C28?
                    </h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Engagements are scoped to your infrastructure, codebase, and business stage — with transparent proposals and 100% repository and cloud ownership.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a
                        href="{{ route('pricing.index') }}"
                        class="px-6 py-3.5 rounded-full border border-white/20 hover:border-neon-400 text-xs font-mono text-slate-200 transition"
                    >
                        Pricing &amp; FAQ
                    </a>
                    <a
                        href="{{ route('contact') }}"
                        class="px-6 py-3.5 rounded-full border border-emerald-500/40 bg-emerald-500/10 hover:bg-emerald-500/20 text-xs font-mono text-neon-400 font-bold transition"
                    >
                        Start a Conversation
                    </a>
                    <button
                        type="button"
                        onclick="window.c28OpenModal && window.c28OpenModal('Homepage Final CTA')"
                        class="btn-emerald px-7 py-3.5 rounded-full text-obsidian-950 font-bold text-xs font-mono"
                    >
                        {{ $settings['cta.primary_label'] ?? 'Book a Consultation' }} &rarr;
                    </button>
                </div>
            </div>

            <!-- Separate Training / Academy Callout (Distinct from B2B Studio Services) -->
            <div class="rounded-2xl px-6 py-4 bg-obsidian-950/75 border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs text-slate-400">
                    <span class="font-mono uppercase tracking-wider text-slate-300 mr-2">C28 Academy //</span>
                    Looking to learn web development, AI-assisted coding, and DevOps fundamentals hands-on?
                </div>
                <a href="{{ route('mentorship') }}" class="text-xs font-mono text-neon-400 hover:text-neon-accent shrink-0">
                    Explore Mentorship Paths &rarr;
                </a>
            </div>
        </div>
    </section>
@endsection
