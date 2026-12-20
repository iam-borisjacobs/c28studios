@extends('layouts.app')

@php
    $brandName = $settings['brand.name'] ?? 'C28 — Software & Cloud Engineering';
    $blueprintSteps = (array) ($settings['blueprint.steps'] ?? []);
    $activeBpIndex = isset($blueprintSteps[2]) ? 2 : 0;
    $activeBp = $blueprintSteps[$activeBpIndex] ?? ($blueprintSteps[0] ?? []);
    $pageUrl = route('blueprint.index');
    $pageTitle = '10-Step Localhost-to-Production Blueprint | ' . $brandName;
    $pageDescription = 'Explore C28\'s 10-step delivery sequence taking web applications from local code and Docker containerization to hardened Linux servers, Nginx TLS 1.3, automated CI/CD, and DevSecOps monitoring.';

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => '10-Step Blueprint', 'item' => $pageUrl],
        ],
    ];
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical_url', $pageUrl)

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
    <!-- ARCHITECTURAL PAGE HEADER -->
    <section class="bg-[#181818] border-b border-white/15">
        <div class="w-full px-3 sm:px-6 lg:px-10 xl:px-12">
            <div class="w-full border-x border-white/15 bg-hero-hatch px-6 py-12 sm:px-10 sm:py-16 lg:px-14 relative">
                <span aria-hidden="true" class="hidden lg:block absolute -top-2.5 -left-1.5 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>
                <span aria-hidden="true" class="hidden lg:block absolute -top-2.5 -right-1.5 font-mono text-xs text-white/40 select-none pointer-events-none">+</span>

                <nav class="flex items-center gap-2 text-[11px] font-mono uppercase tracking-[0.14em] text-slate-400 mb-6" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-neon-400 transition-colors">Home</a>
                    <span class="text-slate-600">/</span>
                    <span class="text-neon-400">Blueprint</span>
                </nav>

                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 border border-white/20 bg-[#181818]/90 text-[11px] font-mono text-slate-300 tracking-wide w-fit mb-5">
                        <span>PROVEN DELIVERY SEQUENCE</span>
                        <span class="inline-block w-1.5 h-3 bg-neon-accent/90" aria-hidden="true"></span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-[-0.028em] leading-[1.1] mb-4">
                        From Local Application To Hardened Production
                    </h1>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-7">
                        Select any milestone in our 10-step engineering blueprint below to inspect how we take a web application from local source code to a monitored, automated production server.
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <button
                            type="button"
                            onclick="window.c28OpenModal && window.c28OpenModal('10-Step Blueprint Architecture Review')"
                            class="px-6 py-3 bg-neon-accent hover:bg-neon-400 text-obsidian-950 font-bold text-xs font-mono tracking-wide transition-colors rounded-[2px]"
                        >
                            Audit My Pipeline &rarr;
                        </button>
                        <a
                            href="{{ route('projects.index') }}"
                            class="px-6 py-3 border border-white/20 bg-[#181818] hover:border-white/40 text-xs font-mono text-slate-200 transition-colors rounded-[2px]"
                        >
                            See Real Implementations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6-STAGE C28 ENGINEERING WORKFLOW -->
    @if(!empty($workflowStages))
        <section id="how-we-work" class="py-16 sm:py-20 relative bg-obsidian-900 border-b border-emerald-500/15">
            <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
                <div class="max-w-3xl mb-10">
                    <span class="inline-block px-3.5 py-1 rounded-full text-xs font-mono uppercase tracking-widest text-neon-400 section-badge mb-3">
                        HOW WE WORK
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mb-3">
                        The 6-Stage C28 Engineering Workflow
                    </h2>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Every engagement follows a repeatable six-stage delivery structure so you always know what happens next, what is being verified, and what you receive at handover.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($workflowStages as $stage)
                        <div class="glass-card rounded-2xl p-6 border border-emerald-500/20">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="px-2.5 py-1 rounded-md bg-emerald-500/15 border border-emerald-500/30 text-neon-400 font-mono text-xs font-bold">
                                    {{ $stage['number'] }}
                                </span>
                                <h3 class="text-base font-bold text-white">{{ $stage['title'] }}</h3>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                {{ $stage['summary'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- INTERACTIVE 10-STEP PRODUCTION BLUEPRINT -->
    @if(count($blueprintSteps) > 0)
        <section id="blueprint" class="py-16 sm:py-20 relative bg-obsidian-950">
            <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
                <div class="glass-card rounded-3xl p-6 sm:p-10 lg:p-12 relative overflow-hidden border border-emerald-500/25">
                    <div class="relative z-10 w-full">
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5 mb-8">
                            @foreach($blueprintSteps as $idx => $stepItem)
                                <button
                                    type="button"
                                    onclick="window.c28SelectBlueprintStep && window.c28SelectBlueprintStep({{ $idx }})"
                                    class="blueprint-node-btn px-4 py-3.5 rounded-xl text-left font-mono text-xs transition-all border {{ $idx === $activeBpIndex ? 'btn-emerald text-obsidian-950 font-bold border-neon-400 shadow-lg' : 'bg-obsidian-950/85 text-slate-300 border-emerald-500/20 hover:border-neon-400/50 hover:text-white' }}"
                                >
                                    <div class="text-[10px] opacity-75 mb-1">STEP {{ data_get($stepItem, 'step', sprintf('%02d', $idx + 1)) }}</div>
                                    <div class="leading-snug font-semibold">{{ data_get($stepItem, 'short', data_get($stepItem, 'title')) }}</div>
                                </button>
                            @endforeach
                        </div>

                        <div class="rounded-2xl p-6 sm:p-8 bg-obsidian-900/90 border border-emerald-500/30">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 mb-6 border-b border-emerald-500/15">
                                <div>
                                    <span id="bpStepNumber" class="text-xs font-mono uppercase tracking-widest text-neon-400 block mb-1">
                                        STEP {{ data_get($activeBp, 'step', '01') }} OF {{ count($blueprintSteps) }} • {{ data_get($activeBp, 'category', 'ENGINEERING') }}
                                    </span>
                                    <h2 id="bpStepTitle" class="text-xl sm:text-2xl font-bold text-white">
                                        {{ data_get($activeBp, 'title') }}
                                    </h2>
                                </div>
                                <span id="bpStepDeliverable" class="text-xs font-mono px-3.5 py-1.5 rounded-lg bg-emerald-500/15 text-neon-400 border border-emerald-500/30 self-start md:self-center">
                                    {{ data_get($activeBp, 'deliverable') }}
                                </span>
                            </div>
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                                <div class="lg:col-span-7 space-y-3">
                                    <p id="bpStepProblem" class="text-sm sm:text-base text-slate-300 leading-relaxed">
                                        {{ data_get($activeBp, 'problem') }}
                                    </p>
                                    <div id="bpStepOutcome" class="text-xs sm:text-sm text-neon-400 font-medium">
                                        &#10003; {{ data_get($activeBp, 'outcome') }}
                                    </div>
                                </div>
                                <div class="lg:col-span-5 bg-obsidian-950 rounded-xl p-4 border border-emerald-500/25 font-mono text-xs text-slate-300">
                                    <div class="text-slate-400 mb-1.5">// Verification Command</div>
                                    <div id="bpStepCommand" class="text-neon-400 break-all">{{ data_get($activeBp, 'cmd') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Compact End-to-End Handoff CTA -->
                <div class="mt-10 glass-card-highlight rounded-3xl p-8 sm:p-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="max-w-2xl">
                        <span class="text-xs font-mono uppercase tracking-widest text-neon-400 block mb-2">READY TO SHIP WITHOUT DOWNTIME?</span>
                        <h3 class="text-2xl font-extrabold text-white mb-2">Want C28 to implement this pipeline on your repository?</h3>
                        <p class="text-sm text-slate-300 leading-relaxed">
                            Every Dockerfile, workflow file, Nginx config, and operational runbook lives directly inside your own GitHub and cloud accounts.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <a href="{{ route('pricing.index') }}" class="px-6 py-3 rounded-full border border-white/20 text-xs font-mono text-slate-200 hover:border-neon-400 transition">
                            View Sprint Pricing
                        </a>
                        <a href="{{ route('contact') }}" class="btn-emerald px-6 py-3 rounded-full text-obsidian-950 font-bold text-xs font-mono">
                            Scope Your Deployment &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <script>
        window.__C28_STATE__ = {
            blueprintSteps: @js($blueprintSteps),
        };
    </script>
@endsection
