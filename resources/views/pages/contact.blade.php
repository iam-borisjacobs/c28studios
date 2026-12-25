@extends('layouts.app')

@php
    $brandName = $settings['brand.name'] ?? 'C28 — Software & Cloud Engineering';
    $contactEmail = $settings['contact.email'] ?? 'contact@c28studios.dev';
    $contactPhone = $settings['contact.phone'] ?? '803 3880 229';
    $contactWebsite = $settings['contact.website'] ?? 'www.c28studios.dev';
    $socialLinks = \App\Http\Controllers\Public\HomeController::resolveSocialLinks($settings);
    $pageUrl = route('contact');
    $pageTitle = 'Scope Your Project & Consultation Intake | ' . $brandName;
    $pageDescription = 'Book a technical consultation or scope your DevOps pipeline, DevSecOps security gate, SaaS platform, or website project directly with C28 Studios.';

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact & Scope', 'item' => $pageUrl],
        ],
    ];

    $contactSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ContactPage',
        'name' => $pageTitle,
        'description' => $pageDescription,
        'url' => $pageUrl,
    ];
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical_url', $pageUrl)

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <script type="application/ld+json">{!! json_encode($contactSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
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
                    <span class="text-neon-400">Contact &amp; Scope</span>
                </nav>

                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 border border-white/20 bg-[#181818]/90 text-[11px] font-mono text-slate-300 tracking-wide w-fit mb-5">
                        <span>ARCHITECTURE SCOPING &amp; INTAKE</span>
                        <span class="inline-block w-1.5 h-3 bg-neon-accent/90" aria-hidden="true"></span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-[-0.028em] leading-[1.1] mb-4">
                        Scope Your Engineering Sprint Or Cloud Pipeline
                    </h1>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        Tell us about your repository, server environment, or product roadmap. Every inquiry goes directly to our engineering studio — no sales intermediaries.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONSULTATION INTAKE SECTION -->
    <section id="consultation" class="py-16 sm:py-20 relative bg-obsidian-950/85">
        <div class="w-full px-4 sm:px-8 lg:px-12 xl:px-16 2xl:px-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-5">
                    <div class="space-y-4 mb-8">
                        <div class="glass-card rounded-2xl p-4 border border-emerald-500/20 flex items-start gap-3.5">
                            <span class="w-7 h-7 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-neon-400 font-mono text-xs font-bold flex items-center justify-center shrink-0">01</span>
                            <div>
                                <div class="text-xs font-bold text-white">Repository &amp; Infrastructure Review</div>
                                <div class="text-xs text-slate-400">We inspect your current deployment workflow, container setup, or application requirements.</div>
                            </div>
                        </div>
                        <div class="glass-card rounded-2xl p-4 border border-emerald-500/20 flex items-start gap-3.5">
                            <span class="w-7 h-7 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-neon-400 font-mono text-xs font-bold flex items-center justify-center shrink-0">02</span>
                            <div>
                                <div class="text-xs font-bold text-white">Fixed-Scope Sprint Proposal</div>
                                <div class="text-xs text-slate-400">Clear deliverables, timeline, and architecture milestones within 1 business day.</div>
                            </div>
                        </div>
                        <div class="glass-card rounded-2xl p-4 border border-emerald-500/20 flex items-start gap-3.5">
                            <span class="w-7 h-7 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-neon-400 font-mono text-xs font-bold flex items-center justify-center shrink-0">03</span>
                            <div>
                                <div class="text-xs font-bold text-white">100% Code &amp; Cloud Ownership</div>
                                <div class="text-xs text-slate-400">All Dockerfiles, CI/CD pipelines, Nginx configs, and source code remain in your accounts.</div>
                            </div>
                        </div>
                    </div>

                    <div class="glass-card rounded-2xl p-6 border border-emerald-500/20 space-y-2 font-mono text-xs text-slate-400">
                        <div class="text-white font-bold uppercase tracking-wider mb-2">Direct Studio Channels</div>
                        <div>Email: <a href="mailto:{{ $contactEmail }}" class="text-neon-400 hover:underline">{{ $contactEmail }}</a></div>
                        <div>Phone: <a href="tel:{{ preg_replace('/\s+/', '', $contactPhone) }}" class="text-neon-400 hover:underline">{{ $contactPhone }}</a></div>
                        <div>Website: <a href="https://{{ ltrim($contactWebsite, 'https://') }}" target="_blank" rel="noopener" class="text-neon-400 hover:underline">{{ $contactWebsite }}</a></div>

                        @if(count($socialLinks) > 0)
                            <div class="pt-4 mt-4 border-t border-emerald-500/15">
                                <div class="text-[10px] uppercase tracking-widest text-slate-400 mb-2.5">Social &amp; Engineering Channels</div>
                                <div class="flex flex-wrap items-center gap-2">
                                    @foreach($socialLinks as $link)
                                        @php
                                            $isExternal = str_starts_with(strtolower($link['url']), 'http://') || str_starts_with(strtolower($link['url']), 'https://');
                                        @endphp
                                        <a
                                            href="{{ $link['url'] }}"
                                            @if($isExternal) target="_blank" rel="noopener noreferrer" @endif
                                            aria-label="{{ $link['label'] }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-obsidian-950 border border-white/15 hover:border-neon-400 text-slate-200 hover:text-neon-400 transition"
                                        >
                                            <x-social-icon :name="$link['icon']" class="w-3.5 h-3.5 shrink-0 text-neon-400" />
                                            <span>{{ $link['label'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="glass-card rounded-3xl p-6 sm:p-10 border border-neon-400/35 shadow-2xl">
                        @if(session('inquiry_submitted'))
                            <div class="mb-6 p-5 rounded-2xl bg-emerald-500/15 border border-neon-400 text-slate-100" role="status">
                                <div class="flex items-center gap-2.5 text-neon-400 font-mono text-xs uppercase font-bold mb-1">
                                    <span>&#10003;</span>
                                    <span>INQUIRY LOGGED IN C28 PIPELINE</span>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-200">{{ session('inquiry_submitted') }}</p>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="mb-6 p-4 rounded-2xl bg-rose-500/15 border border-rose-500/40 text-xs text-rose-200 space-y-1" role="alert">
                                <div class="font-mono uppercase font-bold text-rose-400 mb-1">Please check your submission:</div>
                                @foreach($errors->all() as $error)
                                    <div>&bull; {{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('inquiries.store', [], false) }}" class="space-y-4">
                            @csrf

                            <!-- Honeypot anti-spam trap -->
                            <div class="hidden" aria-hidden="true">
                                <label for="consultation_website_url">Website URL</label>
                                <input type="text" id="consultation_website_url" name="website_url" tabindex="-1" autocomplete="off" value="">
                            </div>

                            <!-- Step 1: Simple Core Inquiry Fields -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="inquiry_name" class="block text-xs font-mono uppercase text-slate-300 mb-1.5">Your Name *</label>
                                    <input id="inquiry_name" name="name" type="text" required value="{{ old('name') }}" placeholder="e.g. Alex Rivera" class="w-full px-4 py-2.5 rounded-xl bg-obsidian-950 border border-emerald-500/25 text-sm text-white focus:outline-none focus:border-neon-400">
                                </div>
                                <div>
                                    <label for="inquiry_email" class="block text-xs font-mono uppercase text-slate-300 mb-1.5">Email *</label>
                                    <input id="inquiry_email" name="email" type="email" required value="{{ old('email') }}" placeholder="you@company.com" class="w-full px-4 py-2.5 rounded-xl bg-obsidian-950 border border-emerald-500/25 text-sm text-white focus:outline-none focus:border-neon-400">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="inquiry_company" class="block text-xs font-mono uppercase text-slate-300 mb-1.5">Company / Project</label>
                                    <input id="inquiry_company" name="company" type="text" value="{{ old('company') }}" placeholder="Optional" class="w-full px-4 py-2.5 rounded-xl bg-obsidian-950 border border-emerald-500/25 text-sm text-white focus:outline-none focus:border-neon-400">
                                </div>
                                <div>
                                    <label for="inquiry_service_interest" class="block text-xs font-mono uppercase text-slate-300 mb-1.5">What do you need help with? *</label>
                                    <select id="inquiry_service_interest" name="service_interest" required class="c28-select w-full px-4 py-2.5 rounded-xl bg-obsidian-950 border border-emerald-500/25 text-sm text-white focus:outline-none focus:border-neon-400">
                                        <option value="DevOps & Cloud Engineering" data-subtitle="CI/CD, Docker, Linux &amp; Cloud Setup" @selected(old('service_interest') === 'DevOps & Cloud Engineering')>DevOps &amp; Cloud Engineering</option>
                                        <option value="DevSecOps Integration" data-subtitle="Pipeline Security, Secrets &amp; Image Scanning" @selected(old('service_interest') === 'DevSecOps Integration')>DevSecOps &amp; Deployment Security</option>
                                        <option value="Software Development" data-subtitle="SaaS, Web Apps, APIs &amp; Dashboards" @selected(old('service_interest') === 'Software Development')>Software / SaaS Development</option>
                                        <option value="Website Development" data-subtitle="Business Websites, Redesigns &amp; Technical SEO" @selected(old('service_interest') === 'Website Development')>Website Development</option>
                                        <option value="General Scoping Consultation" data-subtitle="Not sure yet — help me figure out the right setup" @selected(old('service_interest') === 'General Scoping Consultation')>Not sure yet — help me scope</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="inquiry_message" class="block text-xs font-mono uppercase text-slate-300 mb-1.5">Brief Description of the Problem *</label>
                                <textarea id="inquiry_message" name="message" rows="4" required placeholder="e.g. Our app works locally and we need help deploying it reliably with HTTPS and automated updates..." class="w-full px-4 py-2.5 rounded-xl bg-obsidian-950 border border-emerald-500/25 text-sm text-white focus:outline-none focus:border-neon-400">{{ old('message') }}</textarea>
                            </div>

                            <!-- Step 2: Optional Technical Details -->
                            <div class="pt-1">
                                <button
                                    type="button"
                                    onclick="window.c28ToggleOptionalFields && window.c28ToggleOptionalFields('contactOptionalFields', this)"
                                    aria-expanded="false"
                                    aria-controls="contactOptionalFields"
                                    class="text-xs font-mono text-neon-400 hover:text-neon-accent transition inline-flex items-center gap-1.5"
                                >
                                    <span>+ Add technical details (optional — repository, infrastructure, timeline)</span>
                                </button>

                                <div id="contactOptionalFields" class="hidden mt-4 p-4 sm:p-5 rounded-2xl bg-obsidian-950/70 border border-emerald-500/20 space-y-4">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label for="inquiry_repo_url" class="block text-[11px] font-mono uppercase text-slate-400 mb-1.5">Repository URL</label>
                                            <input id="inquiry_repo_url" name="repo_url" type="text" value="{{ old('repo_url') }}" placeholder="Optional (GitHub / GitLab)" class="w-full px-3.5 py-2 rounded-xl bg-obsidian-950 border border-emerald-500/20 text-xs sm:text-sm text-white focus:outline-none focus:border-neon-400">
                                        </div>
                                        <div>
                                            <label for="inquiry_current_infrastructure" class="block text-[11px] font-mono uppercase text-slate-400 mb-1.5">Current Infrastructure</label>
                                            <input id="inquiry_current_infrastructure" name="current_infrastructure" type="text" value="{{ old('current_infrastructure') }}" placeholder="e.g. cPanel, AWS EC2, DigitalOcean, or none yet" class="w-full px-3.5 py-2 rounded-xl bg-obsidian-950 border border-emerald-500/20 text-xs sm:text-sm text-white focus:outline-none focus:border-neon-400">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                        <div>
                                            <label for="inquiry_engagement_mode" class="block text-[11px] font-mono uppercase text-slate-400 mb-1.5">Engagement Model</label>
                                            <select id="inquiry_engagement_mode" name="engagement_mode" class="c28-select w-full px-3.5 py-2 rounded-xl bg-obsidian-950 border border-emerald-500/20 text-xs text-white focus:outline-none focus:border-neon-400">
                                                <option value="architecture_review" data-subtitle="Start with a discovery conversation" @selected(old('engagement_mode', 'architecture_review') === 'architecture_review')>Discovery Review</option>
                                                <option value="sprint_fixed" data-subtitle="Defined deliverables &amp; milestone timeline" @selected(old('engagement_mode') === 'sprint_fixed')>Fixed-Scope Sprint</option>
                                                <option value="monthly_retainer" data-subtitle="Ongoing DevOps, security &amp; feature velocity" @selected(old('engagement_mode') === 'monthly_retainer')>Monthly Retainer</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="inquiry_budget_range" class="block text-[11px] font-mono uppercase text-slate-400 mb-1.5">Budget Range</label>
                                            <select id="inquiry_budget_range" name="budget_range" class="c28-select w-full px-3.5 py-2 rounded-xl bg-obsidian-950 border border-emerald-500/20 text-xs text-white focus:outline-none focus:border-neon-400">
                                                <option value="" data-subtitle="We can scope pricing together">Not decided yet</option>
                                                <option value="$1,200 – $2,500" data-subtitle="Launch / Pipeline Sprint">$1,200 – $2,500</option>
                                                <option value="$2,500 – $5,000" data-subtitle="Full Stack / Cloud Overhaul">$2,500 – $5,000</option>
                                                <option value="Monthly Retainer ($750 – $3,200/mo)" data-subtitle="Dedicated Monthly Retainer">$750 – $3,200 / mo</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="inquiry_timeline" class="block text-[11px] font-mono uppercase text-slate-400 mb-1.5">Target Timeline</label>
                                            <select id="inquiry_timeline" name="timeline" class="c28-select w-full px-3.5 py-2 rounded-xl bg-obsidian-950 border border-emerald-500/20 text-xs text-white focus:outline-none focus:border-neon-400">
                                                <option value="Immediate (Within 1–2 Weeks)" data-subtitle="Ready to kick off right away">Immediate (1–2 Weeks)</option>
                                                <option value="This Month" data-subtitle="Starting within 2–4 weeks">This Month</option>
                                                <option value="Planning / Next Quarter" data-subtitle="Scoping ahead for upcoming roadmap">Planning / Next Quarter</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-emerald w-full py-3.5 rounded-full text-obsidian-950 font-bold text-sm">
                                Send Inquiry &rarr;
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
