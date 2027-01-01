@php
    $portfolioLocked = \App\Support\PortfolioLock::isEnabled();
    $demoEnabled = \App\Support\PortfolioLock::isDemoEnabled();
    $demoAuthed = $demoEnabled && \App\Support\DemoSession::isAuthenticated(request());
    $currentLocale = app()->getLocale() === 'en' ? 'en' : 'id';
    $isEn = $currentLocale === 'en';
    $langQuery = $isEn ? ['lang' => 'en'] : [];
    $langQueryBase = ($portfolioLocked && ! $demoEnabled)
        ? []
        : \Illuminate\Support\Arr::except(request()->query(), ['lang']);
    $currentBaseUrl = request()->url();
    $idUrl = $currentBaseUrl . ($langQueryBase !== [] ? '?' . http_build_query($langQueryBase) : '');
    $enUrl = $currentBaseUrl . '?' . http_build_query(array_merge($langQueryBase, ['lang' => 'en']));
    $homeHref = route('home', $langQuery);

    $isHome = request()->routeIs('home');
    $isReportsList = (! $portfolioLocked || $demoAuthed) && request()->routeIs('reports.index', 'reports.show');
    $isReportsCreate = (! $portfolioLocked || $demoAuthed) && request()->routeIs('reports.create');
    $isProfileArea = ! $portfolioLocked && request()->routeIs('profile.*');
    $isAdminArea = ! $portfolioLocked && request()->routeIs('admin.*');
    $isAdmin = ! $portfolioLocked && auth()->check() && auth()->user()->role === 'admin';
    $isCitizen = ! $portfolioLocked && auth()->check() && in_array(auth()->user()->role, ['user', 'warga'], true);
    $isAuthNav = (! $portfolioLocked && auth()->check()) || $demoAuthed;
