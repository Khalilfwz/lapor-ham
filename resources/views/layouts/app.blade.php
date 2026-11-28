<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LaporHAM — Portal Pengaduan HAM & Aspirasi Demokrasi')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-laporham.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#131b2e',
                        'navy-light': '#1e293b',
                        crimson: '#bb0112',
                        'crimson-dark': '#99000e',
                        surface: '#f8fafc',
                        'border-subtle': '#e2e8f0',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                    },
                }
            }
        };
    </script>

    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: #f8fafc;
            color: #131b2e;
        }
        h1, h2, h3, h4, .font-display {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }
        .material-symbols-outlined {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            vertical-align: middle;
            user-select: none;
        }
        [data-reveal] {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 600ms cubic-bezier(0.16, 1, 0.3, 1), transform 600ms cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        [data-reveal][data-delay="100"] { transition-delay: 100ms; }
        [data-reveal][data-delay="200"] { transition-delay: 200ms; }
        [data-reveal][data-delay="300"] { transition-delay: 300ms; }
        [data-reveal][data-delay="400"] { transition-delay: 400ms; }
        [data-reveal].is-revealed {
            opacity: 1;
            transform: translateY(0);
        }
        @keyframes floatSlow {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-8px);
            }
        }
        .animate-float-slow {
            animation: floatSlow 5.5s ease-in-out infinite;
        }
        .hover-lift {
            transition: transform 250ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 250ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        .hover-lift:hover {
            transform: translateY(-4px);
        }
        @media (prefers-reduced-motion: reduce) {
            .animate-float-slow {
                animation: none !important;
            }
            [data-reveal] {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-surface text-navy antialiased selection:bg-crimson/15 selection:text-crimson">

    <!-- Sticky Frosted-Glass Header -->
    <header id="main-navbar" class="sticky top-0 z-50 h-20 bg-white/85 backdrop-blur-md border-b border-slate-200/80 transition-all duration-300">
        <div class="max-w-7xl mx-auto h-full px-4 sm:px-6 flex items-center justify-between gap-6">

            <!-- Brand Logo (Left) -->
            <a href="{{ route('home') }}"
               class="flex items-center gap-3 group shrink-0 rounded-xl py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                <img src="{{ asset('images/logo-laporham.svg') }}" alt="Logo LaporHAM" class="h-9 w-9 object-contain transition-transform duration-200 group-hover:scale-105">
                <span class="font-display font-extrabold text-lg tracking-tight text-[#131b2e]">
                    LAPORHAM<span class="text-[#bb0112]">.</span>
                </span>
            </a>

            <!-- Center Navigation Links -->
            @php
                $isHome = request()->routeIs('home');
                $isReports = request()->routeIs('reports.*');
                $isAdminArea = request()->routeIs('admin.*');
                $isAdmin = auth()->check() && auth()->user()->role === 'admin';
                $isCitizen = auth()->check() && in_array(auth()->user()->role, ['user', 'warga'], true);
            @endphp
            <nav class="hidden md:flex items-center gap-7 lg:gap-8" aria-label="Navigasi Utama">
                <a href="{{ $isHome ? '#beranda' : route('home') }}"
                   data-nav-target="beranda"
                   class="nav-link relative inline-flex items-center py-1.5 px-1 rounded-md text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 {{ $isHome ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600 hover:text-[#131b2e]' }}">
                    <span>Beranda</span>
                    <span class="nav-indicator absolute -bottom-1 left-1/2 -translate-x-1/2 h-[2.5px] rounded-full bg-[#bb0112] transition-all duration-300 {{ $isHome ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                </a>

                <a href="{{ $isHome ? '#alur-pengaduan' : route('home') . '#alur-pengaduan' }}"
                   data-nav-target="alur-pengaduan"
                   class="nav-link relative inline-flex items-center py-1.5 px-1 rounded-md text-sm font-medium text-slate-600 hover:text-[#131b2e] transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <span>Alur Pengaduan</span>
                    <span class="nav-indicator absolute -bottom-1 left-1/2 -translate-x-1/2 h-[2.5px] w-0 opacity-0 rounded-full bg-[#bb0112] transition-all duration-300"></span>
                </a>

                <a href="{{ $isHome ? '#pilar-asta-cipta' : route('home') . '#pilar-asta-cipta' }}"
                   data-nav-target="pilar-asta-cipta"
                   class="nav-link relative inline-flex items-center py-1.5 px-1 rounded-md text-sm font-medium text-slate-600 hover:text-[#131b2e] transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <span>Pilar Asta Cipta</span>
                    <span class="nav-indicator absolute -bottom-1 left-1/2 -translate-x-1/2 h-[2.5px] w-0 opacity-0 rounded-full bg-[#bb0112] transition-all duration-300"></span>
                </a>

                @auth
                    @if($isCitizen)
                        <a href="{{ route('reports.index') }}"
                           class="nav-link relative inline-flex items-center py-1.5 px-1 rounded-md text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 {{ $isReports ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600 hover:text-[#131b2e]' }}">
                            <span>Laporan Saya</span>
                            <span class="nav-indicator absolute -bottom-1 left-1/2 -translate-x-1/2 h-[2.5px] rounded-full bg-[#bb0112] transition-all duration-300 {{ $isReports ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                        </a>
                    @elseif($isAdmin)
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link relative inline-flex items-center py-1.5 px-1 rounded-md text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 {{ $isAdminArea ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600 hover:text-[#131b2e]' }}">
                            <span>Dashboard Admin</span>
                            <span class="nav-indicator absolute -bottom-1 left-1/2 -translate-x-1/2 h-[2.5px] rounded-full bg-[#bb0112] transition-all duration-300 {{ $isAdminArea ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                        </a>
                    @endif
                @endauth
            </nav>

            <!-- Right Auth Actions (Clean Typographic Buttons) -->
            <div class="hidden md:flex items-center gap-3 shrink-0">
                @guest
                    <a href="{{ route('login') }}"
                       class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-[#131b2e] bg-white border border-slate-300 hover:border-[#131b2e] hover:bg-slate-50 shadow-sm hover:shadow active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 {{ request()->routeIs('login') ? 'ring-2 ring-[#131b2e]/20 bg-slate-100 border-[#131b2e]' : '' }}">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#99010f] shadow-sm shadow-[#bb0112]/25 hover:shadow-md hover:shadow-[#bb0112]/30 active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        Daftar
                    </a>
                @endguest

                @auth
                    <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200">
                        <a href="{{ route('profile.edit') }}"
                           title="Pengaturan Profil"
                           class="group min-h-[44px] inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-xl border {{ request()->routeIs('profile.*') ? 'border-[#bb0112]/50 bg-red-50/60' : 'border-slate-300 bg-white' }} hover:border-[#131b2e] hover:bg-slate-50 shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                            <span class="w-7 h-7 rounded-lg bg-[#131b2e] text-white flex items-center justify-center text-xs font-bold shrink-0">
                                {{ strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </span>
                            <span class="text-xs leading-tight hidden lg:block pr-0.5 text-left">
                                <span class="block font-semibold text-[#131b2e] truncate max-w-[135px]">{{ auth()->user()->name }}</span>
                                <span class="block text-[10px] uppercase tracking-wider text-slate-600">
                                    {{ $isAdmin ? 'Admin Verifikator' : 'Warga' }}
                                </span>
                            </span>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                    class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 text-xs sm:text-sm font-semibold text-[#131b2e] bg-white hover:bg-red-50 hover:text-[#bb0112] border border-slate-300 hover:border-red-300 rounded-xl shadow-sm hover:shadow active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                                Keluar
                            </button>
                        </form>
                    </div>
                @endauth
            </div>

            <!-- Mobile Menu Button (Pure CSS Bars — Zero Static Icon) -->
            <button type="button" id="mobile-menu-toggle"
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                    class="md:hidden inline-flex items-center justify-center min-w-[44px] min-h-[44px] w-11 h-11 rounded-xl border border-slate-300 bg-white text-[#131b2e] hover:border-[#131b2e] hover:bg-slate-50 shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2"
                    aria-label="Buka Menu">
                <span class="flex flex-col items-center justify-center gap-1.5 w-5" aria-hidden="true">
                    <span class="block w-5 h-0.5 bg-[#131b2e] rounded-full"></span>
                    <span class="block w-5 h-0.5 bg-[#131b2e] rounded-full"></span>
                    <span class="block w-5 h-0.5 bg-[#131b2e] rounded-full"></span>
                </span>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-slate-200 px-6 py-4 space-y-1.5 shadow-lg">
            <a href="{{ $isHome ? '#beranda' : route('home') }}"
               class="min-h-[44px] flex items-center py-2 px-2 rounded-lg text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] {{ $isHome ? 'text-[#bb0112] font-semibold bg-red-50/60' : 'font-medium text-slate-700 hover:bg-slate-50' }}">
                Beranda
            </a>
            <a href="{{ $isHome ? '#alur-pengaduan' : route('home') . '#alur-pengaduan' }}"
               class="min-h-[44px] flex items-center py-2 px-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                Alur Pengaduan
            </a>
            <a href="{{ $isHome ? '#pilar-asta-cipta' : route('home') . '#pilar-asta-cipta' }}"
               class="min-h-[44px] flex items-center py-2 px-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                Pilar Asta Cipta
            </a>

            @guest
                <div class="pt-3 mt-2 border-t border-slate-200 flex items-center gap-3">
                    <a href="{{ route('login') }}"
                       class="flex-1 min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-[#131b2e] bg-white border border-slate-300 hover:border-[#131b2e] hover:bg-slate-50 shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] {{ request()->routeIs('login') ? 'ring-2 ring-[#131b2e]/20 bg-slate-100 border-[#131b2e]' : '' }}">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="flex-1 min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#99010f] shadow-sm shadow-[#bb0112]/25 hover:shadow-md active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                        Daftar
                    </a>
                </div>
            @endguest

            @auth
                @if($isCitizen)
                    <a href="{{ route('reports.index') }}"
                       class="min-h-[44px] flex items-center py-2 px-2 rounded-lg text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] {{ $isReports ? 'text-[#bb0112] font-semibold bg-red-50/60' : 'font-medium text-slate-700 hover:bg-slate-50' }}">
                        Laporan Saya
                    </a>
                @elseif($isAdmin)
                    <a href="{{ route('admin.dashboard') }}"
                       class="min-h-[44px] flex items-center py-2 px-2 rounded-lg text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] {{ $isAdminArea ? 'text-[#bb0112] font-semibold bg-red-50/60' : 'font-medium text-slate-700 hover:bg-slate-50' }}">
                        Dashboard Admin
                    </a>
                @endif

                <div class="pt-3 mt-2 border-t border-slate-200 space-y-2.5">
                    <a href="{{ route('profile.edit') }}" title="Pengaturan Profil"
                       class="min-h-[44px] flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-300 bg-white hover:border-[#131b2e] hover:bg-slate-50 shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                        <span class="w-8 h-8 rounded-lg bg-[#131b2e] text-white flex items-center justify-center text-xs font-bold shrink-0">
                            {{ strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </span>
                        <div class="text-xs min-w-0">
                            <p class="font-semibold text-[#131b2e] truncate">{{ auth()->user()->name }}</p>
                            <p class="text-slate-600">Pengaturan Profil</p>
                        </div>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-[#bb0112] bg-red-50 hover:bg-red-100 border border-red-300 hover:border-[#bb0112] rounded-xl shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                            Keluar
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <!-- Reusable Flash Alerts -->
    @if(session('success') || session('status') || session('error') || $errors->any())
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 pt-6" role="status" aria-live="polite">
            @if(session('success'))
                <div class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-sm mb-3">
                    <span class="material-symbols-outlined text-emerald-700 text-[20px] mt-0.5" aria-hidden="true">check_circle</span>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('status'))
                <div class="flex items-start gap-3 p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 shadow-sm mb-3">
                    <span class="material-symbols-outlined text-blue-700 text-[20px] mt-0.5" aria-hidden="true">info</span>
                    <div class="text-sm font-medium">{{ session('status') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-start gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 shadow-sm mb-3">
                    <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5" aria-hidden="true">error</span>
                    <div class="text-sm font-medium">{{ session('error') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="flex items-start gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 shadow-sm">
                    <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5" aria-hidden="true">warning</span>
                    <div class="text-sm">
                        <p class="font-semibold mb-1">Periksa kembali data yang Anda masukkan:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-red-800">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#131b2e] text-slate-300 border-t border-slate-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white p-1.5 shadow-sm ring-1 ring-white/20 shrink-0">
                    <img src="{{ asset('images/logo-laporham.svg') }}" alt="LaporHAM" class="h-full w-full object-contain">
                </span>
                <div>
                    <p class="font-display font-bold text-white text-sm tracking-wide">
                        LAPORHAM<span class="text-[#bb0112]">.</span>
                    </p>
                    <p class="text-xs text-slate-300">Sistem Pengaduan Pelanggaran HAM &amp; Aspirasi Demokrasi Asta Cipta</p>
                </div>
            </div>
            <p class="text-xs text-slate-300 text-center md:text-right">
                &copy; 2026 LaporHAM Civic-Tech Portal. Perlindungan Data &amp; Hak Sipil Warga Negara.
            </p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileBtn = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    mobileBtn.setAttribute('aria-expanded', String(!isHidden));
                });
            }

            // Global [data-reveal] IntersectionObserver with data-delay support
            const revealEls = document.querySelectorAll('[data-reveal]');
            if ('IntersectionObserver' in window && revealEls.length > 0) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            const delay = entry.target.dataset.delay;
                            if (delay) {
                                entry.target.style.transitionDelay = delay + 'ms';
                            }
                            entry.target.classList.add('is-revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                revealEls.forEach((el) => observer.observe(el));
            } else {
                revealEls.forEach((el) => el.classList.add('is-revealed'));
            }

            // Scroll-spy for home anchor links (only active when on home route)
            const isHomeRoute = @json($isHome);
            const navLinks = document.querySelectorAll('.nav-link[data-nav-target]');
            if (isHomeRoute && navLinks.length > 0) {
                const sections = Array.from(navLinks)
                    .map((link) => document.getElementById(link.dataset.navTarget))
                    .filter(Boolean);

                const setActiveNav = (targetId) => {
                    navLinks.forEach((link) => {
                        const indicator = link.querySelector('.nav-indicator');
                        const active = link.dataset.navTarget === targetId;
                        link.classList.toggle('text-[#bb0112]', active);
                        link.classList.toggle('font-semibold', active);
                        link.classList.toggle('text-slate-600', !active);
                        link.classList.toggle('font-medium', !active);
                        if (indicator) {
                            indicator.classList.toggle('w-6', active);
                            indicator.classList.toggle('opacity-100', active);
                            indicator.classList.toggle('w-0', !active);
                            indicator.classList.toggle('opacity-0', !active);
                        }
                    });
                };

                if (sections.length > 0) {
                    const onScroll = () => {
                        let current = sections[0].id;
                        const scrollY = window.scrollY + 140;
                        sections.forEach((sec) => {
                            if (sec.offsetTop <= scrollY) {
                                current = sec.id;
                            }
                        });
                        setActiveNav(current);
                    };
                    window.addEventListener('scroll', onScroll, { passive: true });
                    onScroll();
                }
            }
        });
    </script>
    @stack('scripts')
</body>
</html>