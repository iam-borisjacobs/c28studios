@extends('layouts.app')

@php
    $brandName = $settings['brand.name'] ?? 'C28 — Software & Cloud Engineering';
    $consoleTabs = (array) ($settings['hero.console_tabs'] ?? []);
    $firstTabKey = array_key_first($consoleTabs) ?? 'pipeline';
    $firstTab = $consoleTabs[$firstTabKey] ?? ['logs' => [], 'outcome' => ''];
    $scenarios = (array) ($settings['scenarios.items'] ?? []);
    $firstArtifact = $codeArtifacts[0] ?? ['title' => '.github/workflows/deploy-production.yml', 'code' => ''];
    $pageUrl = route('services.index');
    $pageTitle = 'Services, DevOps Pipeline & Engineering Artifacts | ' . $brandName;
    $pageDescription = 'Explore C28\'s 4-tier service hierarchy: DevOps & Cloud Engineering, DevSecOps Integration, Software Development, and Website Development, plus live pipeline telemetry and real production configs.';

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => $pageUrl],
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
                    <span class="text-neon-400">Services</span>
                </nav>

                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 border border-white/20 bg-[#181818]/90 text-[11px] font-mono text-slate-300 tracking-wide w-fit mb-5">
                        <span>UNIFIED 4-TIER SERVICE ARCHITECTURE</span>
                        <span class="inline-block w-1.5 h-3 bg-neon-accent/90" aria-hidden="true"></span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-[-0.028em] leading-[1.1] mb-4">
                        How Our Connected Engineering Studio Works
                    </h1>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-7">
                        Four connected disciplines under one roof: we build the software, containerize and deploy it, integrate DevSecOps security gates into the pipeline, and maintain production infrastructure reliably.
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <button
                            type="button"
                            onclick="window.c28OpenModal && window.c28OpenModal('Full Studio Discovery')"
                            class="px-6 py-3 bg-neon-accent hover:bg-neon-400 text-obsidian-950 font-bold text-xs font-mono tracking-wide transition-colors rounded-[2px]"
                        >
                            Start Your Project &rarr;
                        </button>
                        <a
                            href="{{ route('pricing.index') }}"
                            class="px-6 py-3 border border-white/20 bg-[#181818] hover:border-white/40 text-xs font-mono text-slate-200 transition-colors rounded-[2px]"
                        >
                            View Pricing &amp; Sprints
                        </a>
                        <a
                            href="{{ route('blueprint.index') }}"
                            class="px-6 py-3 border border-white/15 bg-transparent hover:border-neon-accent/50 text-xs font-mono text-slate-300 hover:text-neon-400 transition-colors rounded-[2px]"
                        >
                            10-Step Blueprint
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4-TIER CONNECTED SERVICE ARCHITECTURE -->
    <section id="services" class="py-16 sm:py-20 relative bg-obsidian-950/60 border-b border-emerald-500/15">
        <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-4 glass-card-highlight rounded-3xl p-8 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl btn-emerald flex items-center justify-center text-obsidian-950 font-extrabold text-lg mb-6">
                            C28
                        </div>
                        <span class="text-xs font-mono uppercase tracking-widest text-neon-400 block mb-2">
                            DIRECT ENGINEERING PARTNER
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight mb-4">
                            One Cohesive Partner From Code to Cloud
                        </h2>
                        <p class="text-sm text-slate-200 leading-relaxed mb-6">
                            Work directly with an engineering studio that bridges full-stack application development with the Linux, Docker, Nginx, and CI/CD infrastructure required to operate reliably in production.
                        </p>
                        <ul class="space-y-2.5 text-xs text-slate-200 mb-8 font-mono">
                            <li class="flex items-center gap-2"><span class="text-neon-400">&#10003;</span> Zero layers of agency account bloat</li>
                            <li class="flex items-center gap-2"><span class="text-neon-400">&#10003;</span> Full repository &amp; server ownership handoff</li>
                            <li class="flex items-center gap-2"><span class="text-neon-400">&#10003;</span> Scoped to deliverables we execute with confidence</li>
                        </ul>
                    </div>
                    <button
                        type="button"
                        onclick="window.c28OpenModal && window.c28OpenModal('Full Studio Discovery')"
                        class="btn-emerald text-obsidian-950 font-bold text-sm px-6 py-3.5 rounded-full w-full flex items-center justify-center gap-2"
                    >
                        <span>Scope Your Project</span>
                        <span>&rarr;</span>
                    </button>
                </div>

                <div class="lg:col-span-8 space-y-6">
                    @php
                        $coreSvc = $services->filter(fn ($s) => in_array($s->tier, ['primary', 'secondary'], true));
                        $supportingSvc = $services->filter(fn ($s) => ! in_array($s->tier, ['primary', 'secondary'], true));
                    @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($coreSvc as $service)
                            <div id="service-{{ $service->slug }}" class="{{ $service->tier === 'primary' ? 'glass-card-highlight' : 'glass-card border-emerald-500/35' }} rounded-3xl p-7 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-5">
                                        <span class="text-[11px] font-mono uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $service->tier === 'primary' ? 'bg-neon-400 text-obsidian-950 font-bold' : 'bg-emerald-500/15 text-neon-400 border border-emerald-500/30' }}">
                                            {{ $service->tier_badge ?? $service->tierLabel() }}
                                        </span>
                                        <span class="text-[10px] font-mono uppercase text-slate-400">
                                            {{ $service->tier === 'primary' ? 'PRIMARY SPECIALIZATION' : 'SECONDARY SPECIALIZATION' }}
                                        </span>
                                    </div>

                                    <h3 class="text-xl font-bold text-white mb-2">{{ $service->title }}</h3>
                                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed mb-4">
                                        {{ $service->short_outcome }}
                                    </p>
                                    @if(filled($service->description))
                                        <p class="text-xs text-slate-300 leading-relaxed mb-4">
                                            {{ $service->description }}
                                        </p>
                                    @endif
                                </div>

                                @if(is_array($service->deliverables) && count($service->deliverables) > 0)
                                    <div class="pt-4 border-t border-emerald-500/20 text-xs text-slate-200 space-y-1.5 font-mono">
                                        @foreach($service->deliverables as $deliverable)
                                            <div>&bull; {{ $deliverable }}</div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if($supportingSvc->isNotEmpty())
                        <div>
                            <div class="text-[11px] font-mono uppercase tracking-widest text-slate-400 mb-3 px-1">
                                Supporting Engineering Services
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($supportingSvc as $service)
                                    <div id="service-{{ $service->slug }}" class="glass-card rounded-2xl p-6 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between gap-2 mb-4">
                                                <span class="text-[10px] font-mono uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-white/5 text-slate-300 border border-white/10">
                                                    {{ $service->tier_badge ?? $service->tierLabel() }}
                                                </span>
                                                <span class="text-[10px] font-mono uppercase text-slate-500">SUPPORTING</span>
                                            </div>

                                            <h3 class="text-lg font-bold text-white mb-2">{{ $service->title }}</h3>
                                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-3">
                                                {{ $service->short_outcome }}
                                            </p>
                                            @if(filled($service->description))
                                                <p class="text-xs text-slate-400 leading-relaxed mb-4">
                                                    {{ $service->description }}
                                                </p>
                                            @endif
                                        </div>

                                        @if(is_array($service->deliverables) && count($service->deliverables) > 0)
                                            <div class="pt-4 border-t border-white/10 text-xs text-slate-400 space-y-1.5 font-mono">
                                                @foreach($service->deliverables as $deliverable)
                                                    <div>&bull; {{ $deliverable }}</div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- INTERACTIVE LIVE CONTROL PLANE CONSOLE -->
    <section id="control-plane" class="py-16 sm:py-20 bg-obsidian-900 border-b border-white/10">
        <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
            <div class="max-w-2xl mb-10">
                <span class="inline-block px-3.5 py-1 rounded-full text-xs font-mono uppercase tracking-widest text-neon-400 section-badge mb-3">
                    LIVE DELIVERY TELEMETRY
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mb-2">
                    Interactive Production Control Plane
                </h2>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Inspect each operational layer from automated GitHub Actions builds and Trivy scans to Nginx TLS 1.3 routing.
                </p>
            </div>

            <div class="glass-card rounded-2xl border border-emerald-500/30 overflow-hidden shadow-2xl">
                <div class="bg-obsidian-950/90 border-b border-emerald-500/15 px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500/80"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400/80"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-neon-400"></span>
                        </div>
                        <span class="text-xs font-mono text-slate-300 flex items-center gap-2">
                            <span class="text-neon-400 font-semibold">c28-control-plane</span>
                            <span class="text-slate-600">/</span>
                            <span>production-delivery-pipeline.yml</span>
                        </span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span id="consoleStatusBadge" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-mono bg-emerald-500/15 text-neon-400 border border-emerald-500/30">
                            PRODUCTION HEALTHY • 99.98% UPTIME
                        </span>
                        <button type="button" onclick="window.c28TriggerConsoleDeploy && window.c28TriggerConsoleDeploy()" class="text-xs font-mono bg-emerald-500/20 hover:bg-emerald-500/30 text-neon-400 border border-emerald-500/40 px-3 py-1 rounded-md transition">
                            &#9654; Simulate Push
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 min-h-[360px]">
                    <div class="lg:col-span-3 bg-obsidian-950/60 border-b lg:border-b-0 lg:border-r border-emerald-500/15 p-4 flex flex-col justify-between">
                        <div>
                            <div class="text-[11px] font-mono uppercase tracking-wider text-slate-400 mb-3 px-2">
                                Engineering Modules
                            </div>
                            <div class="space-y-1.5">
                                @foreach($consoleTabs as $tabKey => $tabData)
                                    <button
                                        type="button"
                                        onclick="window.c28SwitchConsoleTab && window.c28SwitchConsoleTab(@js($tabKey))"
                                        data-tab="{{ $tabKey }}"
                                        class="console-tab-btn w-full text-left px-3 py-2.5 rounded-lg text-xs font-medium flex items-center justify-between {{ $tabKey === $firstTabKey ? 'bg-emerald-500/15 text-neon-400 border border-emerald-500/30' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent' }}"
                                    >
                                        <span>{{ data_get($tabData, 'label', ucfirst($tabKey)) }}</span>
                                        <span class="font-mono text-[10px] opacity-80">{{ data_get($tabData, 'badge', 'OK') }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-6 p-3 rounded-xl bg-emerald-950/40 border border-emerald-500/20">
                            <div class="text-[11px] font-semibold text-neon-400 mb-1">Why Teams Partner With C28</div>
                            <p class="text-[11px] text-slate-300 leading-relaxed">
                                We deliver a live, monitored, and secure application in production—not a disconnected pile of code or cloud buzzwords.
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-9 p-5 sm:p-6 flex flex-col justify-between bg-obsidian-900/50">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                            <div class="p-3 rounded-xl bg-obsidian-950/80 border border-emerald-500/20">
                                <div class="flex items-center justify-between text-[11px] text-slate-400 font-mono mb-1">
                                    <span>STEP 01</span>
                                    <span class="text-neon-400">&#10003; 1.2s</span>
                                </div>
                                <div class="text-xs font-bold text-white">GitHub Push Hook</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">main &rarr; GitHub Actions</div>
                            </div>
                            <div class="p-3 rounded-xl bg-obsidian-950/80 border border-emerald-500/20">
                                <div class="flex items-center justify-between text-[11px] text-slate-400 font-mono mb-1">
                                    <span>STEP 02</span>
                                    <span class="text-neon-400">&#10003; 18.4s</span>
                                </div>
                                <div class="text-xs font-bold text-white">Docker Build &amp; Scan</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">0 Critical CVEs / Secrets OK</div>
                            </div>
                            <div class="p-3 rounded-xl bg-obsidian-950/80 border border-emerald-500/20">
                                <div class="flex items-center justify-between text-[11px] text-slate-400 font-mono mb-1">
                                    <span>STEP 03</span>
                                    <span class="text-neon-400">&#10003; 4.1s</span>
                                </div>
                                <div class="text-xs font-bold text-white">Nginx Reverse Proxy</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Zero-downtime swap + TLS 1.3</div>
                            </div>
                            <div class="p-3 rounded-xl bg-obsidian-950/80 border border-emerald-500/20">
                                <div class="flex items-center justify-between text-[11px] text-slate-400 font-mono mb-1">
                                    <span>STEP 04</span>
                                    <span class="text-neon-400">LIVE</span>
                                </div>
                                <div class="text-xs font-bold text-white">Health &amp; Cost Monitor</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Disk 28% • Latency 42ms</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-4 rounded-xl bg-obsidian-950/90 border border-emerald-500/20 font-mono text-xs">
                                <div class="flex items-center justify-between text-slate-400 pb-2 mb-2 border-b border-emerald-500/10">
                                    <span>TERMINAL // DEPLOYMENT STREAM</span>
                                    <span class="text-neon-400">ssh deploy@prod-node-01</span>
                                </div>
                                <div id="consoleTerminalLogs" class="space-y-1.5 text-[11px] text-slate-300 leading-relaxed">
                                    @foreach((array) data_get($firstTab, 'logs', []) as $logLine)
                                        <div class="text-slate-300">{{ $logLine }}</div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="p-4 rounded-xl bg-obsidian-950/90 border border-emerald-500/20 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-semibold text-white">Customer-Focused Outcome</span>
                                        <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-emerald-500/15 text-neon-400">DevOps + DevSecOps</span>
                                    </div>
                                    <p id="consoleOutcomeDescription" class="text-xs text-slate-300 leading-relaxed mb-4">
                                        {{ data_get($firstTab, 'outcome') }}
                                    </p>
                                </div>
                                <div class="grid grid-cols-3 gap-2 pt-3 border-t border-emerald-500/10 text-center">
                                    <div>
                                        <div class="text-sm font-bold text-neon-400 font-mono">0m</div>
                                        <div class="text-[10px] text-slate-400">Release Downtime</div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-white font-mono">100%</div>
                                        <div class="text-[10px] text-slate-400">Automated Checks</div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-neon-400 font-mono">-32%</div>
                                        <div class="text-[10px] text-slate-400">Cloud Waste</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCTION CODE ARTIFACT INSPECTOR -->
    <section id="capabilities" class="py-16 sm:py-20 relative border-b border-emerald-500/15">
        <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
            <div class="glass-card rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-10 relative overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center">
                    <div class="lg:col-span-5 min-w-0 space-y-4 sm:space-y-5">
                        <div class="inline-flex items-center gap-2 text-xs font-mono text-neon-400">
                            <span class="w-2 h-2 rounded-full bg-neon-400"></span>
                            VERIFIABLE PRODUCTION ARTIFACTS
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-white leading-snug">
                            Real Engineering Configurations, Not Marketing Fluff
                        </h2>
                        <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                            Inspect the actual multi-stage Dockerfiles, GitHub Actions CI/CD pipelines with Trivy vulnerability gates, and hardened Nginx TLS 1.3 configurations we implement for production systems.
                        </p>
                        <div class="pt-1 sm:pt-2 flex flex-wrap items-center gap-3">
                            <button
                                type="button"
                                onclick="window.c28OpenModal && window.c28OpenModal('CI/CD & Deployment Automation')"
                                class="btn-emerald text-obsidian-950 font-bold text-xs sm:text-sm px-5 py-2.5 rounded-full w-full sm:w-auto text-center justify-center"
                            >
                                Automate Your Releases
                            </button>
                        </div>
                    </div>

                    <div class="lg:col-span-7 min-w-0">
                        <div class="rounded-2xl bg-obsidian-950/95 border border-neon-400/40 shadow-[0_0_40px_-10px_rgba(16,185,129,0.3)] overflow-hidden">
                            <div class="px-3.5 sm:px-4 py-2.5 sm:py-3 bg-emerald-950/40 border-b border-emerald-500/20 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500/80"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400/80"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-neon-400"></span>
                                    </div>
                                    <span id="codeFileTitle" class="text-[11px] sm:text-xs font-mono text-neon-400 font-semibold truncate ml-1">{{ data_get($firstArtifact, 'title') }}</span>
                                </div>
                                <button
                                    id="codeCopyBtn"
                                    type="button"
                                    onclick="window.c28CopyCode && window.c28CopyCode(this)"
                                    data-code="{{ data_get($firstArtifact, 'code') }}"
                                    class="shrink-0 text-[11px] font-mono px-2.5 py-1 rounded-md bg-emerald-500/15 hover:bg-emerald-500/25 text-neon-400 border border-emerald-500/30 transition"
                                >
                                    Copy
                                </button>
                            </div>

                            <div class="px-3 sm:px-4 py-2 bg-obsidian-900/80 border-b border-emerald-500/15 flex items-center gap-1.5 overflow-x-auto">
                                @foreach($codeArtifacts as $idx => $artifact)
                                    @php
                                        $fullTitle = (string) data_get($artifact, 'title', 'artifact');
                                        $shortTitle = basename(str_replace('\\', '/', $fullTitle));
                                    @endphp
                                    <button
                                        type="button"
                                        onclick="window.c28SelectArtifact && window.c28SelectArtifact({{ $idx }})"
                                        class="snippet-btn whitespace-nowrap shrink-0 text-[11px] font-mono px-2.5 sm:px-3 py-1.5 rounded-lg transition {{ $idx === 0 ? 'bg-emerald-500/20 text-neon-400 border border-emerald-500/30 font-semibold' : 'text-slate-400 hover:text-white border border-transparent' }}"
                                    >
                                        <span class="sm:hidden">{{ $shortTitle }}</span>
                                        <span class="hidden sm:inline">{{ $fullTitle }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <pre class="p-3.5 sm:p-5 text-[11px] sm:text-xs font-mono text-slate-200 overflow-x-auto leading-relaxed max-w-full"><code id="codeBlockContent">{{ data_get($firstArtifact, 'code') }}</code></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOUNDER BOTTLENECK SCENARIOS -->
    @if(count($scenarios) > 0)
        <section id="scenarios" class="py-16 sm:py-20 relative bg-obsidian-950/60">
            <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
                <div class="max-w-3xl mb-12">
                    <span class="inline-block px-3.5 py-1 rounded-full text-xs font-mono uppercase tracking-widest text-neon-400 section-badge mb-4">
                        FOUNDER BOTTLENECKS SOLVED
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mb-3">
                        Real Engineering Problems We Solve For Teams
                    </h2>
                    <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                        Whether you're moving from local development to your first production server or replacing fragile manual releases, here is how C28 steps in.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($scenarios as $scenario)
                        <div class="glass-card rounded-2xl p-6 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-9 h-9 rounded-full bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-neon-400 font-mono text-xs font-bold">
                                        {{ data_get($scenario, 'code', 'S1') }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-white">{{ data_get($scenario, 'title') }}</div>
                                        <div class="text-[11px] text-slate-400">{{ data_get($scenario, 'subtitle') }}</div>
                                    </div>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-300 italic mb-4">
                                    "{{ data_get($scenario, 'quote') }}"
                                </p>
                            </div>
                            <div class="pt-3 border-t border-emerald-500/15 text-xs text-neon-400 font-mono">
                                &rarr; C28 Solution: {{ data_get($scenario, 'solution') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <script>
        window.__C28_STATE__ = {
            consoleTabs: @js($consoleTabs),
            codeArtifacts: @js($codeArtifacts),
        };
    </script>
@endsection
