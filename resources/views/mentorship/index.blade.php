@extends('layouts.app')

@php
    $brandName = $settings['brand.name'] ?? 'C28 — Software & Cloud Engineering';
    $contactEmail = $settings['contact.email'] ?? 'contact@c28studios.dev';
    $contactPhone = $settings['contact.phone'] ?? '803 3880 229';
    $contactWebsite = $settings['contact.website'] ?? 'www.c28studios.dev';
    $contactWebsiteHref = (str_starts_with($contactWebsite, 'http://') || str_starts_with($contactWebsite, 'https://'))
        ? $contactWebsite
        : 'https://' . ltrim($contactWebsite, '/');
    $pageUrl = route('mentorship');
    $pageTitle = 'Practical Web Development Mentorship | ' . $brandName;
    $pageDescription = 'Learn to build software, leverage AI coding assistants like Google Antigravity, and deploy with confidence. Three structured mentorship paths: Starter (4 weeks), Professional (8 weeks), and Premium Full-Stack & DevOps (16 weeks).';

    $courseSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => 'C28 Studios Practical Web Development Mentorship',
        'description' => $pageDescription,
        'url' => $pageUrl,
        'provider' => [
            '@type' => 'Organization',
            'name' => $brandName,
            'sameAs' => route('home'),
        ],
        'offers' => collect($packages)->map(fn (array $pkg) => [
            '@type' => 'Offer',
            'name' => $pkg['name'] . ' — ' . $pkg['subtitle'],
            'price' => (string) $pkg['price_numeric'],
            'priceCurrency' => 'NGN',
            'category' => 'Mentorship / Professional Training',
            'description' => $pkg['summary'] . ' (' . $pkg['duration'] . ' · ' . $pkg['sessions'] . ')',
            'availability' => 'https://schema.org/InStock',
        ])->values()->all(),
    ];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => route('home'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Mentorship',
                'item' => $pageUrl,
            ],
        ],
    ];
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('meta_keywords', 'C28 Studios Mentorship, Web Development Training, Practical Coding Mentorship, Learn HTML CSS JavaScript React, Learn Laravel MySQL, DevOps Docker CI/CD Training, AI-Assisted Development, Google Antigravity Training')
@section('canonical_url', $pageUrl)

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($courseSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
    <!-- SECTION 01: ARCHITECTURAL MENTORSHIP HERO -->
    <section class="bg-[#181818] border-b border-white/15">
        <div class="w-full px-3 sm:px-6 lg:px-10 xl:px-12">
            <div class="w-full border-x border-white/15 relative">
                <!-- Top Intersection Crosshairs -->
                <span aria-hidden="true" class="hidden lg:block absolute -top-2.5 -left-1.5 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>
                <span aria-hidden="true" class="hidden lg:block absolute -top-2.5 left-1/2 -translate-x-1/2 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>
                <span aria-hidden="true" class="hidden lg:block absolute -top-2.5 -right-1.5 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>

                <!-- Primary 50/50 Split Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-white/15">
                    <!-- Left Cell: Title, Positioning & Sharp CTAs -->
                    <div class="lg:col-span-6 bg-hero-hatch px-6 py-10 sm:px-10 sm:py-14 lg:px-14 lg:py-16 xl:px-16 flex flex-col justify-center border-b lg:border-b-0 lg:border-r border-white/15">
                        <nav class="flex items-center gap-2 text-[11px] font-mono uppercase tracking-[0.14em] text-slate-400 mb-6" aria-label="Breadcrumb">
                            <a href="{{ route('home') }}" class="hover:text-neon-400 transition-colors">Home</a>
                            <span class="text-slate-500">/</span>
                            <span class="text-neon-400">Mentorship</span>
                        </nav>

                        <div class="inline-flex items-center gap-2 px-3 py-1 border border-white/20 bg-[#181818]/90 text-[11px] font-mono text-slate-300 tracking-wide w-fit mb-6">
                            <span>C28 STUDIOS / PROFESSIONAL TRAINING</span>
                            <span class="inline-block w-1.5 h-3 bg-neon-accent/90" aria-hidden="true"></span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl lg:text-[2.65rem] font-bold text-white tracking-[-0.028em] leading-[1.1] mb-4">
                            Practical Web Development Mentorship
                        </h1>

                        <p class="text-sm sm:text-base font-mono text-neon-400 tracking-tight mb-5">
                            Learn to build software. Leverage AI. Deploy with confidence.
                        </p>

                        <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-8 max-w-xl">
                            A hands-on mentorship programme covering web development, application development, AI-assisted coding and DevOps fundamentals — designed so students understand how real software is planned, built, tested and deployed.
                        </p>

                        <div class="flex flex-wrap items-center gap-3">
                            <a
                                href="#curriculum"
                                class="px-6 py-3.5 border border-white/20 bg-[#181818] hover:border-white/40 text-xs font-mono text-slate-200 transition-colors rounded-[2px]"
                            >
                                Explore Curriculum
                            </a>
                            <a
                                href="#apply"
                                class="px-7 py-3.5 bg-neon-accent hover:bg-neon-400 text-obsidian-950 font-bold text-xs font-mono tracking-wide transition-colors rounded-[2px]"
                            >
                                Apply for Mentorship
                            </a>
                        </div>
                    </div>

                    <!-- Right Cell: Clean Architectural 3-Path Progression Overview -->
                    <div class="lg:col-span-6 bg-hero-cube-grid px-6 py-10 sm:px-10 sm:py-12 lg:px-12 lg:py-14 flex flex-col justify-between gap-6 relative">
                        <!-- Top HUD Status Strip -->
                        <div class="flex items-center justify-between gap-3">
                            <span class="hero-hud-chip inline-flex items-center gap-2 px-2.5 py-1 bg-[#181818]/90 border border-emerald-500/35 text-[10px] font-mono font-medium uppercase tracking-[0.16em] text-neon-400">
                                <span class="hero-hud-pulse w-1.5 h-1.5 bg-neon-accent inline-block shrink-0" aria-hidden="true"></span>
                                <span>THREE LEARNING PATHS</span>
                            </span>
                            <span class="hero-hud-chip px-2.5 py-1 bg-[#181818]/90 border border-white/15 text-[10px] font-mono uppercase tracking-[0.14em] text-slate-400 tabular-nums">
                                2 LIVE SESSIONS / WK
                            </span>
                        </div>

                        <!-- Stacked Path Matrix -->
                        <div class="border border-white/15 bg-[#181818]/95 divide-y divide-white/15">
                            @foreach($packages as $pkg)
                                <a
                                    href="#packages"
                                    class="group flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-4 hover:bg-emerald-500/5 transition-colors"
                                >
                                    <div class="flex items-start gap-3.5 min-w-0">
                                        <span class="font-mono text-xs text-neon-400 font-semibold pt-0.5 shrink-0 tabular-nums">{{ $pkg['index'] }}</span>
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="text-sm sm:text-base font-bold text-white group-hover:text-neon-400 transition-colors">{{ $pkg['name'] }}</span>
                                                <span class="text-[10px] font-mono uppercase tracking-[0.12em] text-slate-400">{{ $pkg['duration'] }} · {{ $pkg['sessions'] }}</span>
                                            </div>
                                            <p class="text-xs text-slate-400 mt-0.5 truncate">{{ $pkg['subtitle'] }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between sm:justify-end gap-3 pl-7 sm:pl-0 shrink-0">
                                        <span class="font-mono text-sm sm:text-base font-semibold text-white tabular-nums">{{ $pkg['price_label'] }}</span>
                                        <span class="font-mono text-xs text-neon-400 transition-transform group-hover:translate-x-0.5" aria-hidden="true">&rarr;</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <!-- Core Motto Bar -->
                        <div class="border border-white/15 bg-[#181818]/95 px-5 py-4">
                            <div class="text-[10px] font-mono uppercase tracking-[0.18em] text-neon-400 mb-1.5">
                                LEARN. BUILD. AUTOMATE. DEPLOY.
                            </div>
                            <p class="text-xs text-slate-300 leading-relaxed">
                                A practical, project-led learning experience — with AI used as a development assistant, not a replacement for understanding.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Bottom 50/50 Strip: Stack & Programme Telemetry -->
                <div class="grid grid-cols-1 lg:grid-cols-12 relative bg-[#181818]">
                    <span aria-hidden="true" class="hidden lg:block absolute -bottom-2.5 -left-1.5 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>
                    <span aria-hidden="true" class="hidden lg:block absolute -bottom-2.5 left-1/2 -translate-x-1/2 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>
                    <span aria-hidden="true" class="hidden lg:block absolute -bottom-2.5 -right-1.5 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>

                    <div class="lg:col-span-6 px-6 sm:px-10 lg:px-14 py-6 border-b lg:border-b-0 lg:border-r border-white/15 flex flex-wrap items-center justify-between gap-x-6 gap-y-3 text-slate-400 font-mono text-xs tracking-wider uppercase">
                        <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-slate-400 inline-block"></span>HTML &amp; CSS</span>
                        <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-slate-400 inline-block"></span>JS &amp; REACT</span>
                        <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-slate-400 inline-block"></span>LARAVEL &amp; MYSQL</span>
                        <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-slate-400 inline-block"></span>DOCKER &amp; CI/CD</span>
                    </div>

                    <div class="lg:col-span-6 grid grid-cols-3 divide-x divide-white/15">
                        <div class="px-4 sm:px-7 py-5">
                            <div class="text-[10px] font-mono uppercase tracking-widest text-slate-500 mb-1.5">Learning Paths</div>
                            <div class="text-xl sm:text-2xl font-mono font-semibold text-white tabular-nums">03<span class="text-neon-accent">_</span></div>
                        </div>
                        <div class="px-4 sm:px-7 py-5">
                            <div class="text-[10px] font-mono uppercase tracking-widest text-slate-500 mb-1.5">Full Track</div>
                            <div class="text-xl sm:text-2xl font-mono font-semibold text-white tabular-nums">16w<span class="text-neon-accent">_</span></div>
                        </div>
                        <div class="px-4 sm:px-7 py-5">
                            <div class="text-[10px] font-mono uppercase tracking-widest text-slate-500 mb-1.5">Live Sessions</div>
                            <div class="text-xl sm:text-2xl font-mono font-semibold text-white tabular-nums">32<span class="text-neon-accent">_</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 02: 01 / THE PROGRAMME -->
    <section id="programme" class="py-20 lg:py-24 bg-obsidian-900 border-b border-white/15">
        <div class="w-full px-3 sm:px-6 lg:px-10 xl:px-12">
            <div class="w-full border border-white/15 bg-[#181818]">
                <div class="px-6 py-10 sm:px-10 lg:px-14 border-b border-white/15">
                    <span class="inline-block text-[11px] font-mono uppercase tracking-[0.18em] text-neon-400 mb-3">
                        01 / THE PROGRAMME
                    </span>
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                        <h2 class="lg:col-span-6 text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-[-0.025em] leading-[1.12]">
                            A modern approach to learning development
                        </h2>
                        <p class="lg:col-span-6 text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl">
                            C28 Studios Practical Web Development Mentorship is a guided, hands-on programme for people who want to build real digital products and understand the process behind them.
                        </p>
                    </div>
                </div>

                <!-- Three Connected Learning Areas -->
                <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-white/15 border-b border-white/15">
                    @foreach($learningAreas as $area)
                        <div class="px-6 py-8 sm:px-8 lg:px-10 flex flex-col justify-between">
                            <div>
                                <div class="text-[10px] font-mono uppercase tracking-[0.16em] text-neon-400 mb-3">
                                    {{ $area['code'] }}
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-white tracking-tight mb-3">
                                    {{ $area['title'] }}
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                    {{ $area['description'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- How the Learning Progresses (5-Step Rail) -->
                <div class="px-6 py-10 sm:px-10 lg:px-14 border-b border-white/15">
                    <div class="text-xs font-mono uppercase tracking-[0.16em] text-slate-400 mb-6">
                        How the learning progresses
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 border border-white/15 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                        @foreach($progressionSteps as $step)
                            <div class="p-5 sm:p-6 bg-obsidian-900/50">
                                <div class="font-mono text-lg font-bold text-neon-400 tabular-nums mb-2">
                                    {{ $step['number'] }}
                                </div>
                                <div class="text-sm font-bold text-white mb-1.5">
                                    {{ $step['title'] }}
                                </div>
                                <p class="text-xs text-slate-400 leading-relaxed">
                                    {{ $step['description'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Guiding Principle Bar -->
                <div class="px-6 py-6 sm:px-10 lg:px-14 bg-emerald-950/40 flex flex-col sm:flex-row sm:items-center gap-3">
                    <span class="font-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-neon-400 shrink-0">
                        Our principle //
                    </span>
                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                        We do not train students to depend blindly on AI. We train them to understand the work, direct AI tools effectively, evaluate their output and take responsibility for the software they build.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 03: 02 / CHOOSE YOUR LEARNING PATH (#packages) -->
    <section id="packages" class="py-20 lg:py-24 bg-[#181818] border-b border-white/15">
        <div class="w-full px-3 sm:px-6 lg:px-10 xl:px-12">
            <div class="max-w-3xl mb-12">
                <span class="inline-block text-[11px] font-mono uppercase tracking-[0.18em] text-neon-400 mb-3">
                    02 / CHOOSE YOUR LEARNING PATH
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-[-0.025em] leading-[1.12] mb-4">
                    Three packages. One practical approach.
                </h2>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                    Each package has a defined duration, learning scope and project outcome. Professional builds on Starter, while Premium follows the complete learning path.
                </p>
            </div>

            <!-- 3 Package Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
                @foreach($packages as $pkg)
                    <article class="{{ $pkg['highlighted'] ? 'glass-card-highlight' : 'glass-card' }} rounded-[2px] p-7 sm:p-8 flex flex-col justify-between transition-colors">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-5">
                                <span class="text-[10px] font-mono uppercase tracking-[0.16em] px-2.5 py-1 border {{ $pkg['highlighted'] ? 'border-neon-400/50 text-neon-400 bg-emerald-500/10' : 'border-white/15 text-slate-400' }}">
                                    {{ $pkg['index'] }} · {{ $pkg['badge'] }}
                                </span>
                                <span class="text-[11px] font-mono text-slate-400 tabular-nums">
                                    {{ $pkg['duration'] }} · {{ $pkg['sessions'] }}
                                </span>
                            </div>

                            <h3 class="text-2xl font-bold text-white tracking-tight">
                                {{ $pkg['name'] }}
                            </h3>
                            <p class="text-xs font-mono text-neon-400 mt-1 mb-5">
                                {{ $pkg['subtitle'] }}
                            </p>

                            <div class="pb-5 mb-5 border-b border-white/15">
                                <div class="text-3xl sm:text-4xl font-mono font-bold text-white tracking-tight tabular-nums">
                                    {{ $pkg['price_label'] }}
                                </div>
                                <div class="text-[11px] font-mono text-slate-400 mt-1">
                                    Full {{ $pkg['duration'] }} tuition · {{ $pkg['sessions'] }} (1.5–2 hrs each)
                                </div>
                            </div>

                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-6">
                                {{ $pkg['summary'] }}
                            </p>

                            <ul class="space-y-2.5 mb-8">
                                @foreach($pkg['outcomes'] as $bullet)
                                    <li class="flex items-start gap-2.5 text-xs text-slate-300 leading-relaxed">
                                        <span class="text-neon-400 font-mono shrink-0 mt-0.5">&#10003;</span>
                                        <span>{{ $bullet }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="space-y-2.5 pt-4 border-t border-white/10">
                            <button
                                type="button"
                                onclick="window.c28SelectMentorshipPackage && window.c28SelectMentorshipPackage(@js('Mentorship — ' . $pkg['name']), @js($pkg['price_label'] . ' (' . $pkg['duration'] . ')'))"
                                class="w-full py-3 rounded-[2px] text-xs font-mono font-bold tracking-wide transition-colors {{ $pkg['highlighted'] ? 'bg-neon-accent hover:bg-neon-400 text-obsidian-950' : 'border border-white/20 bg-[#181818] hover:border-neon-accent/60 hover:text-neon-400 text-white' }}"
                            >
                                Apply for {{ $pkg['name'] }} &rarr;
                            </button>
                            <button
                                type="button"
                                onclick="window.c28SelectMentorshipTrack && window.c28SelectMentorshipTrack(@js($pkg['key']), true)"
                                class="w-full py-2 text-[11px] font-mono text-slate-400 hover:text-neon-400 transition-colors"
                            >
                                Inspect {{ $pkg['week_range'] }} syllabus
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- What is Included & Progression Note -->
            <div class="border border-white/15 bg-obsidian-900/60 p-6 sm:p-8 lg:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-4">
                        <div class="text-[11px] font-mono uppercase tracking-[0.16em] text-neon-400 mb-2">
                            INCLUDED IN EVERY PATH
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-white tracking-tight mb-3">
                            What is included
                        </h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            <strong class="text-slate-200">Package progression:</strong> The 8-week Professional path includes the Starter foundation. The 16-week Premium path includes the Starter and Professional learning stages before moving into backend and DevOps topics.
                        </p>
                    </div>
                    <ul class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($includedItems as $item)
                            <li class="flex items-start gap-3 p-4 border border-white/15 bg-[#181818] text-xs sm:text-sm text-slate-300 leading-relaxed">
                                <span class="text-neon-400 font-mono font-bold shrink-0">+</span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 04: 03–05 / INTERACTIVE 16-WEEK CURRICULUM (#curriculum) -->
    <section id="curriculum" class="py-20 lg:py-24 bg-obsidian-900 border-b border-white/15">
        <div class="w-full px-3 sm:px-6 lg:px-10 xl:px-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                <div class="max-w-2xl">
                    <span class="inline-block text-[11px] font-mono uppercase tracking-[0.18em] text-neon-400 mb-3">
                        03–05 / CURRICULUM
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-[-0.025em] leading-[1.12] mb-3">
                        Structured week-by-week syllabus
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Every week pairs core engineering concepts with structured AI workflows and a concrete practical application.
                    </p>
                </div>

                <!-- Track Filter Tabs -->
                <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Mentorship Curriculum Tracks">
                    @foreach($packages as $idx => $pkg)
                        <button
                            type="button"
                            role="tab"
                            data-mentorship-tab="{{ $pkg['key'] }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            onclick="window.c28SelectMentorshipTrack && window.c28SelectMentorshipTrack(@js($pkg['key']))"
                            class="mentorship-tab-btn px-4 py-2.5 rounded-[2px] text-xs font-mono transition-colors border {{ $idx === 0 ? 'bg-neon-accent text-obsidian-950 font-bold border-neon-accent' : 'bg-[#181818] text-slate-300 border-white/15 hover:border-neon-accent/60 hover:text-white' }}"
                        >
                            {{ $pkg['name'] }} <span class="opacity-75">({{ $pkg['week_range'] }})</span>
                        </button>
                    @endforeach
                    <button
                        type="button"
                        role="tab"
                        data-mentorship-tab="all"
                        aria-selected="false"
                        onclick="window.c28SelectMentorshipTrack && window.c28SelectMentorshipTrack('all')"
                        class="mentorship-tab-btn px-4 py-2.5 rounded-[2px] text-xs font-mono transition-colors border bg-[#181818] text-slate-300 border-white/15 hover:border-neon-accent/60 hover:text-white"
                    >
                        All 16 Weeks
                    </button>
                </div>
            </div>

            <!-- Curriculum Track Panels (All 16 weeks stay in DOM for SEO & instant switching) -->
            <div class="space-y-12">
                @foreach($packages as $idx => $pkg)
                    <div
                        data-mentorship-panel="{{ $pkg['key'] }}"
                        class="mentorship-track-panel border border-white/15 bg-[#181818] {{ $idx === 0 ? '' : 'hidden' }}"
                    >
                        <!-- Track Header -->
                        <div class="px-6 py-7 sm:px-10 border-b border-white/15 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <div class="text-[10px] font-mono uppercase tracking-[0.18em] text-neon-400 mb-1.5">
                                    {{ $pkg['curriculum_code'] }}
                                </div>
                                <h3 class="text-xl sm:text-2xl font-bold text-white tracking-tight">
                                    {{ $pkg['name'] }} &mdash; {{ $pkg['subtitle'] }}
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-300 mt-1.5 max-w-3xl">
                                    {{ $pkg['outcome_summary'] }}
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 shrink-0 font-mono text-xs">
                                <span class="px-3 py-1.5 border border-white/15 text-slate-300 tabular-nums">{{ $pkg['duration'] }}</span>
                                <span class="px-3 py-1.5 border border-white/15 text-slate-300 tabular-nums">{{ $pkg['sessions_alt'] }}</span>
                                <span class="px-3 py-1.5 border border-emerald-500/40 bg-emerald-500/10 text-neon-400 font-semibold tabular-nums">{{ $pkg['price_label'] }}</span>
                            </div>
                        </div>

                        @if($pkg['includes_note'])
                            <div class="px-6 py-3.5 sm:px-10 border-b border-white/15 bg-obsidian-900/60 flex flex-wrap items-center justify-between gap-2 text-xs font-mono text-slate-300">
                                <span><span class="text-neon-400 mr-2">&#8627;</span>{{ $pkg['includes_note'] }}</span>
                                <button
                                    type="button"
                                    onclick="window.c28SelectMentorshipTrack && window.c28SelectMentorshipTrack('all')"
                                    class="text-neon-400 hover:underline text-[11px]"
                                >
                                    Show prerequisite weeks &rarr;
                                </button>
                            </div>
                        @endif

                        <!-- Weekly Cards Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 border-b border-white/15">
                            @foreach($pkg['weeks'] as $wIdx => $week)
                                <div class="p-6 sm:p-8 flex flex-col justify-between gap-5 border-white/15 {{ $wIdx % 2 === 0 ? 'md:border-r' : '' }} {{ $wIdx >= 2 ? 'md:border-t' : '' }}">
                                    <div>
                                        <div class="flex items-center gap-3 mb-4 pb-3 border-b border-white/10">
                                            <span class="inline-block px-2 py-0.5 bg-emerald-500/15 border border-emerald-500/35 text-[10px] font-mono font-semibold uppercase tracking-[0.14em] text-neon-400 tabular-nums shrink-0">
                                                {{ $week['week'] }}
                                            </span>
                                            <h4 class="text-sm sm:text-base font-bold text-white leading-snug">
                                                {{ $week['title'] }}
                                            </h4>
                                        </div>

                                        <div class="space-y-4">
                                            @foreach($week['groups'] as $group)
                                                <div>
                                                    <div class="text-[11px] font-mono uppercase tracking-[0.12em] text-slate-400 font-semibold mb-1.5">
                                                        {{ $group['heading'] }}
                                                    </div>
                                                    <ul class="space-y-1.5">
                                                        @foreach($group['items'] as $topic)
                                                            <li class="flex items-start gap-2 text-xs sm:text-sm text-slate-300 leading-relaxed">
                                                                <span class="text-neon-400 font-mono text-xs mt-0.5 shrink-0">&bull;</span>
                                                                <span>{{ $topic }}</span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="px-4 py-3 border-l-2 border-neon-accent bg-obsidian-900/70 text-xs text-slate-300 leading-relaxed">
                                        <span class="font-mono uppercase tracking-[0.12em] text-[10px] text-neon-400 font-semibold block mb-0.5">
                                            Practical application
                                        </span>
                                        {{ $week['practical'] }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Track Outcomes Footer -->
                        <div class="px-6 py-5 sm:px-10 bg-emerald-950/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                                <span class="font-mono uppercase text-[11px] font-semibold tracking-[0.14em] text-neon-400 mr-2">{{ $pkg['name'] }} outcomes //</span>
                                {{ $pkg['outcomes_text'] }}
                            </p>
                            <button
                                type="button"
                                onclick="window.c28SelectMentorshipPackage && window.c28SelectMentorshipPackage(@js('Mentorship — ' . $pkg['name']), @js($pkg['price_label'] . ' (' . $pkg['duration'] . ')'))"
                                class="px-5 py-2.5 rounded-[2px] bg-neon-accent hover:bg-neon-400 text-obsidian-950 font-mono font-bold text-xs whitespace-nowrap shrink-0 transition-colors"
                            >
                                Apply for {{ $pkg['name'] }} &rarr;
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 05: 06 / LEARNING EXPERIENCE & PROGRAMME NOTES -->
    <section id="delivery" class="py-20 lg:py-24 bg-[#181818] border-b border-white/15">
        <div class="w-full px-3 sm:px-6 lg:px-10 xl:px-12">
            <div class="w-full border border-white/15 bg-[#181818]">
                <div class="px-6 py-10 sm:px-10 lg:px-14 border-b border-white/15">
                    <span class="inline-block text-[11px] font-mono uppercase tracking-[0.18em] text-neon-400 mb-3">
                        06 / LEARNING EXPERIENCE
                    </span>
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                        <h2 class="lg:col-span-5 text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-[-0.025em] leading-[1.12]">
                            How mentorship is delivered
                        </h2>
                        <p class="lg:col-span-7 text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl">
                            The programme is designed around guided learning, practical work and steady progress. Sessions combine explanation, demonstrations and hands-on implementation.
                        </p>
                    </div>
                </div>

                <!-- 4-Cell Delivery Specs -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/15 border-b border-white/15">
                    @foreach($deliverySpecs as $spec)
                        <div class="px-6 py-7 sm:px-8 bg-obsidian-900/40">
                            <div class="text-[10px] font-mono uppercase tracking-[0.16em] text-neon-400 mb-2 tabular-nums">
                                {{ $spec['code'] }} · {{ $spec['label'] }}
                            </div>
                            <div class="text-sm sm:text-base font-bold text-white">
                                {{ $spec['value'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Requirements & Programme Notes Split -->
                <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                    <div class="lg:col-span-5 px-6 py-8 sm:px-10 lg:px-12">
                        <h3 class="text-base sm:text-lg font-bold text-white tracking-tight mb-5">
                            What students need
                        </h3>
                        <ul class="space-y-3.5">
                            @foreach($requirements as $req)
                                <li class="flex items-start gap-3 text-xs sm:text-sm text-slate-300 leading-relaxed">
                                    <span class="text-neon-400 font-mono shrink-0 mt-0.5">&#10003;</span>
                                    <span>{{ $req }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="lg:col-span-7 px-6 py-8 sm:px-10 lg:px-12">
                        <h3 class="text-base sm:text-lg font-bold text-white tracking-tight mb-5">
                            Programme notes
                        </h3>
                        <ul class="space-y-3">
                            @foreach($programmeNotes as $note)
                                <li class="flex items-start gap-3 text-xs sm:text-sm text-slate-300 leading-relaxed">
                                    <span class="text-slate-500 font-mono shrink-0 mt-0.5">&mdash;</span>
                                    <span>{{ $note }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 06: READY TO START BUILDING? DIRECT APPLICATION (#apply) -->
    <section id="apply" class="py-20 lg:py-24 bg-obsidian-900">
        <div class="w-full px-3 sm:px-6 lg:px-10 xl:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <!-- Left Editorial CTA -->
                <div class="lg:col-span-5">
                    <span class="inline-block text-[11px] font-mono uppercase tracking-[0.18em] text-neon-400 mb-3">
                        READY TO START BUILDING?
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-[-0.025em] leading-[1.1] mb-4">
                        Choose the learning path that matches your goals.
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-8">
                        Contact C28 Studios to discuss your preferred package, availability and start date. We review every mentorship inquiry directly and respond within 1 business day.
                    </p>

                    <div class="border border-white/15 bg-[#181818] divide-y divide-white/15 mb-8">
                        <div class="px-5 py-4 flex items-center justify-between gap-4 text-xs">
                            <span class="font-mono uppercase tracking-wider text-slate-400">Email</span>
                            <a href="mailto:{{ $contactEmail }}" class="font-mono text-neon-400 hover:underline">{{ $contactEmail }}</a>
                        </div>
                        <div class="px-5 py-4 flex items-center justify-between gap-4 text-xs">
                            <span class="font-mono uppercase tracking-wider text-slate-400">Phone</span>
                            <a href="tel:{{ preg_replace('/\s+/', '', $contactPhone) }}" class="font-mono text-neon-400 hover:underline">{{ $contactPhone }}</a>
                        </div>
                        <div class="px-5 py-4 flex items-center justify-between gap-4 text-xs">
                            <span class="font-mono uppercase tracking-wider text-slate-400">Website</span>
                            <a href="{{ $contactWebsiteHref }}" target="_blank" rel="noopener" class="font-mono text-neon-400 hover:underline">{{ $contactWebsite }}</a>
                        </div>
                    </div>

                    <div class="text-xs font-mono uppercase tracking-[0.18em] text-slate-400">
                        Learn. Build. Automate. Deploy.
                    </div>
                </div>

                <!-- Right Mentorship Enrollment Form (wired directly to POST /inquiries) -->
                <div class="lg:col-span-7">
                    <div class="glass-card rounded-[2px] p-6 sm:p-10 border border-white/15">
                        <div id="mentorshipFormSuccess" class="hidden text-center py-8 space-y-3" role="status">
                            <div class="w-12 h-12 rounded-full bg-emerald-500/20 border border-neon-400 text-neon-400 flex items-center justify-center mx-auto text-xl font-bold">
                                &#10003;
                            </div>
                            <h3 class="text-xl font-bold text-white">Mentorship Inquiry Received</h3>
                            <p class="text-xs sm:text-sm text-slate-300 max-w-md mx-auto leading-relaxed">
                                Thank you for applying to the C28 Studios Practical Web Development Mentorship. We will follow up via email within 1 business day to confirm schedule, availability and start date.
                            </p>
                            <button
                                type="button"
                                onclick="window.c28ResetMentorshipForm && window.c28ResetMentorshipForm()"
                                class="mt-2 px-5 py-2 rounded-[2px] border border-white/20 text-xs font-mono text-slate-200 hover:border-neon-accent hover:text-neon-400 transition-colors"
                            >
                                Submit another inquiry
                            </button>
                        </div>

                        <form
                            id="mentorshipForm"
                            method="POST"
                            action="{{ route('inquiries.store', [], false) }}"
                            onsubmit="window.c28SubmitMentorshipForm && window.c28SubmitMentorshipForm(event)"
                            class="space-y-4"
                        >
                            @csrf
                            <input type="hidden" name="engagement_mode" value="sprint_fixed">
                            <input type="hidden" name="project_type" value="Practical Web Development Mentorship">

                            <!-- Honeypot anti-spam trap -->
                            <div class="hidden" aria-hidden="true">
                                <label for="mentorship_website_url">Website URL</label>
                                <input id="mentorship_website_url" name="website_url" type="text" tabindex="-1" autocomplete="off" value="">
                            </div>

                            <div id="mentorshipFormErrors" class="hidden p-4 rounded-[2px] bg-rose-500/15 border border-rose-500/40 text-xs text-rose-200 space-y-1" role="alert"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="mentorship_name" class="block text-[11px] font-mono uppercase tracking-wider text-slate-300 mb-1.5">Full Name *</label>
                                    <input
                                        id="mentorship_name"
                                        name="name"
                                        type="text"
                                        required
                                        placeholder="e.g. Jordan Okafor"
                                        class="w-full px-4 py-2.5 rounded-[2px] bg-obsidian-950 border border-white/15 text-sm text-white focus:outline-none focus:border-neon-400"
                                    >
                                </div>
                                <div>
                                    <label for="mentorship_email" class="block text-[11px] font-mono uppercase tracking-wider text-slate-300 mb-1.5">Email Address *</label>
                                    <input
                                        id="mentorship_email"
                                        name="email"
                                        type="email"
                                        required
                                        placeholder="you@example.com"
                                        class="w-full px-4 py-2.5 rounded-[2px] bg-obsidian-950 border border-white/15 text-sm text-white focus:outline-none focus:border-neon-400"
                                    >
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="mentorship_package" class="block text-[11px] font-mono uppercase tracking-wider text-slate-300 mb-1.5">Preferred Learning Path *</label>
                                    <select
                                        id="mentorship_package"
                                        name="service_interest"
                                        required
                                        class="c28-select w-full px-4 py-2.5 rounded-[2px] bg-obsidian-950 border border-white/15 text-sm text-white focus:outline-none focus:border-neon-400"
                                    >
                                        <option value="Mentorship — Starter" data-budget="₦150,000 (4 weeks)" data-subtitle="4 weeks · 8 classes · ₦150,000">Starter — Web Fundamentals (₦150,000)</option>
                                        <option value="Mentorship — Professional" data-budget="₦250,000 (8 weeks)" data-subtitle="8 weeks · 16 classes · ₦250,000">Professional — Frontend &amp; React (₦250,000)</option>
                                        <option value="Mentorship — Premium" data-budget="₦450,000 (16 weeks)" data-subtitle="16 weeks · 32 classes · ₦450,000" selected>Premium — Full-Stack &amp; DevOps (₦450,000)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="mentorship_timeline" class="block text-[11px] font-mono uppercase tracking-wider text-slate-300 mb-1.5">Preferred Start Window</label>
                                    <select
                                        id="mentorship_timeline"
                                        name="timeline"
                                        class="c28-select w-full px-4 py-2.5 rounded-[2px] bg-obsidian-950 border border-white/15 text-sm text-white focus:outline-none focus:border-neon-400"
                                    >
                                        <option value="Next Available Cohort (1–2 Weeks)" data-subtitle="Ready to confirm schedule soon">Next Available (1–2 Weeks)</option>
                                        <option value="This Month" data-subtitle="Planning to start this month">This Month</option>
                                        <option value="Next Month / Exploring" data-subtitle="Gathering syllabus & schedule details">Next Month / Exploring</option>
                                    </select>
                                </div>
                            </div>

                            <input type="hidden" id="mentorship_budget_range" name="budget_range" value="₦450,000 (16 weeks)">

                            <div>
                                <label for="mentorship_background" class="block text-[11px] font-mono uppercase tracking-wider text-slate-300 mb-1.5">Current Background / Experience Level</label>
                                <input
                                    id="mentorship_background"
                                    name="company"
                                    type="text"
                                    placeholder="e.g. Complete beginner, student, career switcher, junior dev..."
                                    class="w-full px-4 py-2.5 rounded-[2px] bg-obsidian-950 border border-white/15 text-sm text-white focus:outline-none focus:border-neon-400"
                                >
                            </div>

                            <div>
                                <label for="mentorship_message" class="block text-[11px] font-mono uppercase tracking-wider text-slate-300 mb-1.5">Goals &amp; Preferred Session Availability *</label>
                                <textarea
                                    id="mentorship_message"
                                    name="message"
                                    rows="4"
                                    required
                                    placeholder="Tell us what you want to build, your preferred days/times for the two weekly live sessions, or any questions about the curriculum..."
                                    class="w-full px-4 py-2.5 rounded-[2px] bg-obsidian-950 border border-white/15 text-sm text-white focus:outline-none focus:border-neon-400"
                                ></textarea>
                            </div>

                            <button
                                id="mentorshipSubmitBtn"
                                type="submit"
                                class="w-full py-3.5 rounded-[2px] bg-neon-accent hover:bg-neon-400 text-obsidian-950 font-mono font-bold text-xs sm:text-sm tracking-wide transition-colors"
                            >
                                Request Mentorship Enrollment &rarr;
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
