@extends('layouts.app')

@php
    $brandName = $settings['brand.name'] ?? 'C28 — Software & Cloud Engineering';
    $pageUrl = route('pricing.index');
    $pageTitle = 'Transparent Engagement, Pricing & FAQ | ' . $brandName;
    $pageDescription = 'Fixed-scope deployment sprints and monthly cloud engineering retainers built for startups and growing teams, plus founder and technical FAQs.';

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Pricing & FAQ', 'item' => $pageUrl],
        ],
    ];

    $faqSchema = $faqs->isNotEmpty() ? [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqs->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq->question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq->answer,
            ],
        ])->values()->all(),
    ] : null;
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical_url', $pageUrl)

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @if($faqSchema)
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endif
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
                    <span class="text-neon-400">Pricing &amp; FAQ</span>
                </nav>

                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 border border-white/20 bg-[#181818]/90 text-[11px] font-mono text-slate-300 tracking-wide w-fit mb-5">
                        <span>ENGAGEMENT OPTIONS</span>
                        <span class="inline-block w-1.5 h-3 bg-neon-accent/90" aria-hidden="true"></span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-[-0.028em] leading-[1.1] mb-4">
                        Simple, Transparent Engagements Built For Startups
                    </h1>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-7">
                        Start with a fixed-scope deployment sprint or partner with C28 for full-cycle software development and ongoing cloud operations.
                    </p>

                    <div class="inline-flex items-center p-1.5 rounded-full bg-obsidian-950 border border-emerald-500/25">
                        <button
                            id="btnModeSprint"
                            type="button"
                            onclick="window.c28SetPricingMode && window.c28SetPricingMode('sprint')"
                            class="px-5 py-2 rounded-full text-xs font-bold transition-all btn-emerald text-obsidian-950"
                        >
                            Fixed-Scope Project Sprint
                        </button>
                        <button
                            id="btnModeRetainer"
                            type="button"
                            onclick="window.c28SetPricingMode && window.c28SetPricingMode('retainer')"
                            class="px-5 py-2 rounded-full text-xs font-semibold text-slate-400 hover:text-white transition-all"
                        >
                            Ongoing Engineering Retainer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING TIERS -->
    @if($sprintTiers->isNotEmpty() || $retainerTiers->isNotEmpty())
        <section id="engagement" class="py-16 sm:py-20 relative bg-obsidian-950/60 border-b border-emerald-500/15">
            <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
                <!-- Sprint Tiers Grid -->
                <div id="pricingGridSprint" class="grid grid-cols-1 lg:grid-cols-3 gap-7 items-stretch">
                    @foreach($sprintTiers as $tier)
                        <div class="{{ $tier->is_highlighted ? 'glass-card-highlight transform lg:-translate-y-2' : 'glass-card' }} rounded-3xl p-8 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-mono uppercase tracking-wider {{ $tier->is_highlighted ? 'text-neon-400' : 'text-slate-400' }}">
                                        {{ $tier->tier_badge ?? 'ENGAGEMENT TIER' }}
                                    </span>
                                    @if($tier->is_highlighted)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold uppercase bg-neon-400 text-obsidian-950">
                                            MOST POPULAR
                                        </span>
                                    @endif
                                </div>
                                <h2 class="text-xl font-bold text-white mb-2">{{ $tier->name }}</h2>
                                <p class="text-xs text-slate-300 mb-6">{{ $tier->target_audience }}</p>

                                <div class="mb-6 pb-6 border-b border-emerald-500/20">
                                    <span class="text-3xl sm:text-4xl font-extrabold text-white font-mono">{{ $tier->price_label }}</span>
                                    <span class="text-xs text-neon-400 font-mono ml-1">{{ $tier->billing_period }}</span>
                                </div>

                                <div class="text-xs font-semibold text-slate-200 uppercase tracking-wider mb-3">
                                    {{ $tier->features_heading ?? "What's Included:" }}
                                </div>
                                <ul class="space-y-3 text-xs sm:text-sm text-slate-200 mb-8">
                                    @foreach((array) $tier->features as $feature)
                                        <li class="flex items-start gap-2.5">
                                            <span class="text-neon-400 font-bold">&#10003;</span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <button
                                type="button"
                                onclick="window.c28OpenModal && window.c28OpenModal(@js($tier->name . ' (' . $tier->price_label . ')'), 'sprint_fixed')"
                                class="{{ $tier->is_highlighted ? 'btn-emerald text-obsidian-950' : 'text-white bg-white/5 hover:bg-emerald-500/20 border border-emerald-500/30' }} w-full py-3.5 px-5 rounded-full text-xs sm:text-sm font-bold transition"
                            >
                                {{ $tier->cta_label }} &rarr;
                            </button>
                        </div>
                    @endforeach
                </div>

                <!-- Retainer Tiers Grid -->
                <div id="pricingGridRetainer" class="hidden grid grid-cols-1 lg:grid-cols-3 gap-7 items-stretch">
                    @foreach($retainerTiers as $tier)
                        <div class="{{ $tier->is_highlighted ? 'glass-card-highlight transform lg:-translate-y-2' : 'glass-card' }} rounded-3xl p-8 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-mono uppercase tracking-wider {{ $tier->is_highlighted ? 'text-neon-400' : 'text-slate-400' }}">
                                        {{ $tier->tier_badge ?? 'RETAINER TIER' }}
                                    </span>
                                    @if($tier->is_highlighted)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold uppercase bg-neon-400 text-obsidian-950">
                                            RECOMMENDED
                                        </span>
                                    @endif
                                </div>
                                <h2 class="text-xl font-bold text-white mb-2">{{ $tier->name }}</h2>
                                <p class="text-xs text-slate-300 mb-6">{{ $tier->target_audience }}</p>

                                <div class="mb-6 pb-6 border-b border-emerald-500/20">
                                    <span class="text-3xl sm:text-4xl font-extrabold text-white font-mono">{{ $tier->price_label }}</span>
                                    <span class="text-xs text-neon-400 font-mono ml-1">{{ $tier->billing_period }}</span>
                                </div>

                                <div class="text-xs font-semibold text-slate-200 uppercase tracking-wider mb-3">
                                    {{ $tier->features_heading ?? "What's Included:" }}
                                </div>
                                <ul class="space-y-3 text-xs sm:text-sm text-slate-200 mb-8">
                                    @foreach((array) $tier->features as $feature)
                                        <li class="flex items-start gap-2.5">
                                            <span class="text-neon-400 font-bold">&#10003;</span>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <button
                                type="button"
                                onclick="window.c28OpenModal && window.c28OpenModal(@js($tier->name . ' Retainer (' . $tier->price_label . ')'), 'monthly_retainer')"
                                class="{{ $tier->is_highlighted ? 'btn-emerald text-obsidian-950' : 'text-white bg-white/5 hover:bg-emerald-500/20 border border-emerald-500/30' }} w-full py-3.5 px-5 rounded-full text-xs sm:text-sm font-bold transition"
                            >
                                {{ $tier->cta_label }} &rarr;
                            </button>
                        </div>
                    @endforeach
                </div>

                <!-- Regional Scope Transparency & Quote Process -->
                <div class="mt-12 glass-card rounded-3xl p-6 sm:p-8 border border-emerald-500/25">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-6">
                            <span class="text-[11px] font-mono uppercase tracking-widest text-neon-400 block mb-2">
                                FLEXIBLE SCOPING &amp; REGIONAL TRANSPARENCY
                            </span>
                            <h3 class="text-lg sm:text-xl font-bold text-white mb-2">
                                Tailored to Your Scope, Stack &amp; Business Stage
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                Engagements are scoped according to project complexity, infrastructure requirements, and business needs. Pricing may vary by client location and engagement model.
                            </p>
                        </div>
                        <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="p-4 rounded-2xl bg-obsidian-950/80 border border-emerald-500/15">
                                <div class="font-mono text-neon-400 font-bold mb-1">01 // Share Goal</div>
                                <p class="text-slate-400 leading-relaxed">Send a brief overview — no technical spec required upfront.</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-obsidian-950/80 border border-emerald-500/15">
                                <div class="font-mono text-neon-400 font-bold mb-1">02 // Scope Call</div>
                                <p class="text-slate-400 leading-relaxed">We review your app, hosting setup, and timeline together.</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-obsidian-950/80 border border-emerald-500/15">
                                <div class="font-mono text-neon-400 font-bold mb-1">03 // Clear Quote</div>
                                <p class="text-slate-400 leading-relaxed">Receive fixed deliverables, timeline, and transparent pricing.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- TECHNICAL & ENGAGEMENT FAQ -->
    @if($faqs->isNotEmpty())
        <section id="faq" class="py-16 sm:py-20 relative bg-obsidian-900">
            <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                    <div class="lg:col-span-5">
                        <span class="inline-block px-3.5 py-1 rounded-full text-xs font-mono uppercase tracking-widest text-neon-400 section-badge mb-4">
                            FOUNDER &amp; TECHNICAL FAQ
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-4">
                            Have Any Questions?
                        </h2>
                        <p class="text-slate-400 text-sm sm:text-base leading-relaxed mb-8">
                            Clear answers on how C28 combines software development, DevOps automation, and DevSecOps into practical engagements.
                        </p>
                        <div class="glass-card rounded-2xl p-6 border border-emerald-500/25">
                            <div class="text-sm font-bold text-white mb-1">Need a custom scope or architecture review?</div>
                            <p class="text-xs text-slate-400 mb-4">
                                Tell us about your current codebase or cloud setup and we'll give you an honest assessment of the best next step.
                            </p>
                            <a
                                href="{{ route('contact') }}"
                                class="inline-flex items-center gap-1.5 btn-emerald text-obsidian-950 font-bold text-xs px-5 py-2.5 rounded-full"
                            >
                                <span>Go to Scope Intake</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-7 space-y-3">
                        @foreach($faqs as $idx => $faq)
                            <div class="glass-card rounded-2xl overflow-hidden">
                                <button
                                    type="button"
                                    onclick="window.c28ToggleFaq && window.c28ToggleFaq({{ $idx }})"
                                    class="w-full px-6 py-5 text-left flex items-center justify-between gap-4"
                                >
                                    <span class="text-sm sm:text-base font-bold text-white">{{ $faq->question }}</span>
                                    <span data-faq-icon="{{ $idx }}" class="text-neon-400 font-mono text-lg">{{ $idx === 0 ? '−' : '+' }}</span>
                                </button>
                                <div data-faq-body="{{ $idx }}" class="{{ $idx === 0 ? '' : 'hidden' }} px-6 pb-5 text-xs sm:text-sm text-slate-300 leading-relaxed border-t border-emerald-500/10 pt-4">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection
