<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LaporHAM — Portal Pengaduan HAM & Aspirasi Demokrasi')</title>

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
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-surface text-navy antialiased selection:bg-crimson/15 selection:text-crimson">

    <!-- Sticky Frosted-Glass Header (WORLGOV-Inspired) -->
    <header id="main-navbar" class="sticky top-0 z-50 h-20 bg-white/85 backdrop-blur-md border-b border-slate-200/70 transition-all duration-300">
        <div class="max-w-7xl mx-auto h-full px-6 flex items-center justify-between gap-6">

            <!-- Brand Logo (Left) -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                <span class="w-9 h-9 rounded-full bg-[#131b2e] flex items-center justify-center text-white shadow-sm group-hover:bg-navy-light transition-colors">
                    <span class="material-symbols-outlined text-[20px]">balance</span>
                </span>
                <span class="font-display font-extrabold text-lg tracking-tight text-[#131b2e]">
                    LAPORHAM<span class="text-[#bb0112]">.</span>
                </span>
            </a>

            <!-- Center Navigation Links (tight wrap + indicator directly beneath text) -->
            @php
                $isHome = request()->routeIs('home');
                $isReports = request()->routeIs('reports.*');
                $isAdminArea = request()->routeIs('admin.*');
                $isAdmin = auth()->check() && auth()->user()->role === 'admin';
                $isCitizen = auth()->check() && in_array(auth()->user()->role, ['user', 'warga'], true);
            @endphp
            <nav class="hidden md:flex items-center gap-8" aria-label="Navigasi Utama">
                <a href="{{ $isHome ? '#beranda' : route('home') }}"
                   data-nav-target="beranda"
                   class="nav-link relative inline-flex items-center py-1 text-sm transition-colors {{ $isHome ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-500 hover:text-[#131b2e]' }}">
                    <span>Beranda</span>
                    <span class="nav-indicator absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-[2.5px] rounded-full bg-[#bb0112] transition-all duration-300 {{ $isHome ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                </a>

                <a href="{{ $isHome ? '#alur-pengaduan' : route('home') . '#alur-pengaduan' }}"
                   data-nav-target="alur-pengaduan"
                   class="nav-link relative inline-flex items-center py-1 text-sm font-medium text-slate-500 hover:text-[#131b2e] transition-colors">
                    <span>Alur Pengaduan</span>
                    <span class="nav-indicator absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-[2.5px] w-0 opacity-0 rounded-full bg-[#bb0112] transition-all duration-300"></span>
                </a>

                <a href="{{ $isHome ? '#pilar-asta-cipta' : route('home') . '#pilar-asta-cipta' }}"
                   data-nav-target="pilar-asta-cipta"
                   class="nav-link relative inline-flex items-center py-1 text-sm font-medium text-slate-500 hover:text-[#131b2e] transition-colors">
                    <span>Pilar Asta Cipta</span>
                    <span class="nav-indicator absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-[2.5px] w-0 opacity-0 rounded-full bg-[#bb0112] transition-all duration-300"></span>
                </a>

                @auth
                    @if($isCitizen)
                        <a href="{{ route('reports.index') }}"
                           class="nav-link relative inline-flex items-center py-1 text-sm transition-colors {{ $isReports ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-500 hover:text-[#131b2e]' }}">
                            <span>Laporan Saya</span>
                            <span class="nav-indicator absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-[2.5px] rounded-full bg-[#bb0112] transition-all duration-300 {{ $isReports ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                        </a>
                    @elseif($isAdmin)
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link relative inline-flex items-center py-1 text-sm transition-colors {{ $isAdminArea ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-500 hover:text-[#131b2e]' }}">
                            <span>Dashboard Admin</span>
                            <span class="nav-indicator absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-[2.5px] rounded-full bg-[#bb0112] transition-all duration-300 {{ $isAdminArea ? 'w-6 opacity-100' : 'w-0 opacity-0' }}"></span>
                        </a>
                    @endif
                @endauth
            </nav>

            <!-- Right Auth Actions -->
            <div class="hidden md:flex items-center gap-3 shrink-0">
                @guest
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 text-sm font-semibold rounded-lg active:scale-[0.98] transition-all {{ request()->routeIs('login') ? 'text-[#bb0112] bg-crimson/5' : 'text-[#131b2e] hover:bg-slate-100' }}">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 text-sm font-semibold rounded-lg bg-[#bb0112] text-white hover:bg-[#99000e] shadow-sm active:scale-[0.98] transition-all">
                        Daftar
                    </a>
                @endguest

                @auth
                    <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200">
                        <a href="{{ route('profile.edit') }}"
                           title="Pengaturan Profil"
                           class="group inline-flex items-center gap-2.5 px-2.5 py-1.5 rounded-full border {{ request()->routeIs('profile.*') ? 'border-[#bb0112]/40 bg-crimson/5' : 'border-slate-200/80 bg-white' }} hover:border-slate-300 hover:bg-slate-50 active:scale-[0.98] transition-all">
                            <span class="w-7 h-7 rounded-full bg-[#131b2e] text-white flex items-center justify-center text-xs font-bold shrink-0">
                                <span class="material-symbols-outlined text-[16px]">person</span>
                            </span>
                            <span class="text-xs leading-tight hidden lg:block pr-1 text-left">
                                <span class="block font-semibold text-[#131b2e] truncate max-w-[135px]">{{ auth()->user()->name }}</span>
                                <span class="block text-[10px] uppercase tracking-wider text-slate-500">
                                    {{ $isAdmin ? 'Admin Verifikator' : 'Warga' }}
                                </span>
                            </span>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-red-50 hover:text-[#bb0112] border border-slate-200 hover:border-red-200 rounded-lg active:scale-[0.98] transition-all">
                                <span class="material-symbols-outlined text-[16px]">logout</span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button type="button" id="mobile-menu-toggle"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-200 text-[#131b2e] hover:bg-slate-100 active:scale-[0.98] transition-all"
                    aria-label="Buka Menu">
                <span class="material-symbols-outlined text-[22px]">menu</span>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-slate-200 px-6 py-4 space-y-2 shadow-lg">
            <a href="{{ $isHome ? '#beranda' : route('home') }}" class="block py-2 text-sm {{ $isHome ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600' }}">Beranda</a>
            <a href="{{ $isHome ? '#alur-pengaduan' : route('home') . '#alur-pengaduan' }}" class="block py-2 text-sm font-medium text-slate-600">Alur Pengaduan</a>
            <a href="{{ $isHome ? '#pilar-asta-cipta' : route('home') . '#pilar-asta-cipta' }}" class="block py-2 text-sm font-medium text-slate-600">Pilar Asta Cipta</a>

            @guest
                <div class="pt-3 border-t border-slate-200 flex items-center gap-3">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 text-sm font-semibold rounded-lg border border-slate-200 text-[#131b2e]">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 text-sm font-semibold rounded-lg bg-[#bb0112] text-white">Daftar</a>
                </div>
            @endguest

            @auth
                @if($isCitizen)
                    <a href="{{ route('reports.index') }}" class="block py-2 text-sm {{ $isReports ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600' }}">Laporan Saya</a>
                @elseif($isAdmin)
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 text-sm {{ $isAdminArea ? 'text-[#bb0112] font-semibold' : 'font-medium text-slate-600' }}">Dashboard Admin</a>
                @endif

                <div class="pt-3 border-t border-slate-200 space-y-2.5">
                    <a href="{{ route('profile.edit') }}" title="Pengaturan Profil"
                       class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition-all">
                        <span class="w-8 h-8 rounded-full bg-[#131b2e] text-white flex items-center justify-center">
                            <span class="material-symbols-outlined text-[17px]">person</span>
                        </span>
                        <div class="text-xs">
                            <p class="font-semibold text-[#131b2e]">{{ auth()->user()->name }}</p>
                            <p class="text-slate-500">Pengaturan Profil</p>
                        </div>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 text-sm font-semibold text-[#bb0112] bg-red-50 border border-red-200 rounded-lg active:scale-[0.98] transition-all">
                            Keluar
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <!-- Reusable Flash Alerts -->
    @if(session('success') || session('status') || session('error') || $errors->any())
        <div class="max-w-7xl w-full mx-auto px-6 pt-6">
            @if(session('success'))
                <div class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-sm mb-3">
                    <span class="material-symbols-outlined text-emerald-600 text-[20px] mt-0.5">check_circle</span>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('status'))
                <div class="flex items-start gap-3 p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 shadow-sm mb-3">
                    <span class="material-symbols-outlined text-blue-600 text-[20px] mt-0.5">info</span>
                    <div class="text-sm font-medium">{{ session('status') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-start gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 shadow-sm mb-3">
                    <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5">error</span>
                    <div class="text-sm font-medium">{{ session('error') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="flex items-start gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 shadow-sm">
                    <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5">warning</span>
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
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white">
                    <span class="material-symbols-outlined text-[18px]">balance</span>
                </span>
                <div>
                    <p class="font-display font-bold text-white text-sm tracking-wide">
                        LAPORHAM<span class="text-[#bb0112]">.</span>
                    </p>
                    <p class="text-xs text-slate-400">Sistem Pengaduan Pelanggaran HAM &amp; Aspirasi Demokrasi Asta Cipta</p>
                </div>
            </div>
            <p class="text-xs text-slate-400">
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
                    mobileMenu.classList.toggle('hidden');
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
                        link.classList.toggle('text-slate-500', !active);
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
