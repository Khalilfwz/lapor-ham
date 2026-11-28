<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'LaporHAM — Sistem Aspirasi & Rekursi HAM Nasional')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />

    <!-- Google Material Symbols Outlined -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet" />

    <!-- Tailwind CSS CDN & LaporHAM Civic Theme -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'navy': '#131b2e',
                        'navy-light': '#1e293b',
                        'crimson': '#bb0112',
                        'crimson-dark': '#99000e',
                        'surface': '#f8fafc',
                        'border-subtle': '#e2e8f0',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        };
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            line-height: 1;
            vertical-align: middle;
        }

        /* Global Scroll-Reveal Motion System */
        [data-reveal] {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 600ms cubic-bezier(0.16, 1, 0.3, 1), transform 600ms cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        [data-reveal].is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        [data-reveal][data-delay="100"] { transition-delay: 100ms; }
        [data-reveal][data-delay="200"] { transition-delay: 200ms; }
        [data-reveal][data-delay="300"] { transition-delay: 300ms; }

        /* Ambient Float for Hero Preview Card */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .animate-float-slow {
            animation: floatSlow 5.5s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            [data-reveal] {
                opacity: 1;
                transform: none;
                transition: none;
            }
            .animate-float-slow {
                animation: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-surface text-slate-900 font-sans antialiased min-h-screen flex flex-col">

    <!-- Minimalist Frosted-Glass Public Header -->
    <header class="sticky top-0 z-50 bg-white/85 backdrop-blur-md border-b border-slate-200/70 transition-all duration-300">
        <div class="h-20 max-w-7xl mx-auto px-6 flex items-center justify-between gap-6">
            <!-- Left: Clean Circular Emblem + Wordmark -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                <div class="w-9 h-9 rounded-full bg-[#131b2e] flex items-center justify-center text-white shadow-sm group-hover:bg-[#1e293b] transition-colors">
                    <span class="material-symbols-outlined text-[19px]">balance</span>
                </div>
                <span class="font-display font-extrabold text-lg tracking-tight text-[#131b2e]">
                    LAPORHAM<span class="text-[#bb0112]">.</span>
                </span>
            </a>

            <!-- Center Navigation -->
            <nav class="hidden md:flex items-center gap-8" aria-label="Navigasi Utama">
                @if(request()->routeIs('home'))
                    <!-- Exact Left-to-Right Order on Home: Alur Pengaduan -> Pilar Asta Cipta -> Beranda -->
                    <a
                        href="#beranda"
                        data-nav-target="beranda"
                        class="nav-spy-link relative py-2 text-sm text-[#bb0112] font-semibold transition-colors"
                    >
                        <span>Beranda</span>
                        <span class="nav-indicator absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-[2.5px] w-6 rounded-full bg-[#bb0112] transition-all duration-300 opacity-100 scale-x-100"></span>
                    </a>

                    <a
                        href="#alur-pengaduan"
                        data-nav-target="alur-pengaduan"
                        class="nav-spy-link relative py-2 text-sm text-slate-500 hover:text-[#131b2e] font-medium transition-colors"
                    >
                        <span>Alur Pengaduan</span>
                        <span class="nav-indicator absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-[2.5px] w-6 rounded-full bg-[#bb0112] transition-all duration-300 opacity-0 scale-x-0"></span>
                    </a>
                    
                    <a
                        href="#pilar-asta-cipta"
                        data-nav-target="pilar-asta-cipta"
                        class="nav-spy-link relative py-2 text-sm text-slate-500 hover:text-[#131b2e] font-medium transition-colors"
                    >
                        <span>Pilar Asta Cipta</span>
                        <span class="nav-indicator absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-[2.5px] w-6 rounded-full bg-[#bb0112] transition-all duration-300 opacity-0 scale-x-0"></span>
                    </a>

                @elseif(Auth::check())
                    <!-- Authenticated Inner Pages Navigation -->
                    <a
                        href="{{ route('home') }}"
                        class="relative py-2 text-sm text-slate-500 hover:text-[#131b2e] font-medium transition-colors"
                    >
                        <span>Beranda</span>
                    </a>

                    <a
                        href="{{ route('reports.index') }}"
                        class="relative py-2 text-sm transition-colors {{ request()->routeIs('reports.index') || request()->routeIs('reports.show') ? 'text-[#bb0112] font-semibold' : 'text-slate-500 hover:text-[#131b2e] font-medium' }}"
                    >
                        <span>Laporan Saya</span>
                        @if(request()->routeIs('reports.index') || request()->routeIs('reports.show'))
                            <span class="nav-indicator absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-[2.5px] w-6 rounded-full bg-[#bb0112] transition-all duration-300"></span>
                        @endif
                    </a>

                    <a
                        href="{{ route('reports.create') }}"
                        class="relative py-2 text-sm transition-colors {{ request()->routeIs('reports.create') ? 'text-[#bb0112] font-semibold' : 'text-slate-500 hover:text-[#131b2e] font-medium' }}"
                    >
                        <span>Buat Pengaduan</span>
                        @if(request()->routeIs('reports.create'))
                            <span class="nav-indicator absolute -bottom-1.5 left-1/2 -translate-x-1/2 h-[2.5px] w-6 rounded-full bg-[#bb0112] transition-all duration-300"></span>
                        @endif
                    </a>

                    @if(Auth::user()->isAdmin())
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="relative py-2 text-sm text-slate-500 hover:text-[#131b2e] font-medium transition-colors"
                        >
                            <span>Dashboard Admin</span>
                        </a>
                    @endif
                @else
                    <!-- Guest Inner Pages (Login / Register) -->
                    <a
                        href="{{ route('home') }}#beranda"
                        class="relative py-2 text-sm text-slate-500 hover:text-[#131b2e] font-medium transition-colors"
                    >
                        <span>Beranda</span>
                    </a>
                    <a
                        href="{{ route('home') }}#alur-pengaduan"
                        class="relative py-2 text-sm text-slate-500 hover:text-[#131b2e] font-medium transition-colors"
                    >
                        <span>Alur Pengaduan</span>
                    </a>
                    <a
                        href="{{ route('home') }}#pilar-asta-cipta"
                        class="relative py-2 text-sm text-slate-500 hover:text-[#131b2e] font-medium transition-colors"
                    >
                        <span>Pilar Asta Cipta</span>
                    </a>
                @endif
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-4 shrink-0">
                @guest
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-[#bb0112] transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="rounded-full bg-[#bb0112] px-5 py-2 text-sm font-semibold text-white hover:bg-[#99000e] hover:shadow-md active:scale-[0.98] transition-all duration-200">
                        Daftar
                    </a>
                @endguest

                @auth
                    @if(request()->routeIs('home'))
                        <a href="{{ route('reports.index') }}" class="hidden sm:inline-flex text-sm font-medium text-slate-600 hover:text-[#bb0112] transition-colors">
                            Laporan Saya
                        </a>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="hidden lg:inline-flex text-sm font-medium text-slate-600 hover:text-[#131b2e] transition-colors">
                                Dashboard Admin
                            </a>
                        @endif
                    @endif

                    <div class="hidden lg:flex items-center gap-2 pl-2 border-l border-slate-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span class="text-sm font-medium text-[#131b2e]">{{ Auth::user()->name }}</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="rounded-full bg-slate-100 hover:bg-[#bb0112] px-4 py-2 text-sm font-semibold text-slate-700 hover:text-white active:scale-[0.98] transition-all duration-200 inline-flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <!-- Reusable Flash Alert Banner -->
    @if(session('success') || $errors->any())
        <div class="max-w-7xl mx-auto w-full px-6 pt-5">
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start gap-3 shadow-sm">
                    <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                    <div class="text-sm font-medium leading-relaxed">{{ session('success') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 flex items-start gap-3 shadow-sm {{ session('success') ? 'mt-3' : '' }}">
                    <span class="material-symbols-outlined text-rose-600 text-[20px] shrink-0 mt-0.5">error</span>
                    <div class="flex flex-col gap-1">
                        <span class="text-sm font-semibold">Mohon periksa kembali masukan Anda:</span>
                        <ul class="list-disc list-inside text-sm space-y-0.5 text-rose-800">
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
    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <!-- Institutional Footer -->
    <footer class="w-full bg-white border-t border-border-subtle mt-auto">
        <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex flex-col gap-1 text-center md:text-left">
                <p class="text-sm font-medium text-slate-700">© 2026 LaporHAM — Kolaborasi Asta Cipta untuk Demokrasi &amp; Hak Asasi Manusia.</p>
                <p class="text-xs text-slate-500">Portal pengaduan warga berlandaskan prinsip kerahasiaan, perlindungan saksi, dan keadilan restoratif.</p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-6 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-[#131b2e] transition-colors">Beranda</a>
                <a href="{{ route('reports.create') }}" class="hover:text-[#131b2e] transition-colors">Buat Pengaduan</a>
                @auth
                    <a href="{{ route('reports.index') }}" class="hover:text-[#131b2e] transition-colors">Laporan Saya</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-[#131b2e] transition-colors">Masuk Portal</a>
                @endauth
            </div>
        </div>
    </footer>

    <!-- Global Motion & Header Scroll-Spy Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Scroll-Reveal Motion System
            const revealEls = document.querySelectorAll('[data-reveal]');
            if (revealEls.length > 0) {
                if ('IntersectionObserver' in window) {
                    const revealObserver = new IntersectionObserver((entries, observer) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.08,
                        rootMargin: '0px 0px -24px 0px'
                    });

                    revealEls.forEach(el => revealObserver.observe(el));
                } else {
                    revealEls.forEach(el => el.classList.add('is-visible'));
                }
            }

            // 2. Dynamic Public Header Click + Scroll-Spy Active Indicator
            const spyLinks = document.querySelectorAll('.nav-spy-link[data-nav-target]');
            if (spyLinks.length > 0) {
                let manualLockUntil = 0;

                function setActiveNav(targetId) {
                    spyLinks.forEach(link => {
                        const indicator = link.querySelector('.nav-indicator');
                        const isMatch = link.dataset.navTarget === targetId;

                        if (isMatch) {
                            link.classList.remove('text-slate-500', 'font-medium');
                            link.classList.add('text-[#bb0112]', 'font-semibold');
                            if (indicator) {
                                indicator.classList.remove('opacity-0', 'scale-x-0');
                                indicator.classList.add('opacity-100', 'scale-x-100');
                            }
                        } else {
                            link.classList.remove('text-[#bb0112]', 'font-semibold');
                            link.classList.add('text-slate-500', 'font-medium');
                            if (indicator) {
                                indicator.classList.remove('opacity-100', 'scale-x-100');
                                indicator.classList.add('opacity-0', 'scale-x-0');
                            }
                        }
                    });
                }

                // Click handler for instant visual feedback
                spyLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        manualLockUntil = Date.now() + 700;
                        setActiveNav(link.dataset.navTarget);
                    });
                });

                // IntersectionObserver Scroll-Spy
                const sections = Array.from(spyLinks)
                    .map(link => document.getElementById(link.dataset.navTarget))
                    .filter(Boolean);

                if (sections.length > 0 && 'IntersectionObserver' in window) {
                    const spyObserver = new IntersectionObserver((entries) => {
                        if (Date.now() < manualLockUntil) return;

                        const visible = entries
                            .filter(entry => entry.isIntersecting)
                            .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

                        if (visible.length > 0) {
                            setActiveNav(visible[0].target.id);
                        }
                    }, {
                        rootMargin: '-25% 0px -55% 0px',
                        threshold: [0.1, 0.25, 0.5]
                    });

                    sections.forEach(sec => spyObserver.observe(sec));
                }

                // Ensure top-of-page defaults cleanly to Beranda
                window.addEventListener('scroll', () => {
                    if (Date.now() < manualLockUntil) return;
                    if (window.scrollY < 80) {
                        setActiveNav('beranda');
                    }
                }, { passive: true });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>