@endphp
<!DOCTYPE html>
<html lang="{{ $currentLocale }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if(! $portfolioLocked || $demoEnabled)
        <meta name="csrf-token" content="{{ csrf_token() }}">
    @endif
    @if($portfolioLocked)
        <meta name="robots" content="noindex, nofollow">
    @endif
    <title>@yield('title', __('home.meta.title'))</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-laporham.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body data-home-route="{{ $isHome ? '1' : '0' }}" class="min-h-screen flex flex-col bg-[#F8FAFC] text-[#0F172A] antialiased selection:bg-[#DC2626]/15 selection:text-[#DC2626]">

    <!-- Sticky Clean White Navigation Bar -->
    <header id="main-navbar" class="sticky top-0 z-50 h-[72px] bg-white/95 backdrop-blur-md border-b border-[#E2E8F0] transition-all duration-300">
        <div class="max-w-7xl mx-auto h-full px-4 sm:px-6 flex items-center justify-between gap-4 lg:gap-6">

            <a href="{{ $homeHref }}"
               class="flex items-center gap-2.5 group shrink-0 rounded-xl py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                <img src="{{ asset('images/logo-laporham.svg') }}" alt="{{ __('home.nav.logo_alt') }}" class="h-8 w-8 object-contain transition-transform duration-200 group-hover:scale-105">
                <span class="font-display font-extrabold text-[17px] tracking-tight text-[#0F172A]">
                    LAPORHAM<span class="text-[#DC2626]">.</span>
                </span>
            </a>

            <div class="{{ $isAuthNav ? 'hidden lg:flex' : 'hidden md:flex' }} items-center gap-5 lg:gap-7">
                <nav class="flex items-center gap-5 lg:gap-7" aria-label="{{ __('home.nav.aria_main') }}">
                    <a href="{{ $isHome ? '#beranda' : $homeHref }}"
                       data-nav-target="beranda"
                       class="nav-link whitespace-nowrap shrink-0 relative inline-flex items-center py-2 px-1 rounded-md text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 {{ $isHome ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600 hover:text-[#131b2e]' }}">
                        <span>{{ __('home.nav.home') }}</span>
                        <span class="nav-indicator absolute -bottom-0.5 left-1/2 -translate-x-1/2 h-[2px] rounded-full bg-[#DC2626] transition-all duration-300 {{ $isHome ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                    </a>

                    <a href="{{ $isHome ? '#alur-pengaduan' : $homeHref . '#alur-pengaduan' }}"
                       data-nav-target="alur-pengaduan"
                       class="nav-link whitespace-nowrap shrink-0 relative inline-flex items-center py-2 px-1 rounded-md text-sm font-medium text-slate-600 hover:text-[#131b2e] transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                        <span>{{ __('home.nav.workflow') }}</span>
                        <span class="nav-indicator absolute -bottom-0.5 left-1/2 -translate-x-1/2 h-[2px] w-0 opacity-0 rounded-full bg-[#DC2626] transition-all duration-300"></span>
                    </a>

                    <a href="{{ $isHome ? '#pilar-asta-cipta' : $homeHref . '#pilar-asta-cipta' }}"
                       data-nav-target="pilar-asta-cipta"
                       class="nav-link whitespace-nowrap shrink-0 relative inline-flex items-center py-2 px-1 rounded-md text-sm font-medium text-slate-600 hover:text-[#131b2e] transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                        <span>{{ __('home.nav.pillars') }}</span>
                        <span class="nav-indicator absolute -bottom-0.5 left-1/2 -translate-x-1/2 h-[2px] w-0 opacity-0 rounded-full bg-[#DC2626] transition-all duration-300"></span>
                    </a>

                    @if($demoAuthed)
                        <a href="{{ route('reports.index', $langQuery) }}"
                           class="nav-link whitespace-nowrap shrink-0 relative inline-flex items-center py-2 px-1 rounded-md text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 {{ $isReportsList ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600 hover:text-[#131b2e]' }}">
                            <span>{{ __('home.nav.my_reports') }}</span>
                            <span class="nav-indicator absolute -bottom-0.5 left-1/2 -translate-x-1/2 h-[2px] rounded-full bg-[#DC2626] transition-all duration-300 {{ $isReportsList ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                        </a>
                        <a href="{{ route('reports.create', $langQuery) }}"
                           class="nav-link whitespace-nowrap shrink-0 relative inline-flex items-center py-2 px-1 rounded-md text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 {{ $isReportsCreate ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600 hover:text-[#131b2e]' }}">
                            <span>{{ __('home.nav.create_report') }}</span>
                            <span class="nav-indicator absolute -bottom-0.5 left-1/2 -translate-x-1/2 h-[2px] rounded-full bg-[#DC2626] transition-all duration-300 {{ $isReportsCreate ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                        </a>
                    @elseif(! $portfolioLocked)
                        @auth
                            @if($isCitizen)
                                <a href="{{ route('reports.index', $langQuery) }}"
                                   class="nav-link whitespace-nowrap shrink-0 relative inline-flex items-center py-2 px-1 rounded-md text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 {{ $isReportsList ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600 hover:text-[#131b2e]' }}">
                                    <span>{{ __('home.nav.my_reports') }}</span>
                                    <span class="nav-indicator absolute -bottom-0.5 left-1/2 -translate-x-1/2 h-[2px] rounded-full bg-[#DC2626] transition-all duration-300 {{ $isReportsList ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                                </a>
                                <a href="{{ route('reports.create', $langQuery) }}"
                                   class="nav-link whitespace-nowrap shrink-0 relative inline-flex items-center py-2 px-1 rounded-md text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 {{ $isReportsCreate ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600 hover:text-[#131b2e]' }}">
                                    <span>{{ __('home.nav.create_report') }}</span>
                                    <span class="nav-indicator absolute -bottom-0.5 left-1/2 -translate-x-1/2 h-[2px] rounded-full bg-[#DC2626] transition-all duration-300 {{ $isReportsCreate ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                                </a>
                            @elseif($isAdmin)
                                <a href="{{ route('admin.dashboard', $langQuery) }}"
                                   class="nav-link whitespace-nowrap shrink-0 relative inline-flex items-center py-2 px-1 rounded-md text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 {{ $isAdminArea ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600 hover:text-[#131b2e]' }}">
                                    <span>{{ __('home.nav.admin_dashboard') }}</span>
                                    <span class="nav-indicator absolute -bottom-0.5 left-1/2 -translate-x-1/2 h-[2px] rounded-full bg-[#DC2626] transition-all duration-300 {{ $isAdminArea ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                                </a>
                            @endif
                        @endauth
                    @endif
                </nav>

                <!-- Stateless ID | EN Switcher -->
                <div role="group" aria-label="{{ __('home.nav.lang_switch_label') }}"
                     class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200 shrink-0">
                    <a href="{{ $idUrl }}"
                       hreflang="id"
                       @if(! $isEn) aria-current="true" @endif
                       class="min-h-[34px] min-w-[34px] inline-flex items-center justify-center px-2.5 rounded-md text-xs font-bold tracking-wide transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] {{ ! $isEn ? 'bg-white text-[#0F172A] shadow-xs ring-1 ring-slate-200/80' : 'text-slate-500 hover:text-[#0F172A]' }}">
                        ID
                    </a>
                    <a href="{{ $enUrl }}"
                       hreflang="en"
                       @if($isEn) aria-current="true" @endif
                       class="min-h-[34px] min-w-[34px] inline-flex items-center justify-center px-2.5 rounded-md text-xs font-bold tracking-wide transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] {{ $isEn ? 'bg-white text-[#0F172A] shadow-xs ring-1 ring-slate-200/80' : 'text-slate-500 hover:text-[#0F172A]' }}">
                        EN
                    </a>
                </div>

                @if($demoEnabled)
                    <div class="flex items-center gap-3 shrink-0 pl-4 border-l border-[#E2E8F0]">
                        @if($demoAuthed)
                            <form action="{{ route('logout', $langQuery) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                        class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 text-xs sm:text-sm font-semibold text-[#0F172A] bg-white hover:bg-red-50 hover:text-[#B91C1C] border border-slate-300 hover:border-red-300 rounded-xl shadow-xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                                    {{ __('home.nav.logout') }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login', $langQuery) }}"
                               class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#DC2626] border border-[#B91C1C] hover:bg-[#B91C1C] shadow-xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 {{ request()->routeIs('login') ? 'ring-2 ring-[#DC2626]/30 ring-offset-1' : '' }}">
                                {{ __('home.nav.login') }}
                            </a>
                        @endif
                    </div>
                @elseif(! $portfolioLocked)
                    <div class="flex items-center gap-3 shrink-0 pl-4 border-l border-[#E2E8F0]">
                        @guest
                            <a href="{{ route('login', $langQuery) }}"
                               class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-[#0F172A] bg-white border border-slate-300 hover:border-[#0F172A] hover:bg-slate-50 shadow-xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 {{ request()->routeIs('login') ? 'ring-2 ring-[#0F172A]/20 bg-slate-100 border-[#0F172A]' : '' }}">
                                {{ __('home.nav.login') }}
                            </a>
                            <a href="{{ route('register', $langQuery) }}"
                               class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#DC2626] border border-[#B91C1C] hover:bg-[#B91C1C] shadow-xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 {{ request()->routeIs('register') ? 'ring-2 ring-[#DC2626]/30 ring-offset-1' : '' }}">
                                {{ __('home.nav.register') }}
                            </a>
                        @endguest

                        @auth
                            <div class="flex items-center gap-2.5">
                                <a href="{{ route('profile.edit', $langQuery) }}"
                                   title="{{ __('home.nav.profile_settings') }}"
                                   class="group min-h-[44px] inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-xl border {{ $isProfileArea ? 'border-[#DC2626]/50 bg-red-50/60' : 'border-slate-300 bg-white' }} hover:border-[#0F172A] hover:bg-slate-50 shadow-xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                                    <span class="w-7 h-7 rounded-lg bg-[#0F172A] text-white flex items-center justify-center text-xs font-bold shrink-0">
                                        {{ strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                    </span>
                                    <span class="text-xs leading-tight hidden lg:block pr-0.5 text-left">
                                        <span class="block font-semibold text-[#0F172A] truncate max-w-[135px]">{{ auth()->user()->name }}</span>
                                        <span class="block text-[10px] uppercase tracking-wider text-slate-600">
                                            {{ $isAdmin ? __('home.nav.role_admin') : __('home.nav.role_citizen') }}
                                        </span>
                                    </span>
                                </a>

                                <form action="{{ route('logout', $langQuery) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 text-xs sm:text-sm font-semibold text-[#0F172A] bg-white hover:bg-red-50 hover:text-[#B91C1C] border border-slate-300 hover:border-red-300 rounded-xl shadow-xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                                        {{ __('home.nav.logout') }}
                                    </button>
                                </form>
                            </div>
                        @endauth
                    </div>
                @endif
            </div>

            <!-- Mobile / Tablet Right Controls -->
            <div class="flex {{ $isAuthNav ? 'lg:hidden' : 'md:hidden' }} items-center gap-2 shrink-0">
                <div role="group" aria-label="{{ __('home.nav.lang_switch_label') }}"
                     class="inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200">
                    <a href="{{ $idUrl }}"
                       hreflang="id"
                       @if(! $isEn) aria-current="true" @endif
                       class="min-h-[36px] min-w-[34px] inline-flex items-center justify-center px-2 rounded-md text-xs font-bold transition-colors {{ ! $isEn ? 'bg-white text-[#0F172A] shadow-xs ring-1 ring-slate-200/80' : 'text-slate-500' }}">
                        ID
                    </a>
                    <a href="{{ $enUrl }}"
                       hreflang="en"
                       @if($isEn) aria-current="true" @endif
                       class="min-h-[36px] min-w-[34px] inline-flex items-center justify-center px-2 rounded-md text-xs font-bold transition-colors {{ $isEn ? 'bg-white text-[#0F172A] shadow-xs ring-1 ring-slate-200/80' : 'text-slate-500' }}">
                        EN
                    </a>
                </div>

                <button type="button" id="mobile-menu-toggle"
                        aria-controls="mobile-nav-drawer"
                        aria-expanded="false"
                        class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] w-11 h-11 rounded-xl border border-slate-300 bg-white text-[#0F172A] hover:border-[#0F172A] hover:bg-slate-50 shadow-xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2"
                        aria-label="{{ __('home.nav.open_menu') }}">
                    <span class="flex flex-col items-center justify-center gap-1.5 w-5" aria-hidden="true">
                        <span id="ham-bar-1" class="block w-5 h-0.5 bg-[#0F172A] rounded-full transition-all duration-300"></span>
                        <span id="ham-bar-2" class="block w-5 h-0.5 bg-[#0F172A] rounded-full transition-all duration-300"></span>
                        <span id="ham-bar-3" class="block w-5 h-0.5 bg-[#0F172A] rounded-full transition-all duration-300"></span>
                    </span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Backdrop & Right Slide-Over Drawer -->
    <div id="mobile-nav-backdrop" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs opacity-0 transition-opacity duration-300 {{ $isAuthNav ? 'lg:hidden' : 'md:hidden' }}"></div>

    <aside id="mobile-nav-drawer"
           aria-label="{{ __('home.nav.aria_mobile') }}"
           class="fixed inset-y-0 right-0 z-50 w-[82%] max-w-xs bg-white text-[#0F172A] shadow-2xl border-l border-[#E2E8F0] flex flex-col transform translate-x-full transition-transform duration-300 ease-out {{ $isAuthNav ? 'lg:hidden' : 'md:hidden' }}">
        <div class="h-[72px] px-5 flex items-center justify-between border-b border-[#E2E8F0] shrink-0">
            <a href="{{ $homeHref }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-laporham.svg') }}" alt="{{ __('home.nav.logo_alt') }}" class="h-8 w-8 object-contain">
                <span class="font-display font-extrabold text-base tracking-tight text-[#0F172A]">
                    LAPORHAM<span class="text-[#DC2626]">.</span>
                </span>
            </a>
            <button type="button" id="mobile-drawer-close" aria-label="{{ __('home.nav.close_menu') }}"
                    class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl border border-[#E2E8F0] text-slate-600 hover:text-[#0F172A] hover:bg-slate-100 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626]">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
            </button>
        </div>

        @if($demoAuthed)
            <div class="px-5 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0]">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-[#0F172A] text-white flex items-center justify-center text-sm font-bold shrink-0">
                        D
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-[#0F172A] truncate">{{ __('demo.common.reporter_name') }}</p>
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-[#B91C1C]">
                            {{ __('demo.common.nav_role') }}
                        </span>
                    </div>
                </div>
            </div>
        @elseif(! $portfolioLocked)
            @auth
                <div class="px-5 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0]">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-[#0F172A] text-white flex items-center justify-center text-sm font-bold shrink-0">
                            {{ strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-[#0F172A] truncate">{{ auth()->user()->name }}</p>
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider {{ $isAdmin ? 'text-[#B91C1C]' : 'text-emerald-700' }}">
                                {{ $isAdmin ? __('home.nav.role_admin') : __('home.nav.role_citizen_full') }}
                            </span>
                        </div>
                    </div>
                </div>
            @endauth
        @endif

        <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto">
            <p class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-widest text-slate-400">{{ __('home.nav.main_section') }}</p>
            <a href="{{ $isHome ? '#beranda' : $homeHref }}" data-mobile-nav-target="beranda"
               class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isHome ? 'bg-red-50 text-[#bb0112] font-semibold border border-red-100' : 'font-medium text-slate-700 hover:bg-slate-100' }}">
                <span class="material-symbols-outlined text-[19px]" aria-hidden="true">home</span>
                <span>{{ __('home.nav.home') }}</span>
            </a>
            <a href="{{ $isHome ? '#alur-pengaduan' : $homeHref . '#alur-pengaduan' }}" data-mobile-nav-target="alur-pengaduan"
               class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100 transition-all">
                <span class="material-symbols-outlined text-[19px]" aria-hidden="true">route</span>
                <span>{{ __('home.nav.workflow') }}</span>
            </a>
            <a href="{{ $isHome ? '#pilar-asta-cipta' : $homeHref . '#pilar-asta-cipta' }}" data-mobile-nav-target="pilar-asta-cipta"
               class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-100 transition-all">
                <span class="material-symbols-outlined text-[19px]" aria-hidden="true">shield</span>
                <span>{{ __('home.nav.pillars') }}</span>
            </a>

            @if($demoAuthed)
                <div class="pt-4 pb-1">
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-slate-400">{{ __('home.nav.account_section') }}</p>
                </div>
                <a href="{{ route('reports.index', $langQuery) }}"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isReportsList ? 'bg-red-50 text-[#bb0112] font-semibold border border-red-100' : 'font-medium text-slate-700 hover:bg-slate-100' }}">
                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">assignment</span>
                    <span>{{ __('home.nav.my_reports') }}</span>
                </a>
                <a href="{{ route('reports.create', $langQuery) }}"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isReportsCreate ? 'bg-red-50 text-[#bb0112] font-semibold border border-red-100' : 'font-medium text-slate-700 hover:bg-slate-100' }}">
                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">add_circle</span>
                    <span>{{ __('home.nav.create_report') }}</span>
                </a>
            @elseif(! $portfolioLocked)
                @auth
                    <div class="pt-4 pb-1">
                        <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-slate-400">{{ __('home.nav.account_section') }}</p>
                    </div>
                    @if($isCitizen)
                        <a href="{{ route('reports.index', $langQuery) }}"
                           class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isReportsList ? 'bg-red-50 text-[#bb0112] font-semibold border border-red-100' : 'font-medium text-slate-700 hover:bg-slate-100' }}">
                            <span class="material-symbols-outlined text-[19px]" aria-hidden="true">assignment</span>
                            <span>{{ __('home.nav.my_reports') }}</span>
                        </a>
                        <a href="{{ route('reports.create', $langQuery) }}"
                           class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isReportsCreate ? 'bg-red-50 text-[#bb0112] font-semibold border border-red-100' : 'font-medium text-slate-700 hover:bg-slate-100' }}">
                            <span class="material-symbols-outlined text-[19px]" aria-hidden="true">add_circle</span>
                            <span>{{ __('home.nav.create_report') }}</span>
                        </a>
                    @elseif($isAdmin)
                        <a href="{{ route('admin.dashboard', $langQuery) }}"
                           class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isAdminArea ? 'bg-red-50 text-[#bb0112] font-semibold border border-red-100' : 'font-medium text-slate-700 hover:bg-slate-100' }}">
                            <span class="material-symbols-outlined text-[19px]" aria-hidden="true">dashboard</span>
                            <span>{{ __('home.nav.admin_dashboard') }}</span>
                        </a>
                    @endif
                    <a href="{{ route('profile.edit', $langQuery) }}"
                       class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all {{ $isProfileArea ? 'bg-red-50 text-[#bb0112] font-semibold border border-red-100' : 'font-medium text-slate-700 hover:bg-slate-100' }}">
                        <span class="material-symbols-outlined text-[19px]" aria-hidden="true">manage_accounts</span>
                        <span>{{ __('home.nav.profile_settings') }}</span>
                    </a>
                @endauth
            @endif
        </nav>

        <div class="p-4 border-t border-[#E2E8F0] bg-[#F8FAFC] shrink-0 space-y-3">
            <div role="group" aria-label="{{ __('home.nav.lang_switch_label') }}" class="grid grid-cols-2 gap-2">
                <a href="{{ $idUrl }}"
                   hreflang="id"
                   @if(! $isEn) aria-current="true" @endif
                   class="min-h-[44px] inline-flex items-center justify-center rounded-xl text-xs font-bold border transition-all {{ ! $isEn ? 'bg-[#0F172A] text-white border-[#0F172A]' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">
                    ID &middot; Indonesia
                </a>
                <a href="{{ $enUrl }}"
                   hreflang="en"
                   @if($isEn) aria-current="true" @endif
                   class="min-h-[44px] inline-flex items-center justify-center rounded-xl text-xs font-bold border transition-all {{ $isEn ? 'bg-[#0F172A] text-white border-[#0F172A]' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">
                    EN &middot; English
                </a>
            </div>

            @if($demoEnabled)
                @if($demoAuthed)
                    <form action="{{ route('logout', $langQuery) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#B91C1C] bg-red-50 hover:bg-red-100 border border-red-200 rounded-xl transition-all cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                            <span>{{ __('home.nav.logout') }}</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login', $langQuery) }}"
                       class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#DC2626] hover:bg-[#B91C1C] shadow-xs transition-all">
                        {{ __('home.nav.login') }}
                    </a>
                @endif
            @elseif(! $portfolioLocked)
                @guest
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('login', $langQuery) }}"
                           class="min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-[#0F172A] bg-white border border-slate-300 hover:border-[#0F172A] transition-all">
                            {{ __('home.nav.login') }}
                        </a>
                        <a href="{{ route('register', $langQuery) }}"
                           class="min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#DC2626] hover:bg-[#B91C1C] shadow-xs transition-all">
                            {{ __('home.nav.register') }}
                        </a>
                    </div>
                @endguest

                @auth
                    <form action="{{ route('logout', $langQuery) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#B91C1C] bg-red-50 hover:bg-red-100 border border-red-200 rounded-xl transition-all cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                            <span>{{ __('home.nav.logout') }}</span>
                        </button>
                    </form>
                @endauth
            @endif
        </div>
    </aside>

    <!-- Global Alert & Toast Notifications -->
    @if((! $portfolioLocked || $demoEnabled) && ! View::hasSection('hide_global_alerts') && ! request()->routeIs('login', 'register', 'password.request', 'password.reset'))
        @if(session('success') || session('status') || session('warning') || session('error') || $errors->any())
            <div class="fixed top-24 left-1/2 -translate-x-1/2 z-50 flex flex-col items-center gap-2.5 w-[calc(100%-2rem)] max-w-md pointer-events-none">
                @if(session('success'))
                    <div data-toast role="status" aria-live="polite" class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-emerald-200 text-emerald-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                        <span class="material-symbols-outlined text-emerald-600 text-[20px] mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                        <div class="flex-1 text-sm font-medium leading-snug">
                            <span class="sr-only">{{ __('home.alerts.success_label') }}: </span>{{ session('success') }}
                        </div>
                        <button type="button" data-toast-close aria-label="{{ __('home.alerts.dismiss') }}" class="min-w-[44px] min-h-[44px] -my-2.5 -mr-2.5 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 text-lg leading-none transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">&times;</button>
                    </div>
                @endif

                @if(session('status'))
                    <div data-toast role="status" aria-live="polite" class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-blue-200 text-blue-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                        <span class="material-symbols-outlined text-blue-600 text-[20px] mt-0.5 shrink-0" aria-hidden="true">info</span>
                        <div class="flex-1 text-sm font-medium leading-snug">
                            <span class="sr-only">{{ __('home.alerts.status_label') }}: </span>{{ session('status') }}
                        </div>
                        <button type="button" data-toast-close aria-label="{{ __('home.alerts.dismiss') }}" class="min-w-[44px] min-h-[44px] -my-2.5 -mr-2.5 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 text-lg leading-none transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">&times;</button>
                    </div>
                @endif

                @if(session('warning'))
                    <div data-toast role="status" aria-live="polite" class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-amber-200 text-amber-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                        <span class="material-symbols-outlined text-amber-600 text-[20px] mt-0.5 shrink-0" aria-hidden="true">warning</span>
                        <div class="flex-1 text-sm font-medium leading-snug">
                            <span class="sr-only">{{ __('home.alerts.warning_label') }}: </span>{{ session('warning') }}
                        </div>
                        <button type="button" data-toast-close aria-label="{{ __('home.alerts.dismiss') }}" class="min-w-[44px] min-h-[44px] -my-2.5 -mr-2.5 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 text-lg leading-none transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div data-toast role="alert" aria-live="assertive" class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-red-200 text-red-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                        <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5 shrink-0" aria-hidden="true">error</span>
                        <div class="flex-1 text-sm font-medium leading-snug">
                            <span class="sr-only">{{ __('home.alerts.error_label') }}: </span>{{ session('error') }}
                        </div>
                        <button type="button" data-toast-close aria-label="{{ __('home.alerts.dismiss') }}" class="min-w-[44px] min-h-[44px] -my-2.5 -mr-2.5 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 text-lg leading-none transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">&times;</button>
                    </div>
                @endif

                @if($errors->any())
                    <div data-toast role="alert" aria-live="assertive" class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-red-200 text-red-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                        <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5 shrink-0" aria-hidden="true">warning</span>
                        <div class="flex-1 text-xs sm:text-sm">
                            <p class="font-semibold mb-1">{{ __('home.alerts.validation_heading') }}</p>
                            <ul class="list-disc list-inside space-y-0.5 text-red-800">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" data-toast-close aria-label="{{ __('home.alerts.dismiss') }}" class="min-w-[44px] min-h-[44px] -my-2.5 -mr-2.5 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 text-lg leading-none transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">&times;</button>
                    </div>
                @endif
            </div>
        @endif
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Minimal Dark Footer -->
    <footer class="bg-[#070D17] text-slate-300 border-t border-white/15 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 flex flex-col gap-4">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white p-1.5 shadow-xs ring-1 ring-white/20 shrink-0">
                        <img src="{{ asset('images/logo-laporham.svg') }}" alt="{{ __('home.nav.logo_alt') }}" class="h-full w-full object-contain">
                    </span>
                    <div>
                        <p class="font-display font-bold text-white text-sm tracking-wide">
                            LAPORHAM<span class="text-[#DC2626]">.</span>
                        </p>
                        <p class="text-xs text-slate-400">{{ __('home.footer.subtitle') }}</p>
                    </div>
                </div>
                <p class="text-xs text-slate-400 text-center md:text-right">
                    {{ __('home.footer.copyright') }}
                </p>
            </div>
            @if($portfolioLocked)
                <p class="pt-4 border-t border-white/10 text-xs text-slate-400 text-center md:text-left">
                    {{ $demoEnabled ? __('home.footer.demo_note') : __('home.footer.locked_note') }}
                </p>
            @endif
        </div>
    </footer>

    @stack('scripts')
</body>
</html>