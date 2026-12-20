@extends('layouts.app')

@php
    $brandName = $settings['brand.name'] ?? 'C28 — Software & Cloud Engineering';
    $pageUrl = route('projects.index');
    $pageTitle = 'Case Studies, Engineering Projects & Lab Demonstrations | ' . $brandName;
    $pageDescription = 'Transparent technical dossiers clearly labeled as Client Case Studies, Engineering Projects, Lab Demonstrations, or Technical Research.';

    $counts = [
        'client_production' => $projects->filter(fn ($p) => $p->isClientProduction())->count(),
        'engineering_project' => $projects->filter(fn ($p) => $p->isEngineeringProject())->count(),
        'lab_demonstration' => $projects->filter(fn ($p) => $p->isLabDemonstration())->count(),
        'technical_research' => $projects->filter(fn ($p) => $p->isTechnicalResearch())->count(),
    ];

    $workTypeBadgeClass = static function (string $workType): string {
        return match ($workType) {
            'client_production' => 'bg-emerald-500/20 text-neon-400 border border-emerald-500/40',
            'engineering_project' => 'bg-indigo-500/20 text-indigo-300 border border-indigo-400/35',
            'technical_research' => 'bg-amber-500/15 text-amber-300 border border-amber-400/35',
            default => 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30',
        };
    };

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Projects & Lab', 'item' => $pageUrl],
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
                    <span class="text-neon-400">Projects &amp; Lab</span>
                </nav>

                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 border border-white/20 bg-[#181818]/90 text-[11px] font-mono text-slate-300 tracking-wide w-fit mb-5">
                        <span>TRANSPARENT TECHNICAL EVIDENCE</span>
                        <span class="inline-block w-1.5 h-3 bg-neon-accent/90" aria-hidden="true"></span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-[-0.028em] leading-[1.1] mb-4">
                        Client Case Studies, Engineering Projects &amp; Lab Demonstrations
                    </h1>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-7">
                        Every dossier explicitly discloses whether it was delivered for a paying client, built as a studio engineering project, or simulated in our DevOps lab — with measurable verification conditions.
                    </p>

                    <!-- 4-Type Work Classification Filter Pills -->
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter projects by classification">
                        <button
                            type="button"
                            onclick="window.c28FilterProjects && window.c28FilterProjects('all')"
                            data-project-filter="all"
                            class="px-4 py-2 rounded-full text-xs font-mono font-bold transition btn-emerald text-obsidian-950"
                        >
                            All ({{ $projects->count() }})
                        </button>
                        @foreach(\App\Models\Project::WORK_TYPES as $typeKey => $typeLabel)
                            <button
                                type="button"
                                onclick="window.c28FilterProjects && window.c28FilterProjects(@js($typeKey))"
                                data-project-filter="{{ $typeKey }}"
                                class="px-4 py-2 rounded-full text-xs font-mono text-slate-300 bg-obsidian-950/90 border border-white/15 hover:border-neon-400/50 transition"
                            >
                                {{ $typeLabel }} ({{ $counts[$typeKey] ?? 0 }})
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FULL PROJECTS ARCHIVE -->
    <section id="projects" class="py-16 sm:py-20 relative">
        <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
            @if($projects->isNotEmpty())
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
                    @foreach($projects as $project)
                        <article
                            data-project-card
                            data-work-type="{{ $project->work_type }}"
                            class="glass-card rounded-3xl p-7 flex flex-col justify-between border border-emerald-500/25"
                        >
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                                    <span class="text-[11px] font-mono font-bold uppercase tracking-wider px-3 py-1 rounded-full {{ $workTypeBadgeClass($project->work_type) }}">
                                        {{ $project->workTypeLabel() }}
                                    </span>
                                    @if($project->service)
                                        <span class="text-[11px] font-mono text-slate-400">
                                            {{ $project->service->title }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="text-xl font-bold text-white mb-3 leading-snug">
                                    <a href="{{ route('projects.show', $project->slug) }}" class="hover:text-neon-400 transition-colors">
                                        {{ $project->title }}
                                    </a>
                                </h2>

                                <div class="space-y-3 text-xs sm:text-sm text-slate-300 mb-5">
                                    <div class="p-3.5 rounded-xl bg-obsidian-950/80 border border-emerald-500/15 leading-relaxed">
                                        <span class="font-mono text-rose-400 uppercase block mb-1 text-[11px]">Problem //</span>
                                        {{ $project->problem_summary }}
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-obsidian-950/80 border border-emerald-500/20 leading-relaxed">
                                        <span class="font-mono text-neon-400 uppercase block mb-1 text-[11px]">C28 Solution //</span>
                                        {{ $project->solution_summary }}
                                    </div>
                                </div>

                                @if(filled($project->verification_context))
                                    <div class="p-3 rounded-xl bg-obsidian-950/90 border border-white/10 text-[11px] font-mono text-slate-400 leading-relaxed mb-4">
                                        <span class="text-slate-300 font-semibold">Conditions:</span> {{ $project->verification_context }}
                                    </div>
                                @endif

                                @if(is_array($project->outcome_metrics) && count($project->outcome_metrics) > 0)
                                    <div class="grid grid-cols-3 gap-2 py-3 border-y border-emerald-500/15 text-center mb-4">
                                        @foreach(array_slice($project->outcome_metrics, 0, 3) as $metric)
                                            <div>
                                                <div class="text-sm font-bold font-mono text-neon-400">{{ data_get($metric, 'value') }}</div>
                                                <div class="text-[10px] text-slate-400">{{ data_get($metric, 'label') }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if(is_array($project->tech_stack) && count($project->tech_stack) > 0)
                                    <div class="flex flex-wrap gap-1.5 mb-6">
                                        @foreach($project->tech_stack as $tech)
                                            <span class="text-[10px] font-mono px-2.5 py-0.5 rounded-full bg-obsidian-950 text-slate-300 border border-emerald-500/20">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <a
                                href="{{ route('projects.show', $project->slug) }}"
                                class="inline-flex items-center justify-between w-full px-4 py-3 rounded-xl bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-500/30 text-xs font-mono font-bold text-neon-400 transition"
                            >
                                <span>Inspect Architecture &amp; Artifacts</span>
                                <span>&rarr;</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="glass-card rounded-2xl p-10 text-center text-sm text-slate-400 font-mono">
                    No published architecture dossiers yet.
                </div>
            @endif
        </div>
    </section>

    <!-- VERIFIED CLIENT TESTIMONIALS (ONLY RENDERED WHEN REAL VERIFIED QUOTES EXIST) -->
    @if(isset($testimonials) && $testimonials->isNotEmpty())
        <section class="py-16 bg-obsidian-950/60 border-t border-emerald-500/15">
            <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
                <div class="max-w-2xl mb-10">
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-mono uppercase tracking-widest text-neon-400 section-badge mb-3">
                        VERIFIED CLIENT FEEDBACK
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        Client Testimonials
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
@endsection
