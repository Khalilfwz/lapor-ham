<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Verifikator HAM — LaporHAM')</title>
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
            .animate-float-slow,
            .animate-pulse {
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
<body class="min-h-screen bg-surface text-navy antialiased selection:bg-crimson/15 selection:text-crimson">

    <!-- Mobile Backdrop -->
    <div id="admin-sidebar-backdrop" class="hidden fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"></div>

    <div class="min-h-screen flex">
        <!-- Fixed Left Sidebar -->
        <aside id="admin-sidebar"
               class="fixed inset-y-0 left-0 z-50 bg-[#131b2e] text-white flex flex-col border-r border-slate-800 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out"
               style="width: 17rem;">

            <!-- Sidebar Brand -->
            <div class="h-20 px-6 flex items-center justify-between border-b border-white/10 shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 focus-visible:ring-offset-[#131b2e]">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white p-1.5 shadow-sm ring-1 ring-white/20 shrink-0 transition-transform duration-200 group-hover:scale-105">
                        <img src="{{ asset('images/logo-laporham.svg') }}" alt="LaporHAM" class="w-full h-full object-contain">
                    </span>
                    <div>
                        <span class="font-display font-extrabold text-base tracking-tight text-white block leading-none">
                            LAPORHAM<span class="text-[#bb0112]">.</span>
                        </span>
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-slate-300 mt-1 block">
                            Verifikator HAM
                        </span>
                    </div>
                </a>

                <button type="button" id="admin-sidebar-close" class="lg:hidden min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-slate-300 hover:text-white p-1 rounded-lg cursor-pointer" aria-label="Tutup Sidebar Admin">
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
                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-400">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            <span>MFA Aktif</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Sidebar Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto" aria-label="Menu Admin">
                <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-widest text-slate-400">
                    Operasional Verifikasi
                </p>

                <a href="{{ route('admin.dashboard') }}"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] {{ request()->routeIs('admin.dashboard') ? 'bg-[#bb0112] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
                    <span>Dashboard Laporan</span>
                </a>

                <a href="{{ route('admin.security-logs') }}"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] {{ request()->routeIs('admin.security-logs') ? 'bg-[#bb0112] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">security</span>
                    <span>Log Keamanan (SIEM)</span>
                </a>

                <div class="pt-5 pb-2">
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-slate-400">
                        Portal &amp; Akun
                    </p>
                </div>

                <a href="{{ route('home') }}"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5 transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
                    <span>Beranda Publik</span>
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] {{ request()->routeIs('profile.*') ? 'bg-[#bb0112] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">manage_accounts</span>
                    <span>Pengaturan Profil</span>
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-white/10 shrink-0">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full min-h-[44px] flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-[#bb0112] text-xs font-semibold text-white active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0 lg:pl-[17rem]">

            <!-- Crisp Frosted-Glass Sticky Top Header -->
            <header class="sticky top-0 z-30 h-20 bg-white/90 backdrop-blur-md border-b border-slate-200 px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <button type="button" id="admin-sidebar-open"
                            class="lg:hidden inline-flex items-center justify-center min-w-[44px] min-h-[44px] w-11 h-11 rounded-xl border border-slate-200 text-[#131b2e] hover:bg-slate-100 active:scale-[0.98] transition-all cursor-pointer"
                            aria-label="Buka Sidebar Admin">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
                    </button>

                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <span>LaporHAM</span>
                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
                            <span class="text-[#bb0112]">@yield('breadcrumb', request()->routeIs('admin.security-logs') ? 'Audit & SIEM' : 'Admin Workspace')</span>
                        </div>
                        <h1 class="font-display text-lg md:text-xl font-bold text-[#131b2e] truncate">
                            @yield('page-title', request()->routeIs('admin.security-logs') ? 'Log Keamanan & Aktivitas Sistem' : 'Dashboard Verifikator HAM')
                        </h1>
                    </div>
                </div>

                <!-- Right Profile Pill & Quick Indicator -->
                <div class="flex items-center gap-3 shrink-0">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-[11px] font-semibold text-emerald-800">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                        <span>MFA Terverifikasi</span>
                    </span>

                    <a href="{{ route('profile.edit') }}"
                       title="Pengaturan Profil"
                       class="min-h-[44px] inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full border border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50 active:scale-[0.98] transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        <span class="w-7 h-7 rounded-full bg-[#131b2e] text-white flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">shield_person</span>
                        </span>
                        <span class="hidden md:block text-left leading-tight pr-1">
                            <span class="block text-xs font-semibold text-[#131b2e] truncate max-w-[140px]">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] uppercase tracking-wider text-slate-600">Admin Verifikator</span>
                        </span>
                    </a>
                </div>
            </header>

            <!-- Floating Toast Notifications -->
@if(session("success") || session("status") || session("error") || $errors->any())
    <div class="fixed top-24 left-1/2 -translate-x-1/2 z-50 flex flex-col items-center gap-2.5 w-[calc(100%-2rem)] max-w-md pointer-events-none" role="status" aria-live="polite">
        @if(session("success"))
            <div data-toast class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-emerald-200 text-emerald-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                <span class="material-symbols-outlined text-emerald-600 text-[20px] mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                <div class="flex-1 text-sm font-medium leading-snug">{{ session("success") }}</div>
                <button type="button" data-toast-close aria-label="Tutup notifikasi" class="text-slate-400 hover:text-slate-700 text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if(session("status"))
            <div data-toast class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-blue-200 text-blue-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                <span class="material-symbols-outlined text-blue-600 text-[20px] mt-0.5 shrink-0" aria-hidden="true">info</span>
                <div class="flex-1 text-sm font-medium leading-snug">{{ session("status") }}</div>
                <button type="button" data-toast-close aria-label="Tutup notifikasi" class="text-slate-400 hover:text-slate-700 text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if(session("error"))
            <div data-toast class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-red-200 text-red-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5 shrink-0" aria-hidden="true">error</span>
                <div class="flex-1 text-sm font-medium leading-snug">{{ session("error") }}</div>
                <button type="button" data-toast-close aria-label="Tutup notifikasi" class="text-slate-400 hover:text-slate-700 text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div data-toast class="w-full pointer-events-auto flex items-start gap-3 p-4 rounded-xl bg-white/95 backdrop-blur-md border border-red-200 text-red-950 shadow-xl transition-all duration-300 ease-out -translate-y-6 opacity-0">
                <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5 shrink-0" aria-hidden="true">warning</span>
                <div class="flex-1 text-xs sm:text-sm">
                    <p class="font-semibold mb-1">Periksa kembali data Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-red-800">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" data-toast-close aria-label="Tutup notifikasi" class="text-slate-400 hover:text-slate-700 text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif
    </div>
@endif

<!-- Page Body -->
<main class="flex-1 p-6">
    @yield("content")
</main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');

            const toggleSidebar = (open) => {
                if (!sidebar || !backdrop) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
            };

            if (openBtn) openBtn.addEventListener('click', () => toggleSidebar(true));
            if (closeBtn) closeBtn.addEventListener('click', () => toggleSidebar(false));
            if (backdrop) backdrop.addEventListener('click', () => toggleSidebar(false));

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
        });
    </script>
    @stack('scripts')
<script src="{{ asset('js/ui-interactions.js') }}" defer></script>
</body>
</html>