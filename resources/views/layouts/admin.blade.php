@php
    $currentLocale = app()->getLocale() === 'en' ? 'en' : 'id';
    $isEn = $currentLocale === 'en';
    $langQuery = $isEn ? ['lang' => 'en'] : [];
    $langQueryBase = \Illuminate\Support\Arr::except(request()->query(), ['lang']);
    $currentBaseUrl = request()->url();
    $idUrl = $currentBaseUrl . ($langQueryBase !== [] ? '?' . http_build_query($langQueryBase) : '');
    $enUrl = $currentBaseUrl . '?' . http_build_query(array_merge($langQueryBase, ['lang' => 'en']));
    $isSecurityLogs = request()->routeIs('admin.security-logs');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('admin.layout.default_title'))</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-laporham.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] antialiased selection:bg-[#DC2626]/15 selection:text-[#DC2626]">

    <!-- Mobile Backdrop -->
    <div id="admin-sidebar-backdrop" class="hidden fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"></div>

    <div class="min-h-screen flex">
        <!-- Fixed Editorial Navy Left Sidebar -->
        <aside id="admin-sidebar"
               aria-label="{{ __('admin.layout.nav_aria') }}"
               class="fixed inset-y-0 left-0 z-50 w-[17rem] bg-[#0B1320] text-white flex flex-col border-r border-white/10 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out">

            <!-- Sidebar Brand -->
            <div class="h-[72px] px-5 flex items-center justify-between border-b border-white/10 shrink-0">
                <a href="{{ route('home', $langQuery) }}"
                   class="flex items-center gap-3 group rounded-xl py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white p-1.5 shadow-sm ring-1 ring-white/20 shrink-0 transition-transform duration-200 group-hover:scale-105">
                        <img src="{{ asset('images/logo-laporham.svg') }}" alt="LaporHAM" class="w-full h-full object-contain">
                    </span>
                    <div>
                        <span class="font-display font-extrabold text-base tracking-tight text-white block leading-none">
                            LAPORHAM<span class="text-[#DC2626]">.</span>
                        </span>
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-slate-300 mt-1 block">
                            {{ __('admin.layout.brand_subtitle') }}
                        </span>
                    </div>
                </a>

                <button type="button" id="admin-sidebar-close"
                        class="lg:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-slate-300 hover:text-white rounded-xl hover:bg-white/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        aria-label="{{ __('admin.layout.close_sidebar') }}">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
                </button>
            </div>

            <!-- Admin Identity & MFA Status Card -->
            <div class="px-4 pt-4 pb-2 shrink-0">
                <div class="p-3 rounded-xl bg-white/5 border border-white/10 flex items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-[#bb0112] text-white flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">shield_person</span>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-emerald-300 mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                            <span>{{ __('admin.layout.mfa_active') }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Sidebar Navigation -->
            <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto" aria-label="{{ __('admin.layout.nav_aria') }}">
                <p class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-widest text-slate-400">
                    {{ __('admin.layout.nav_section_ops') }}
                </p>

                <a href="{{ route('admin.dashboard', $langQuery) }}"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('admin.dashboard') ? 'bg-[#bb0112] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
                    <span>{{ __('admin.layout.nav_dashboard') }}</span>
                </a>

                <a href="{{ route('admin.security-logs', $langQuery) }}"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ $isSecurityLogs ? 'bg-[#bb0112] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">security</span>
                    <span>{{ __('admin.layout.nav_security_logs') }}</span>
                </a>

                <div class="pt-5 pb-1.5">
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-slate-400">
                        {{ __('admin.layout.nav_section_portal') }}
                    </p>
                </div>

                <a href="{{ route('home', $langQuery) }}"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
                    <span>{{ __('admin.layout.nav_public_home') }}</span>
                </a>

                <a href="{{ route('profile.edit', $langQuery) }}"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('profile.*') ? 'bg-[#bb0112] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">manage_accounts</span>
                    <span>{{ __('admin.layout.nav_profile') }}</span>
                </a>
            </nav>

            <!-- Sidebar Footer (Mobile Language Switcher + Logout) -->
            <div class="p-4 border-t border-white/10 shrink-0 space-y-3">
                <div role="group" aria-label="{{ __('admin.layout.lang_switch_label') }}" class="grid grid-cols-2 gap-2 lg:hidden">
                    <a href="{{ $idUrl }}"
                       hreflang="id"
                       @if(! $isEn) aria-current="true" @endif
                       class="min-h-[40px] inline-flex items-center justify-center rounded-xl text-xs font-bold border transition-colors {{ ! $isEn ? 'bg-white text-[#0B1320] border-white' : 'bg-white/5 text-slate-300 border-white/15 hover:bg-white/10 hover:text-white' }}">
                        ID
                    </a>
                    <a href="{{ $enUrl }}"
                       hreflang="en"
                       @if($isEn) aria-current="true" @endif
                       class="min-h-[40px] inline-flex items-center justify-center rounded-xl text-xs font-bold border transition-colors {{ $isEn ? 'bg-white text-[#0B1320] border-white' : 'bg-white/5 text-slate-300 border-white/15 hover:bg-white/10 hover:text-white' }}">
                        EN
                    </a>
                </div>

                <form action="{{ route('logout', $langQuery) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full min-h-[44px] flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-[#bb0112] text-xs font-semibold text-white active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>{{ __('admin.layout.logout') }}</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0 lg:pl-[17rem]">

            <!-- Crisp White Sticky Top Header -->
            <header class="sticky top-0 z-30 h-[72px] bg-white/95 backdrop-blur-md border-b border-[#E2E8F0] px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="admin-sidebar-open"
                            class="lg:hidden inline-flex items-center justify-center min-w-[44px] min-h-[44px] w-11 h-11 rounded-xl border border-slate-200 text-[#131b2e] hover:bg-slate-100 active:scale-[0.98] transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]"
                            aria-label="{{ __('admin.layout.open_sidebar') }}">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
                    </button>

                    <div class="min-w-0">
                        <div class="flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <span>LaporHAM</span>
                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
                            <span class="text-[#bb0112] truncate">@yield('breadcrumb', $isSecurityLogs ? __('admin.layout.breadcrumb_security') : __('admin.layout.breadcrumb_workspace'))</span>
                        </div>
                        <p class="font-display text-base sm:text-lg font-bold text-[#131b2e] truncate leading-tight">
                            @yield('page-title', $isSecurityLogs ? __('admin.layout.default_page_security') : __('admin.layout.default_page_dashboard'))
                        </p>
                    </div>
                </div>

                <!-- Right Controls: Language Switcher + MFA Status + Profile -->
                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                    <div role="group" aria-label="{{ __('admin.layout.lang_switch_label') }}"
                         class="hidden sm:inline-flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200 shrink-0">
                        <a href="{{ $idUrl }}"
                           hreflang="id"
                           @if(! $isEn) aria-current="true" @endif
                           class="min-h-[34px] min-w-[34px] inline-flex items-center justify-center px-2.5 rounded-md text-xs font-bold tracking-wide transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] {{ ! $isEn ? 'bg-white text-[#0F172A] shadow-xs ring-1 ring-slate-200/80' : 'text-slate-500 hover:text-[#0F172A]' }}">
                            ID
                        </a>
                        <a href="{{ $enUrl }}"
                           hreflang="en"
                           @if($isEn) aria-current="true" @endif
                           class="min-h-[34px] min-w-[34px] inline-flex items-center justify-center px-2.5 rounded-md text-xs font-bold tracking-wide transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] {{ $isEn ? 'bg-white text-[#0F172A] shadow-xs ring-1 ring-slate-200/80' : 'text-slate-500 hover:text-[#0F172A]' }}">
                            EN
                        </a>
                    </div>

                    <span class="hidden xl:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-[11px] font-semibold text-emerald-800">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                        <span>{{ __('admin.layout.mfa_verified_badge') }}</span>
                    </span>

                    <a href="{{ route('profile.edit', $langQuery) }}"
                       title="{{ __('admin.layout.nav_profile') }}"
                       class="min-h-[44px] inline-flex items-center gap-2.5 px-2.5 sm:px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50 active:scale-[0.98] transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        <span class="w-7 h-7 rounded-lg bg-[#0B1320] text-white flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shield_person</span>
                        </span>
                        <span class="hidden md:block text-left leading-tight pr-0.5">
                            <span class="block text-xs font-semibold text-[#131b2e] truncate max-w-[130px]">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] uppercase tracking-wider text-slate-600">{{ __('admin.layout.role_admin') }}</span>
                        </span>
                    </a>
                </div>
            </header>

            <!-- Floating Toast Notifications -->
            @if(session('success') || session('status') || session('error') || $errors->any())
                <div class="fixed top-24 left-1/2 -translate-x-1/2 z-50 flex flex-col items-center gap-2.5 w-[calc(100%-2rem)] max-w-md pointer-events-none" role="status" aria-live="polite">
                    @if(session('success'))
                        <div data-toast class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-emerald-200 text-emerald-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                            <span class="material-symbols-outlined text-emerald-600 text-[20px] mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                            <div class="flex-1 text-sm font-medium leading-snug">{{ session('success') }}</div>
                            <button type="button" data-toast-close aria-label="{{ __('admin.layout.dismiss_notification') }}" class="min-w-[44px] min-h-[44px] -my-2.5 -mr-2.5 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 text-lg leading-none cursor-pointer">&times;</button>
                        </div>
                    @endif

                    @if(session('status'))
                        <div data-toast class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-blue-200 text-blue-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                            <span class="material-symbols-outlined text-blue-600 text-[20px] mt-0.5 shrink-0" aria-hidden="true">info</span>
                            <div class="flex-1 text-sm font-medium leading-snug">{{ session('status') }}</div>
                            <button type="button" data-toast-close aria-label="{{ __('admin.layout.dismiss_notification') }}" class="min-w-[44px] min-h-[44px] -my-2.5 -mr-2.5 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 text-lg leading-none cursor-pointer">&times;</button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div data-toast role="alert" class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-red-200 text-red-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                            <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5 shrink-0" aria-hidden="true">error</span>
                            <div class="flex-1 text-sm font-medium leading-snug">{{ session('error') }}</div>
                            <button type="button" data-toast-close aria-label="{{ __('admin.layout.dismiss_notification') }}" class="min-w-[44px] min-h-[44px] -my-2.5 -mr-2.5 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 text-lg leading-none cursor-pointer">&times;</button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div data-toast role="alert" class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-red-200 text-red-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                            <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5 shrink-0" aria-hidden="true">warning</span>
                            <div class="flex-1 text-xs sm:text-sm">
                                <p class="font-semibold mb-1">{{ __('admin.layout.validation_heading') }}</p>
                                <ul class="list-disc list-inside space-y-0.5 text-red-800">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" data-toast-close aria-label="{{ __('admin.layout.dismiss_notification') }}" class="min-w-[44px] min-h-[44px] -my-2.5 -mr-2.5 inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 text-lg leading-none cursor-pointer">&times;</button>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Page Body -->
            <main class="flex-1 min-w-0">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
    <script src="{{ asset('js/ui-interactions.js') }}" defer></script>
</body>
</html>