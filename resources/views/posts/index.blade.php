@extends('layouts.app')

@php
    $brandName = $settings['brand.name'] ?? 'C28 — Software & Cloud Engineering';
    $pageUrl = route('posts.index');
    $pageTitle = 'Engineering Walkthroughs & Lab Notes | ' . $brandName;
    $pageDescription = 'Practical DevOps demonstrations, DevSecOps security gates, software & web architecture lessons, and engineering lab notes from C28 Studios.';

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Lab Notes', 'item' => $pageUrl],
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
                    <span class="text-neon-400">Lab Notes</span>
                </nav>

                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 border border-white/20 bg-[#181818]/90 text-[11px] font-mono text-slate-300 tracking-wide w-fit mb-5">
                        <span>SHOW WHAT WE KNOW BY DEMONSTRATING WHAT WE DO</span>
                        <span class="inline-block w-1.5 h-3 bg-neon-accent/90" aria-hidden="true"></span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-[-0.028em] leading-[1.1] mb-4">
                        Practical Engineering Walkthroughs &amp; Lab Notes
                    </h1>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-7">
                        Real deployment architectures, DevSecOps pipeline gates, and practical engineering lessons across our five core focus areas.
                    </p>

                    <!-- Category Filter Pills -->
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter walkthroughs by category">
                        <button
                            type="button"
                            onclick="window.c28FilterPosts && window.c28FilterPosts('all')"
                            data-post-filter="all"
                            class="px-3.5 py-1.5 rounded-full text-xs font-mono font-bold transition btn-emerald text-obsidian-950"
                        >
                            All ({{ $posts->count() }})
                        </button>
                        @foreach($categories as $catKey => $catLabel)
                            <button
                                type="button"
                                onclick="window.c28FilterPosts && window.c28FilterPosts(@js($catKey))"
                                data-post-filter="{{ $catKey }}"
                                class="px-3.5 py-1.5 rounded-full text-xs font-mono text-slate-300 bg-obsidian-950/90 border border-white/15 hover:border-neon-400/50 transition"
                            >
                                {{ $catLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WALKTHROUGHS GRID -->
    <section id="insights" class="py-16 sm:py-20 relative bg-obsidian-950">
        <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
            @if($posts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($posts as $post)
                        <article
                            data-post-card
                            data-category="{{ $post->category }}"
                            class="glass-card rounded-3xl overflow-hidden flex flex-col justify-between group border border-emerald-500/25"
                        >
                            <div>
                                <div class="bg-obsidian-900/90 border-b border-emerald-500/20 p-6 flex flex-col justify-between gap-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-mono">
                                        <span class="text-neon-400 font-semibold uppercase">{{ $post->categoryLabel() }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full {{ $post->isClientProduction() ? 'bg-emerald-500/20 text-neon-400 border border-emerald-500/30' : 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30' }}">
                                            {{ $post->workTypeLabel() }}
                                        </span>
                                    </div>
                                    @if(filled($post->hook_text))
                                        <div class="p-3.5 rounded-xl bg-obsidian-950 border border-emerald-500/25 font-mono text-xs text-neon-400 leading-relaxed break-words">
                                            {{ $post->hook_text }}
                                        </div>
                                    @endif
                                    <div class="text-[11px] text-slate-400 font-mono">
                                        {{ $post->reading_time_minutes }} min read
                                    </div>
                                </div>

                                <div class="p-6 sm:p-7">
                                    <h2 class="text-lg sm:text-xl font-bold text-white mb-3 group-hover:text-neon-400 transition-colors leading-snug">
                                        <a href="{{ route('posts.show', $post->slug) }}">
                                            {{ $post->title }}
                                        </a>
                                    </h2>
                                    <p class="text-sm text-slate-300 leading-relaxed">
                                        {{ $post->excerpt }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-6 sm:px-7 pb-6 pt-2">
                                <a href="{{ route('posts.show', $post->slug) }}" class="text-xs font-mono font-bold text-neon-400 hover:text-neon-accent flex items-center gap-1.5">
                                    <span>Read Walkthrough</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="glass-card rounded-2xl p-10 text-center text-sm text-slate-400 font-mono">
                    No published lab notes yet.
                </div>
            @endif
        </div>
    </section>
@endsection
