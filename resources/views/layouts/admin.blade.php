<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'LaporHAM Admin — Panel Verifikator HAM')</title>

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

        @media (prefers-reduced-motion: reduce) {
            [data-reveal] {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-surface text-slate-900 font-sans antialiased min-h-screen">

    <!-- Fixed Left Admin Sidebar -->
    <aside class="fixed left-0 top-0 h-full w-64 bg-navy text-white z-50 flex flex-col justify-between py-6 px-4 border-r border-slate-800">
        <div class="flex flex-col gap-8">
            <!-- Minimalist Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-2 group">
                <div class="w-9 h-9 rounded-full bg-navy-light border border-slate-700 flex items-center justify-center shrink-0 group-hover:border-slate-500 transition-colors">
                    <span class="material-symbols-outlined text-white text-[19px]">balance</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-extrabold text-base tracking-tight text-white leading-tight">
                        LAPORHAM<span class="text-crimson">.</span>
                    </span>
                    <span class="text-[11px] font-medium text-slate-400">Admin Verifikator</span>
                </div>
            </a>

            <!-- Sidebar Navigation -->
            <nav class="flex flex-col gap-1.5">
                <span class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Verifikasi &amp; Audit</span>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-crimson text-white shadow-sm' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                    <span class="material-symbols-outlined text-[20px]">fact_check</span>
                    <span>Dashboard &amp; Laporan</span>
                </a>
                <a href="{{ route('admin.security-logs') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin.security-logs') ? 'bg-crimson text-white shadow-sm' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                    <span class="material-symbols-outlined text-[20px]">security</span>
                    <span>Log Aktivitas Keamanan</span>
                </a>

                <span class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mt-5 mb-1">Portal Publik</span>
                <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-navy-light hover:text-white transition-all duration-200">
                    <span class="material-symbols-outlined text-[20px]">folder_shared</span>
                    <span>Laporan Warga</span>
                </a>
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-navy-light hover:text-white transition-all duration-200">
                    <span class="material-symbols-outlined text-[20px]">public</span>
                    <span>Beranda Publik</span>
                </a>
            </nav>
        </div>

        <!-- Bottom User Profile & Logout -->
        <div class="flex flex-col gap-3 pt-4 border-t border-slate-800">
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-navy-light/80 border border-slate-700/60">
                <div class="w-8 h-8 rounded-full bg-crimson text-white flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-xs font-semibold text-white truncate">{{ Auth::user()->name }}</span>
                    <span class="text-[11px] text-slate-400 truncate">Role: {{ Auth::user()->role }}</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-slate-300 hover:bg-navy-light hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace Shell -->
    <div class="pl-64 min-h-screen flex flex-col">
        <!-- Fixed Frosted-Glass Top Header Bar -->
        <header class="sticky top-0 z-40 h-16 bg-white/85 backdrop-blur-md border-b border-slate-200/70 px-6 lg:px-8 flex items-center justify-between transition-all duration-300">
            <div class="flex items-center gap-3">
                <h1 class="font-display font-bold text-lg text-navy">@yield('page-title', 'Panel Verifikator LaporHAM')</h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-slate-500 hidden sm:inline">{{ now()->translatedFormat('l, d F Y') }}</span>
                <div class="h-5 w-px bg-border-subtle hidden sm:block"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-navy text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">person</span>
                    </div>
                    <span class="text-sm font-medium text-navy hidden md:inline">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Reusable Flash Alert Banner -->
        @if(session('success') || $errors->any())
            <div class="px-6 lg:px-8 pt-5">
                @if(session('success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start gap-3 shadow-sm">
                        <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                        <div class="text-sm font-medium">{{ session('success') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 flex items-start gap-3 shadow-sm {{ session('success') ? 'mt-3' : '' }}">
                        <span class="material-symbols-outlined text-rose-600 text-[20px] shrink-0 mt-0.5">error</span>
                        <ul class="list-disc list-inside text-sm space-y-0.5 text-rose-800">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <!-- Workspace Body -->
        <main class="flex-1 p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

    <!-- Global Motion Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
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
        });
    </script>

    @stack('scripts')
</body>
</html>