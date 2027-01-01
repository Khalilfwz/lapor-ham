@extends('layouts.app')

@section('title', __('home.meta.title'))

@section('content')
    @php
        $portfolioLocked = \App\Support\PortfolioLock::isEnabled();
        $demoEnabled = \App\Support\PortfolioLock::isDemoEnabled();
        $demoAuthed = $demoEnabled && \App\Support\DemoSession::isAuthenticated(request());
        $isEn = app()->getLocale() === 'en';
        $langQuery = $isEn ? ['lang' => 'en'] : [];
        $resetHref = $isEn ? route('home', ['lang' => 'en']) : route('home');

        $pillars = [
            [
                'data' => __('home.pillars.items.0'),
                'icon' => 'shield',
                'icon_class' => 'bg-slate-100 border-[#e2e8f0] text-[#131b2e]',
                'top_bar' => 'bg-[#131b2e]',
                'delay' => '100',
            ],
            [
                'data' => __('home.pillars.items.1'),
                'icon' => 'record_voice_over',
                'icon_class' => 'bg-red-50 border-red-200 text-[#bb0112]',
                'top_bar' => 'bg-[#bb0112]',
                'delay' => '200',
            ],
            [
                'data' => __('home.pillars.items.2'),
                'icon' => 'balance',
                'icon_class' => 'bg-blue-50 border-blue-200 text-blue-800',
                'top_bar' => 'bg-blue-700',
                'delay' => '300',
            ],
        ];
    @endphp

    <!-- FULL-BLEED PHOTO HERO SECTION -->
    <section id="beranda" aria-labelledby="hero-heading"
             class="scroll-mt-24 relative w-full bg-[#0B1320] text-white overflow-hidden min-h-[540px] lg:min-h-[590px] flex items-center pt-14 pb-24 sm:pt-16 sm:pb-24 lg:pt-20 lg:pb-28">
        <!-- Local Hero Photo (no inline background-image for strict CSP) -->
        <img
            src="{{ asset('images/hero-senja.webp') }}"
            alt="{{ __('home.hero.image_alt') }}"
            fetchpriority="high"
            decoding="async"
            class="absolute inset-0 h-full w-full object-cover object-[right_70%] lg:object-[70%_75%] brightness-110 contrast-105"
        >

        <!-- Single Fast-Opening Gradient + Subtle Bottom Vignette + Mobile Scrim -->
        <div class="absolute inset-0 bg-linear-to-r from-[#0B1320]/95 via-[#0B1320]/65 via-48% to-[#0B1320]/10 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-linear-to-t from-[#0B1320]/60 via-transparent to-transparent pointer-events-none" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-[#0B1320]/50 md:bg-transparent pointer-events-none" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 w-full">
            <!-- Left Content Column (clean, eyebrow removed for generous headline breathing room) -->
            <div class="w-full max-w-2xl lg:max-w-[58%] flex flex-col items-start gap-6" data-reveal>
                <h1 id="hero-heading" class="font-display font-extrabold text-4xl sm:text-5xl lg:text-[3.25rem] xl:text-[3.65rem] tracking-tight leading-[1.08] text-white">
                    {{ __('home.hero.title_line_1') }}<br class="hidden sm:inline" />
                    <span class="text-[#F87171]">{{ __('home.hero.title_highlight') }}</span><br class="hidden sm:inline" />
                    {{ __('home.hero.title_line_2') }}
                </h1>

                <p class="text-base sm:text-[17px] text-slate-200 max-w-xl leading-relaxed">
                    {{ __('home.hero.subtitle') }}
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-1 w-full sm:w-auto">
                    @if($portfolioLocked)
                        <a href="#alur-pengaduan"
                           class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#DC2626] hover:bg-[#B91C1C] text-white text-sm font-semibold shadow-lg shadow-black/25 active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0B1320]">
                            <span>{{ __('home.hero.cta_workflow') }}</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    @else
                        <a href="{{ route('reports.create') }}"
                           class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#DC2626] hover:bg-[#B91C1C] text-white text-sm font-semibold shadow-lg shadow-black/25 active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0B1320]">
                            <span>{{ __('home.hero.cta_report') }}</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    @endif

                    <a href="#pilar-asta-cipta"
                       class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#0B1320]/45 hover:bg-white/10 text-white border border-white/25 hover:border-white/50 text-sm font-semibold active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0B1320]">
                        <span>{{ __('home.hero.cta_pillars') }}</span>
                    </a>
                </div>

                <!-- Trust Badges (single line on desktop, wraps cleanly on tablet/mobile) -->
                <div class="flex flex-wrap lg:flex-nowrap items-center gap-x-4 xl:gap-x-5 gap-y-2.5 pt-1 text-[11px] xl:text-xs font-medium text-slate-200 w-full">
                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap shrink-0">
                        <span class="material-symbols-outlined text-[15px] text-[#F87171] shrink-0" aria-hidden="true">verified_user</span>
                        <span>{{ __('home.hero.trust_privacy') }}</span>
                    </span>
                    <span class="hidden lg:inline-block text-slate-400 select-none" aria-hidden="true">&bull;</span>
                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap shrink-0">
                        <span class="material-symbols-outlined text-[15px] text-[#F87171] shrink-0" aria-hidden="true">gavel</span>
                        <span>{{ __('home.hero.trust_verification') }}</span>
                    </span>
                    <span class="hidden lg:inline-block text-slate-400 select-none" aria-hidden="true">&bull;</span>
                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap shrink-0">
                        <span class="material-symbols-outlined text-[15px] text-[#F87171] shrink-0" aria-hidden="true">monitoring</span>
                        <span>{{ __('home.hero.trust_tracking') }}</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- OVERLAPPING WHITE HIGHLIGHT STRIP -->
    <section aria-label="{{ __('home.strip.aria_label') }}" class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 -mt-12 w-full">
        <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_12px_40px_-12px_rgba(11,19,32,0.14)] overflow-hidden" data-reveal>
            @if($portfolioLocked)
                <div class="grid grid-cols-2 lg:grid-cols-4 lg:divide-x lg:divide-slate-200/90">
                    <div class="p-5 sm:p-6 lg:px-7 lg:py-6 border-b border-r border-slate-200/90 lg:border-b-0 lg:border-r-0">
                        <div class="font-display font-extrabold text-2xl sm:text-[1.75rem] text-slate-900 tabular-nums leading-tight">{{ __('home.strip.locked.pillars_value') }}</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-900 mt-1">{{ __('home.strip.locked.pillars_label') }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 leading-snug">{{ __('home.strip.locked.pillars_sub') }}</div>
                    </div>

                    <div class="p-5 sm:p-6 lg:px-7 lg:py-6 border-b border-slate-200/90 lg:border-b-0">
                        <div class="font-display font-extrabold text-2xl sm:text-[1.75rem] text-slate-900 tabular-nums leading-tight">{{ __('home.strip.locked.steps_value') }}</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-900 mt-1">{{ __('home.strip.locked.steps_label') }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 leading-snug">{{ __('home.strip.locked.steps_sub') }}</div>
                    </div>

                    <div class="p-5 sm:p-6 lg:px-7 lg:py-6 border-r border-slate-200/90 lg:border-r-0">
                        <div class="font-display font-extrabold text-2xl sm:text-[1.75rem] text-slate-900 leading-tight">{{ __('home.strip.locked.mfa_value') }}</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-900 mt-1">{{ __('home.strip.locked.mfa_label') }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 leading-snug">{{ __('home.strip.locked.mfa_sub') }}</div>
                    </div>

                    <div class="p-5 sm:p-6 lg:px-7 lg:py-6">
                        <div class="font-display font-extrabold text-2xl sm:text-[1.75rem] text-slate-900 leading-tight">{{ __('home.strip.locked.demo_value') }}</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-900 mt-1">{{ __('home.strip.locked.demo_label') }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 leading-snug">{{ __('home.strip.locked.demo_sub') }}</div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-3 divide-y divide-slate-200/90 sm:divide-y-0 sm:divide-x">
                    <div class="p-5 sm:p-6 lg:px-8 lg:py-6">
                        <div class="font-display font-extrabold text-2xl sm:text-[1.75rem] text-slate-900 tabular-nums leading-tight">{{ $stats['total'] ?? 0 }}</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-900 mt-1">{{ __('home.strip.open.total_label') }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 leading-snug">{{ __('home.strip.open.total_sub') }}</div>
                    </div>

                    <div class="p-5 sm:p-6 lg:px-8 lg:py-6">
                        <div class="font-display font-extrabold text-2xl sm:text-[1.75rem] text-slate-900 tabular-nums leading-tight">{{ $stats['diproses'] ?? 0 }}</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-900 mt-1">{{ __('home.strip.open.processing_label') }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 leading-snug">{{ __('home.strip.open.processing_sub') }}</div>
                    </div>

                    <div class="p-5 sm:p-6 lg:px-8 lg:py-6">
                        <div class="font-display font-extrabold text-2xl sm:text-[1.75rem] text-slate-900 tabular-nums leading-tight">{{ $stats['selesai'] ?? 0 }}</div>
                        <div class="text-xs sm:text-sm font-semibold text-slate-900 mt-1">{{ __('home.strip.open.resolved_label') }}</div>
                        <div class="text-xs text-slate-500 mt-0.5 leading-snug">{{ __('home.strip.open.resolved_sub') }}</div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- SPLIT SECTION: GERBANG PELACAKAN TIKET PENGADUAN -->
    <section aria-labelledby="tracking-gateway-heading" class="w-full bg-[#F8FAFC] py-20 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start lg:items-center">
                <!-- Left Column (5 cols): Inline Icon + Heading + Notice / Search Card -->
                <div class="lg:col-span-5 flex flex-col items-start" data-reveal>
                    <div class="flex items-start gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-[#B91C1C] border border-red-100 shrink-0 mt-1" aria-hidden="true">
                            <span class="material-symbols-outlined text-[21px]">travel_explore</span>
                        </span>
                        <h2 id="tracking-gateway-heading" class="font-display font-extrabold text-2xl sm:text-3xl tracking-tight text-[#0F172A] leading-tight">
                            {{ __('home.tracking.heading') }}
                        </h2>
                    </div>

                    <p class="text-sm sm:text-[15px] text-slate-600 mt-3 leading-relaxed max-w-md">
                        {{ __('home.tracking.subtitle') }}
                    </p>

                    @if($portfolioLocked)
                        @if($demoEnabled)
                            <div class="mt-6 w-full p-5 sm:p-6 rounded-2xl bg-white border border-slate-200/90 shadow-sm space-y-4">
                                <div class="flex items-start gap-3">
                                    <span class="material-symbols-outlined text-[19px] text-[#bb0112] shrink-0 mt-0.5" aria-hidden="true">verified_user</span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-[#0F172A]">{{ __('home.tracking.demo_title') }}</p>
                                        <p class="text-xs sm:text-[13px] text-slate-600 mt-1 leading-relaxed">
                                            {{ __('home.tracking.demo_body') }}
                                        </p>
                                    </div>
                                </div>
                                <a href="{{ $demoAuthed ? route('reports.index', $langQuery) : route('login', $langQuery) }}"
                                   class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#bb0112] hover:bg-[#99000e] text-white text-sm font-semibold shadow-xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                                    <span>{{ $demoAuthed ? __('home.tracking.demo_open_reports') : __('home.tracking.demo_cta') }}</span>
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        @else
                            <div class="mt-6 w-full p-4 sm:p-5 rounded-xl bg-amber-50/90 border border-amber-200 shadow-xs text-amber-950 flex items-start gap-3">
                                <span class="material-symbols-outlined text-[18px] text-amber-700 shrink-0 mt-0.5" aria-hidden="true">lock</span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-amber-950">{{ __('home.tracking.locked_title') }}</p>
                                    <p class="text-xs sm:text-[13px] text-amber-900 mt-1 leading-relaxed">
                                        {{ __('home.tracking.locked_body') }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="mt-6 w-full bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm">
                            <form action="{{ route('home') }}" method="GET" id="trackingForm" class="flex flex-col gap-3">
                                @if($isEn)
                                    <input type="hidden" name="lang" value="en">
                                @endif

                                <div class="relative w-full">
                                    <label for="ticket-search-input" class="sr-only">{{ __('home.tracking.search_label') }}</label>
                                    <span class="material-symbols-outlined text-slate-500 text-[20px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                                    <input
                                        id="ticket-search-input"
                                        name="q"
                                        value="{{ $query ?? '' }}"
                                        maxlength="100"
                                        type="text"
                                        placeholder="{{ __('home.tracking.search_placeholder') }}"
                                        class="w-full min-h-[44px] h-11 pl-11 pr-4 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-sm text-[#0F172A] placeholder:text-slate-500 focus:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 focus:border-[#0F172A] transition-all duration-200"
                                    />
                                </div>

                                <div class="relative w-full">
                                    <label for="ticket-category-select" class="sr-only">{{ __('home.tracking.category_label') }}</label>
                                    <select
                                        id="ticket-category-select"
                                        name="category"
                                        class="w-full min-h-[44px] h-11 pl-3.5 pr-9 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl text-sm font-medium text-[#0F172A] appearance-none cursor-pointer focus:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 focus:border-[#0F172A] transition-all duration-200"
                                    >
                                        <option value="all" @selected(($selectedCategory ?? 'all') === 'all')>{{ __('home.tracking.categories.all') }}</option>
                                        <option value="Kebebasan Berpendapat & Berkumpul" @selected(($selectedCategory ?? 'all') === 'Kebebasan Berpendapat & Berkumpul')>{{ __('home.tracking.categories.freedom') }}</option>
                                        <option value="Hak atas Rasa Aman & Tempat Tinggal" @selected(($selectedCategory ?? 'all') === 'Hak atas Rasa Aman & Tempat Tinggal')>{{ __('home.tracking.categories.safety') }}</option>
                                        <option value="Diskriminasi & Intoleransi" @selected(($selectedCategory ?? 'all') === 'Diskriminasi & Intoleransi')>{{ __('home.tracking.categories.discrimination') }}</option>
                                        <option value="Penyalahgunaan Wewenang" @selected(($selectedCategory ?? 'all') === 'Penyalahgunaan Wewenang')>{{ __('home.tracking.categories.abuse') }}</option>
                                        <option value="Hak Sipil & Politik" @selected(($selectedCategory ?? 'all') === 'Hak Sipil & Politik')>{{ __('home.tracking.categories.civil_political') }}</option>
                                    </select>
                                    <span class="material-symbols-outlined text-slate-500 text-[20px] absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">expand_more</span>
                                </div>

                                <button type="submit"
                                        class="w-full min-h-[44px] h-11 px-6 rounded-xl bg-[#DC2626] hover:bg-[#B91C1C] text-white text-sm font-semibold inline-flex items-center justify-center gap-2 shadow-xs active:scale-[0.98] transition-all duration-200 whitespace-nowrap cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                                    <span>{{ __('home.tracking.submit') }}</span>
                                </button>

                                @if(($hasSearch ?? false) || ($searchInvalid ?? false))
                                    <a href="{{ $resetHref }}"
                                       class="w-full min-h-[44px] px-3 inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-[#B91C1C] hover:text-[#991B1B] hover:bg-red-50 rounded-xl transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                                        <span>{{ __('home.tracking.reset') }}</span>
                                    </a>
                                @endif
                            </form>

                            @if($searchInvalid ?? false)
                                <div role="alert" class="mt-3 w-full p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs font-medium text-amber-900 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-amber-700 shrink-0" aria-hidden="true">info</span>
                                    <span>{{ __('home.tracking.invalid_query') }}</span>
                                </div>
                            @endif

                            <p class="mt-4 pt-3.5 border-t border-slate-100 flex items-start gap-1.5 text-xs text-slate-500 leading-relaxed">
                                <span class="material-symbols-outlined text-[15px] text-[#DC2626] shrink-0 mt-0.5" aria-hidden="true">vpn_key</span>
                                <span>{{ __('home.tracking.privacy_note') }}</span>
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Right Column (7 cols): Animated Live Ticket Preview Card (restored from home-lama) -->
                <div class="lg:col-span-7 w-full" data-reveal data-delay="100">
                    <div class="motion-safe:animate-float-slow bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_12px_36px_-14px_rgba(11,19,32,0.14)] overflow-hidden transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-2xl">
                        <div class="px-5 sm:px-6 py-4 bg-slate-50 border-b border-slate-200/80 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-[#131b2e] text-white flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">assignment_turned_in</span>
                                </div>
                                <div class="min-w-0">
                                    <span class="block text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-500">{{ __('home.preview_ticket.label') }}</span>
                                    <span class="font-mono text-sm font-bold text-[#0F172A]">{{ __('home.preview_ticket.code') }}</span>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-800 border border-blue-200 text-xs font-semibold shrink-0">
                                <span class="relative flex h-2 w-2" aria-hidden="true">
                                    <span class="motion-safe:animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600 motion-safe:animate-pulse"></span>
                                </span>
                                <span>{{ __('home.preview_ticket.status') }}</span>
                            </span>
                        </div>

                        <div class="p-5 sm:p-7 flex flex-col gap-5">
                            <div>
                                <h3 class="font-display font-bold text-base sm:text-lg text-[#0F172A] leading-snug">
                                    {{ __('home.preview_ticket.title') }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-2 flex-wrap">
                                    <span>{{ __('home.preview_ticket.category') }}</span>
                                    <span aria-hidden="true">&bull;</span>
                                    <span>{{ __('home.preview_ticket.date') }}</span>
                                </p>
                            </div>

                            <div class="space-y-4 pt-5 border-t border-[#E2E8F0]">
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check</span>
                                    </div>
                                    <div>
                                        <p class="text-xs sm:text-sm font-semibold text-[#0F172A]">{{ __('home.preview_ticket.step_1_title') }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ __('home.preview_ticket.step_1_desc') }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center shrink-0 mt-0.5">
                                        <span class="material-symbols-outlined text-[14px] motion-safe:animate-spin [animation-duration:4s]" aria-hidden="true">sync</span>
                                    </div>
                                    <div>
                                        <p class="text-xs sm:text-sm font-semibold text-[#0F172A]">{{ __('home.preview_ticket.step_2_title') }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ __('home.preview_ticket.step_2_desc') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEARCH RESULTS (Rendered only when unlocked & searching) -->
            @if(! $portfolioLocked && ($hasSearch ?? false))
                <div class="mt-10 bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-sm" data-reveal>
                    <div class="flex items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]">
                        <div>
                            <h3 class="font-display font-bold text-base text-[#0F172A]">{{ __('home.tracking.results_title') }}</h3>
                            <p class="text-xs text-slate-600 mt-0.5">
                                {{ __('home.tracking.results_count', ['count' => $searchResults->count()]) }}
                                @if(filled($query ?? null))
                                    {{ __('home.tracking.results_for') }} &ldquo;<span class="font-semibold text-[#0F172A]">{{ $query }}</span>&rdquo;
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($searchResults->isNotEmpty())
                        <div class="mt-4 flex flex-col gap-3">
                            @foreach($searchResults as $result)
                                @php
                                    $statusMap = [
                                        'pending' => ['label' => __('home.tracking.status.pending'), 'class' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot' => 'bg-amber-500 motion-safe:animate-pulse'],
                                        'diproses' => ['label' => __('home.tracking.status.diproses'), 'class' => 'bg-blue-50 text-blue-700 border-blue-200', 'dot' => 'bg-blue-600 motion-safe:animate-pulse'],
                                        'selesai' => ['label' => __('home.tracking.status.selesai'), 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200', 'dot' => 'bg-emerald-600'],
                                        'ditolak' => ['label' => __('home.tracking.status.ditolak'), 'class' => 'bg-rose-50 text-rose-800 border-rose-200', 'dot' => 'bg-rose-600'],
                                    ];
                                    $badge = $statusMap[$result->status] ?? ['label' => ucfirst($result->status), 'class' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'];
                                @endphp
                                <article class="p-4 sm:p-5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300">
                                    <div class="flex flex-col gap-1.5 min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-mono font-bold text-xs text-[#0F172A] bg-white border border-[#E2E8F0] px-2.5 py-1 rounded-md">
                                                {{ $result->ticket_code }}
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}" aria-hidden="true"></span>
                                                <span>{{ $badge['label'] }}</span>
                                            </span>
                                            <span class="text-xs text-slate-500">
                                                {{ \Illuminate\Support\Carbon::parse($result->created_at)->translatedFormat('d M Y, H:i') }} WIB
                                            </span>
                                        </div>
                                        <h4 class="font-display font-semibold text-sm sm:text-base text-[#0F172A] mt-0.5">
                                            {{ $result->title }}
                                        </h4>
                                        <p class="text-xs text-slate-600">{{ __('home.tracking.category_prefix') }} {{ $result->category }}</p>
                                    </div>

                                    @auth
                                        <a href="{{ route('reports.show', $result->id) }}"
                                           class="shrink-0 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#0F172A] text-white text-xs font-semibold hover:bg-slate-800 transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                                            <span>{{ __('home.tracking.view_detail') }}</span>
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                        </a>
                                    @endauth
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-4 p-6 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-center gap-3.5 text-slate-700">
                            <span class="material-symbols-outlined text-[#DC2626] text-[24px] shrink-0" aria-hidden="true">search_off</span>
                            <div>
                                <p class="text-sm font-semibold text-[#0F172A]">{{ __('home.tracking.not_found_title') }}</p>
                                <p class="text-xs text-slate-600 mt-0.5">{{ __('home.tracking.not_found_body') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- ALUR PENGADUAN 4 TAHAP -->
    <section id="alur-pengaduan" aria-labelledby="alur-heading" class="scroll-mt-24 w-full bg-white py-20 lg:py-24 overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto" data-reveal>
                <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#DC2626]">{{ __('home.workflow.eyebrow') }}</span>
                <h2 id="alur-heading" class="font-display font-extrabold text-3xl sm:text-[2.25rem] tracking-tight text-[#0F172A] mt-2">
                    {{ __('home.workflow.heading') }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5 leading-relaxed">
                    {{ __('home.workflow.subtitle') }}
                </p>
            </div>

            <div class="relative mt-14">

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach([
                        ['num' => '01', 'icon' => 'edit_document', 'delay' => '100'],
                        ['num' => '02', 'icon' => 'policy', 'delay' => '200'],
                        ['num' => '03', 'icon' => 'gavel', 'delay' => '300'],
                        ['num' => '04', 'icon' => 'monitoring', 'delay' => '400'],
                    ] as $step)
                        <article tabindex="0" data-reveal data-delay="{{ $step['delay'] }}"
                                 class="group h-full flex flex-col p-6 sm:p-7 rounded-2xl bg-white border border-slate-200/90 shadow-sm transition-all duration-200 ease-out hover:-translate-y-1 hover:border-red-200 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                            <div class="flex items-center justify-between mb-5">
                                <span class="font-display font-extrabold text-2xl sm:text-[1.75rem] text-slate-500 tabular-nums leading-none">{{ $step['num'] }}</span>
                                <span class="w-10 h-10 rounded-xl bg-red-50 text-[#B91C1C] border border-red-100 flex items-center justify-center shrink-0 transition-colors duration-200 group-hover:bg-[#DC2626] group-hover:text-white group-hover:border-[#DC2626]">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $step['icon'] }}</span>
                                </span>
                            </div>
                            <h3 class="font-display font-bold text-base text-[#0F172A] mb-2">{{ __('home.workflow.steps.' . $step['num'] . '.title') }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                {{ __('home.workflow.steps.' . $step['num'] . '.desc') }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- EDITORIAL DARK SECTION: TIGA PILAR ASTA CIPTA -->
    <section id="pilar-asta-cipta" aria-labelledby="pilar-heading" class="scroll-mt-24 w-full bg-[#0B1320] py-20 lg:pt-24 lg:pb-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="max-w-2xl mb-12" data-reveal>
                <span class="inline-block text-xs font-semibold uppercase tracking-[0.12em] text-red-400 mb-3">{{ __('home.pillars.eyebrow') }}</span>
                <h2 id="pilar-heading" class="font-display font-extrabold text-3xl sm:text-[2.25rem] tracking-tight text-white">
                    {{ __('home.pillars.heading') }}
                </h2>
                <p class="text-sm sm:text-base text-slate-300 mt-3 leading-relaxed">
                    {{ __('home.pillars.subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-7">
                @foreach($pillars as $pillar)
                    <article tabindex="0" data-reveal data-delay="{{ $pillar['delay'] }}"
                             class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden flex flex-col h-full shadow-sm transition-all duration-200 ease-out hover:-translate-y-1 hover:border-red-200 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0B1320]">
                        <!-- Flat horizontal top accent bar (avoids curved bottom border-radius distortion) -->
                        <span class="block h-1 w-full {{ $pillar['top_bar'] }}" aria-hidden="true"></span>

                        <div class="p-7 sm:p-8 flex flex-col justify-between flex-1">
                            <div>
                                <div class="w-12 h-12 rounded-xl border flex items-center justify-center mb-5 shadow-xs {{ $pillar['icon_class'] }}">
                                    <span class="material-symbols-outlined text-[26px]" aria-hidden="true">{{ $pillar['icon'] }}</span>
                                </div>
                                <span class="text-xs font-semibold uppercase tracking-wider text-[#bb0112]">{{ $pillar['data']['label'] }}</span>
                                <h3 class="font-display font-bold text-lg text-[#0F172A] mt-1 mb-2.5">{{ $pillar['data']['title'] }}</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">
                                    {{ $pillar['data']['desc'] }}
                                </p>
                            </div>

                            <div class="pt-5 mt-6 border-t border-[#E2E8F0] flex flex-wrap gap-2">
                                @foreach($pillar['data']['tags'] as $tag)
                                    <span class="px-2.5 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-medium text-[#131b2e]">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection