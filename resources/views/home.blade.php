<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>LaporHAM — Sistem Aspirasi &amp; Rekursi HAM Nasional</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <style>
        @layer base {
            html, body { margin: 0; padding: 0; }
            body { overscroll-behavior: none; }
            main > :first-child { margin-top: 0 !important; }
            main > :last-child { margin-bottom: 0 !important; }
        }
        ::-webkit-scrollbar { display: none; }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-dim": "#cbdbf5",
                        "on-primary": "#ffffff",
                        "tertiary-container": "#00174b",
                        "background": "#f8f9ff",
                        "on-secondary-container": "#fffbff",
                        "surface-tint": "#565e74",
                        "surface-variant": "#d3e4fe",
                        "primary-fixed": "#dae2fd",
                        "on-tertiary-container": "#497cff",
                        "on-secondary-fixed-variant": "#93000b",
                        "tertiary-fixed": "#dbe1ff",
                        "inverse-on-surface": "#eaf1ff",
                        "on-tertiary-fixed": "#00174b",
                        "secondary-fixed-dim": "#ffb4ab",
                        "primary-container": "#131b2e",
                        "on-background": "#0b1c30",
                        "on-secondary-fixed": "#410002",
                        "secondary-fixed": "#ffdad6",
                        "surface-container-highest": "#d3e4fe",
                        "on-error-container": "#93000a",
                        "error-container": "#ffdad6",
                        "secondary-container": "#e02928",
                        "tertiary-fixed-dim": "#b4c5ff",
                        "surface-bright": "#f8f9ff",
                        "surface-container-high": "#dce9ff",
                        "on-secondary": "#ffffff",
                        "error": "#ba1a1a",
                        "outline": "#76777d",
                        "secondary": "#bb0112",
                        "on-tertiary": "#ffffff",
                        "on-surface-variant": "#45464d",
                        "on-surface": "#0b1c30",
                        "tertiary": "#000000",
                        "surface-container-low": "#eff4ff",
                        "on-primary-container": "#7c839b",
                        "primary-fixed-dim": "#bec6e0",
                        "inverse-primary": "#bec6e0",
                        "on-primary-fixed-variant": "#3f465c",
                        "on-primary-fixed": "#131b2e",
                        "primary": "#000000",
                        "surface-container": "#e5eeff",
                        "outline-variant": "#c6c6cd",
                        "surface-container-lowest": "#ffffff",
                        "on-error": "#ffffff",
                        "on-tertiary-fixed-variant": "#003ea8"
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    spacing: {
                        "space-xs": "0.25rem",
                        "space-xl": "2.5rem",
                        "margin": "2.5rem",
                        "space-md": "1rem",
                        "space-sm": "0.5rem",
                        "gutter-mobile": "1rem",
                        "space-lg": "1.5rem",
                        "margin-mobile": "1rem",
                        "gutter": "1.5rem"
                    },
                    fontFamily: {
                        "body-sm": ["Inter"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "headline-xl-mobile": ["Plus Jakarta Sans"],
                        "label-sm": ["Inter"],
                        "display-lg-mobile": ["Plus Jakarta Sans"],
                        "caption": ["Inter"],
                        "display-lg": ["Plus Jakarta Sans"],
                        "body-md": ["Inter"],
                        "label-md": ["Inter"]
                    },
                    fontSize: {
                        "body-sm": ["0.875rem", { lineHeight: "1.25rem", letterSpacing: "0.005em", fontWeight: "400" }],
                        "headline-lg": ["1.75rem", { lineHeight: "2.25rem", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "body-lg": ["1.125rem", { lineHeight: "1.75rem", letterSpacing: "0", fontWeight: "400" }],
                        "headline-xl": ["2.25rem", { lineHeight: "2.75rem", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "headline-md": ["1.25rem", { lineHeight: "1.75rem", letterSpacing: "-0.01em", fontWeight: "600" }],
                        "headline-xl-mobile": ["1.75rem", { lineHeight: "2.25rem", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "label-sm": ["0.75rem", { lineHeight: "1rem", letterSpacing: "0.02em", fontWeight: "600" }],
                        "display-lg-mobile": ["2.25rem", { lineHeight: "2.75rem", letterSpacing: "-0.02em", fontWeight: "800" }],
                        "caption": ["0.75rem", { lineHeight: "1rem", letterSpacing: "0.01em", fontWeight: "400" }],
                        "display-lg": ["3.5rem", { lineHeight: "4rem", letterSpacing: "-0.025em", fontWeight: "800" }],
                        "body-md": ["1rem", { lineHeight: "1.5rem", letterSpacing: "0", fontWeight: "400" }],
                        "label-md": ["0.875rem", { lineHeight: "1.25rem", letterSpacing: "0.01em", fontWeight: "600" }]
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface min-h-screen flex flex-col antialiased selection:bg-secondary-fixed selection:text-on-secondary-fixed">
    <header class="fixed top-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(11,28,48,0.04)]">
        <div class="h-20 max-w-7xl mx-auto px-6 lg:px-12 flex items-center justify-between gap-gutter">
            <a href="{{ route('home') }}" class="flex items-center gap-space-md">
                <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[24px]">balance</span>
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center gap-space-sm">
                        <span class="font-headline-md text-headline-md tracking-tight text-on-surface">LaporHAM</span>
                        <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm tracking-wide uppercase">Asta Cipta</span>
                    </div>
                    <span class="font-caption text-caption text-on-surface-variant">Sistem Aspirasi &amp; Rekursi HAM Nasional</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-space-lg">
                <a aria-current="page" class="transition-colors py-2 text-secondary font-headline-md border-b-2 border-secondary" href="{{ route('home') }}">Beranda</a>
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors py-2" href="#alur-pengaduan">Alur Pengaduan</a>
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors py-2" href="#pilar-asta-cipta">Tentang Asta Cipta</a>
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors py-2" href="#statistik-publik">Statistik Publik</a>
            </nav>

            <div class="flex items-center gap-space-sm">
                @guest
                    <a class="px-space-md py-2 rounded-lg font-label-md text-label-md text-on-surface bg-surface-container-lowest shadow-[0_0_0_1px_rgba(118,119,125,0.3)] hover:bg-surface-container-low hover:text-on-surface transition-all" href="{{ route('login') }}">Masuk</a>
                    <a class="px-space-md py-2 rounded-lg font-label-md text-label-md text-on-secondary bg-secondary-container hover:bg-secondary transition-all shadow-sm" href="{{ route('register') }}">Daftar</a>
                @endguest

                @auth
                    <a class="px-space-md py-2 rounded-lg font-label-md text-label-md text-on-surface bg-surface-container-low hover:bg-surface-container transition-all" href="{{ route('reports.index') }}">Laporan Saya</a>
                    @if(Auth::user()->isAdmin())
                        <a class="px-space-md py-2 rounded-lg font-label-md text-label-md text-on-primary bg-primary-container hover:bg-inverse-surface transition-all shadow-sm" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-space-md py-2 rounded-lg font-label-md text-label-md text-on-secondary bg-secondary-container hover:bg-secondary transition-all shadow-sm">
                            Keluar
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <main class="w-full pt-20 bg-surface flex-1">
        <div class="flex flex-col w-full">
            <!-- HERO SECTION -->
            <section class="relative w-full bg-surface-container-low overflow-hidden pb-20 pt-8 lg:pt-14">
                <div class="absolute -top-32 -left-32 w-96 h-96 bg-surface-variant/40 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute top-1/3 -right-24 w-80 h-80 bg-secondary-fixed/30 rounded-full blur-3xl pointer-events-none"></div>
                <div class="max-w-7xl mx-auto px-6 lg:px-12">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
                        <!-- Left Column: Authoritative Copy -->
                        <div class="lg:col-span-7 flex flex-col items-start gap-space-md">
                            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface-container-lowest shadow-sm">
                                <span class="text-base leading-none">🇮🇩</span>
                                <span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface">Implementasi Asta Cipta — Pancasila, Demokrasi &amp; HAM</span>
                            </div>

                            <h1 class="font-display-lg text-display-lg-mobile lg:text-display-lg font-extrabold text-on-surface tracking-tight mt-2">
                                Suarakan Kebenaran, <br />
                                <span class="text-secondary">Lindungi Hak Asasi</span> Manusia.
                            </h1>

                            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mt-1 leading-relaxed">
                                Saluran pengaduan pelanggaran HAM dan aspirasi demokrasi yang aman, terenkripsi ujung-ke-ujung, independen, dan transparan untuk seluruh warga negara Indonesia.
                            </p>

                            <div class="flex flex-wrap items-center gap-space-md mt-4 w-full sm:w-auto">
                                <a class="inline-flex items-center justify-center gap-space-sm px-6 py-3.5 rounded-lg bg-secondary-container hover:bg-secondary text-on-secondary font-label-md text-label-md tracking-wide shadow-md hover:shadow-lg transition-all" href="{{ route('reports.create') }}">
                                    <span class="material-symbols-outlined text-[20px]">campaign</span>
                                    <span>Buat Pengaduan Sekarang</span>
                                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                </a>
                                <a class="inline-flex items-center justify-center gap-space-sm px-6 py-3.5 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface shadow-sm font-label-md text-label-md transition-all" href="#alur-pengaduan">
                                    <span class="material-symbols-outlined text-[20px] text-secondary">play_circle</span>
                                    <span>Pelajari Alur</span>
                                </a>
                            </div>

                            <div class="flex flex-wrap items-center gap-y-2 gap-x-6 pt-6 mt-4">
                                <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
                                    <span class="material-symbols-outlined text-secondary text-[18px]">verified_user</span>
                                    <span>100% Rahasia &amp; Aman</span>
                                </div>
                                <span class="w-1.5 h-1.5 rounded-full bg-outline-variant hidden sm:inline-block"></span>
                                <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
                                    <span class="material-symbols-outlined text-on-surface text-[18px]">lock</span>
                                    <span>Perlindungan Saksi LPSK</span>
                                </div>
                                <span class="w-1.5 h-1.5 rounded-full bg-outline-variant hidden sm:inline-block"></span>
                                <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
                                    <span class="material-symbols-outlined text-secondary text-[18px]">gavel</span>
                                    <span>Diawasi Komisi Independen</span>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Interactive Live Ticket Preview Card -->
                        <div class="lg:col-span-5 w-full">
                            <div class="relative bg-surface-container-lowest rounded-2xl p-6 lg:p-7 shadow-xl">
                                <div class="flex items-center justify-between gap-2 pb-4 mb-4 bg-surface-container-low -mx-6 -mt-6 px-6 pt-6 rounded-t-2xl">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-lg bg-primary text-on-primary flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[18px]">assignment_turned_in</span>
                                        </div>
                                        <div>
                                            <span class="block font-caption text-caption text-on-surface-variant uppercase tracking-wider">Status Laporan Aktif</span>
                                            <span class="font-headline-md text-body-md font-semibold text-on-surface">No. Tiket: LHM-2026-001</span>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-variant text-on-tertiary-container font-label-sm text-label-sm font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-on-tertiary-container animate-pulse"></span>
                                        Diproses
                                    </span>
                                </div>

                                <div class="flex flex-col gap-2">
                                    <h2 class="font-headline-md text-headline-md text-on-surface font-semibold leading-snug">
                                        Dugaan Diskriminasi Hak Berserikat &amp; Kebebasan Berpendapat di Lingkungan Kerja
                                    </h2>
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-on-surface-variant font-caption text-caption">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[15px] text-secondary">category</span>
                                            Hak Sipil &amp; Politik
                                        </span>
                                        <span>•</span>
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[15px]">calendar_today</span>
                                            14 Okt 2026
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-6 space-y-4">
                                    <div class="flex items-start gap-3">
                                        <div class="flex flex-col items-center">
                                            <div class="w-7 h-7 rounded-full bg-surface-container-high text-on-surface flex items-center justify-center shadow-sm">
                                                <span class="material-symbols-outlined text-[16px] text-secondary">check</span>
                                            </div>
                                            <div class="w-0.5 h-6 bg-surface-variant mt-1"></div>
                                        </div>
                                        <div class="pt-0.5">
                                            <div class="flex items-center gap-2">
                                                <span class="font-label-md text-label-md text-on-surface font-semibold">Diterima Sistem</span>
                                                <span class="font-caption text-caption text-on-surface-variant">09:12 WIB</span>
                                            </div>
                                            <p class="font-caption text-caption text-on-surface-variant">Berkas pengaduan berhasil tercatat di sistem LaporHAM.</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <div class="flex flex-col items-center">
                                            <div class="w-7 h-7 rounded-full bg-surface-container-high text-on-surface flex items-center justify-center shadow-sm">
                                                <span class="material-symbols-outlined text-[16px] text-secondary">check</span>
                                            </div>
                                            <div class="w-0.5 h-6 bg-surface-variant mt-1"></div>
                                        </div>
                                        <div class="pt-0.5">
                                            <div class="flex items-center gap-2">
                                                <span class="font-label-md text-label-md text-on-surface font-semibold">Verifikasi Bukti Digital</span>
                                                <span class="font-caption text-caption text-on-surface-variant">14:30 WIB</span>
                                            </div>
                                            <p class="font-caption text-caption text-on-surface-variant">Otentikasi metadata dokumen dan rekam digital tervalidasi sah.</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <div class="flex flex-col items-center">
                                            <div class="w-7 h-7 rounded-full bg-tertiary-container text-on-tertiary-container flex items-center justify-center shadow-sm">
                                                <span class="w-2.5 h-2.5 rounded-full bg-on-tertiary-container animate-ping"></span>
                                            </div>
                                            <div class="w-0.5 h-6 bg-surface-container mt-1"></div>
                                        </div>
                                        <div class="pt-0.5">
                                            <div class="flex items-center gap-2">
                                                <span class="font-label-md text-label-md text-on-surface font-bold">Investigasi Tim Independen</span>
                                                <span class="px-1.5 py-0.5 rounded bg-surface-variant text-on-tertiary-container font-caption text-caption font-semibold">Sedang Berjalan</span>
                                            </div>
                                            <p class="font-caption text-caption text-on-surface-variant">Pemeriksaan keterangan saksi kunci dan klarifikasi pihak berwenang.</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3 opacity-60">
                                        <div class="flex flex-col items-center">
                                            <div class="w-7 h-7 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center">
                                                <span class="material-symbols-outlined text-[16px]">schedule</span>
                                            </div>
                                        </div>
                                        <div class="pt-0.5">
                                            <span class="font-label-md text-label-md text-on-surface font-semibold">Rekomendasi &amp; Tindak Lanjut Hukum</span>
                                            <p class="font-caption text-caption text-on-surface-variant">Penyusunan berkas perkara untuk pemulihan hak dan sanksi adil.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6 pt-4 bg-surface-container-low -mx-6 -mb-6 px-6 pb-5 rounded-b-2xl flex items-center justify-between">
                                    <div class="flex items-center gap-2 font-caption text-caption text-on-surface-variant">
                                        <span class="material-symbols-outlined text-[18px] text-secondary">shield</span>
                                        <span>Identitas Pelapor Dilindungi Sistem</span>
                                    </div>
                                    <span class="font-caption text-caption font-semibold text-secondary flex items-center gap-0.5">LaporHAM v1</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FLOATING QUICK TICKET TRACKING BAR -->
            <section class="relative z-20 max-w-5xl mx-auto px-6 lg:px-12 w-full -mt-10">
                <div class="bg-surface-container-lowest rounded-2xl p-4 sm:p-6 shadow-xl flex flex-col gap-3">
                    <form action="{{ route('home') }}" method="GET" class="flex flex-col md:flex-row items-stretch gap-3" id="trackingForm">
                        <div class="relative flex-1 flex items-center">
                            <div class="absolute left-3.5 w-8 h-8 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
                                <span class="material-symbols-outlined text-[18px]">search</span>
                            </div>
                            <input
                                name="q"
                                value="{{ $query ?? request('q') }}"
                                class="w-full pl-13 pr-4 py-3 bg-surface-container-low rounded-xl text-on-surface font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest shadow-inner"
                                placeholder="Masukkan kode tiket atau kata kunci laporan (contoh: LHM-2026-001)..."
                                type="text"
                            />
                        </div>

                        <div class="w-full md:w-64">
                            <select name="category" class="w-full h-full py-3 px-3.5 bg-surface-container-low rounded-xl text-on-surface font-label-md text-label-md focus:outline-none focus:bg-surface-container-lowest">
                                <option value="all" @selected(($selectedCategory ?? request('category')) === 'all' || !request('category'))>Semua Kategori Kasus</option>
                                <option value="Kebebasan Berpendapat & Berkumpul" @selected(($selectedCategory ?? request('category')) === 'Kebebasan Berpendapat & Berkumpul')>Kebebasan Berpendapat &amp; Berkumpul</option>
                                <option value="Hak atas Rasa Aman & Tempat Tinggal" @selected(($selectedCategory ?? request('category')) === 'Hak atas Rasa Aman & Tempat Tinggal')>Hak atas Rasa Aman &amp; Tempat Tinggal</option>
                                <option value="Pembatasan Kebebasan Berpendapat & Berekspresi" @selected(($selectedCategory ?? request('category')) === 'Pembatasan Kebebasan Berpendapat & Berekspresi')>Kebebasan Berekspresi</option>
                                <option value="Diskriminasi & Intoleransi" @selected(($selectedCategory ?? request('category')) === 'Diskriminasi & Intoleransi')>Diskriminasi &amp; Intoleransi</option>
                                <option value="Penyalahgunaan Wewenang" @selected(($selectedCategory ?? request('category')) === 'Penyalahgunaan Wewenang')>Penyalahgunaan Wewenang</option>
                                <option value="Hak Sipil & Politik" @selected(($selectedCategory ?? request('category')) === 'Hak Sipil & Politik')>Hak Sipil &amp; Politik</option>
                            </select>
                        </div>

                        <button class="px-6 py-3 rounded-xl bg-secondary hover:bg-secondary-container text-on-secondary font-label-md text-label-md flex items-center justify-center gap-2 shadow-sm transition-all whitespace-nowrap" type="submit">
                            <span class="material-symbols-outlined text-[18px]">travel_explore</span>
                            <span>Lacak Laporan</span>
                        </button>
                    </form>

                    <div class="flex items-center justify-between flex-wrap gap-2 text-on-surface-variant font-caption text-caption pt-1 px-1">
                        <p class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px] text-secondary">vpn_key</span>
                            Masukkan kode tiket atau kata kunci judul untuk memantau status laporan publik.
                        </p>
                        @if(request()->filled('q') || (request()->filled('category') && request('category') !== 'all'))
                            <a class="text-secondary font-semibold hover:underline" href="{{ route('home') }}">Reset Pencarian</a>
                        @endif
                    </div>
                </div>

                <!-- PUBLIC TICKET SEARCH RESULTS -->
                @if(request()->filled('q') || (request()->filled('category') && request('category') !== 'all'))
                    <div class="mt-4 bg-surface-container-lowest rounded-2xl p-6 shadow-lg border border-outline-variant/30">
                        <div class="flex items-center justify-between gap-4 mb-4">
                            <div>
                                <h3 class="font-headline-md text-headline-md text-on-surface">Hasil Pelacakan Tiket Pengaduan</h3>
                                <p class="font-caption text-caption text-on-surface-variant">
                                    Ditemukan {{ $searchResults->count() }} laporan yang cocok
                                    @if(request()->filled('q'))
                                        untuk kata kunci "<span class="font-semibold text-on-surface">{{ request('q') }}</span>"
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if($searchResults->isNotEmpty())
                            <div class="flex flex-col gap-3">
                                @foreach($searchResults as $result)
                                    @php
                                        $statusMap = [
                                            'pending' => ['label' => 'Pending', 'class' => 'bg-secondary-fixed text-on-secondary-fixed-variant'],
                                            'diproses' => ['label' => 'Diproses', 'class' => 'bg-tertiary-fixed text-on-tertiary-fixed-variant'],
                                            'selesai' => ['label' => 'Selesai', 'class' => 'bg-primary-fixed text-on-primary-fixed-variant'],
                                            'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-error-container text-on-error-container'],
                                        ];
                                        $badge = $statusMap[$result->status] ?? ['label' => ucfirst($result->status), 'class' => 'bg-surface-container text-on-surface'];
                                    @endphp
                                    <div class="p-4 rounded-xl bg-surface-container-low flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="flex flex-col gap-1 min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="font-mono font-bold text-label-md text-on-surface bg-surface-container-lowest px-2.5 py-0.5 rounded shadow-sm">
                                                    {{ $result->ticket_code }}
                                                </span>
                                                <span class="px-2.5 py-0.5 rounded-full font-label-sm text-label-sm {{ $badge['class'] }}">
                                                    {{ $badge['label'] }}
                                                </span>
                                                <span class="font-caption text-caption text-on-surface-variant">
                                                    {{ \Illuminate\Support\Carbon::parse($result->created_at)->translatedFormat('d M Y, H:i') }} WIB
                                                </span>
                                            </div>
                                            <h4 class="font-headline-md text-body-md font-semibold text-on-surface mt-1">
                                                {{ $result->title }}
                                            </h4>
                                            <p class="font-caption text-caption text-on-surface-variant">
                                                Kategori: {{ $result->category }}
                                            </p>
                                        </div>

                                        @auth
                                            <a href="{{ route('reports.show', $result->id) }}" class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm hover:bg-inverse-surface transition-colors">
                                                <span>Lihat Detail</span>
                                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                            </a>
                                        @endauth
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-6 rounded-xl bg-surface-container-low flex items-center gap-3 text-on-surface-variant">
                                <span class="material-symbols-outlined text-secondary text-[24px]">search_off</span>
                                <div>
                                    <p class="font-label-md text-label-md text-on-surface font-semibold">Tiket tidak ditemukan</p>
                                    <p class="font-body-sm text-body-sm">Tidak ada laporan yang cocok dengan kode tiket atau kata kunci yang Anda masukkan.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </section>

            <!-- 3 CORE PILLARS SECTION (Asta Cipta) -->
            <section class="w-full py-24 bg-surface" id="pilar-asta-cipta">
                <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col gap-14">
                    <div class="text-center max-w-3xl mx-auto flex flex-col items-center gap-space-xs">
                        <span class="px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                            Pilar Fondasi Asta Cipta
                        </span>
                        <h2 class="font-headline-xl text-headline-xl-mobile lg:text-headline-xl text-on-surface font-bold mt-2">
                            Tiga Pilar Tegaknya Keadilan &amp; Martabat Warga
                        </h2>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            Mengokohkan amanat konstitusi Republik Indonesia melalui mekanisme pengawasan berkeadilan, keterbukaan informasi, dan komitmen penegakan supremasi hak asasi tanpa kompromi.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="bg-surface-container-lowest rounded-2xl p-8 flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow group">
                            <div class="flex flex-col gap-space-md">
                                <div class="w-14 h-14 rounded-2xl bg-surface-container flex items-center justify-center text-on-surface group-hover:bg-primary-container group-hover:text-on-primary transition-colors">
                                    <span class="material-symbols-outlined text-[30px]">shield</span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span class="font-caption text-caption text-secondary font-semibold uppercase tracking-wider">Pilar 01</span>
                                    <h3 class="font-headline-lg text-headline-md text-on-surface font-bold">Ideologi Pancasila</h3>
                                </div>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                    Menjamin keadilan sosial bagi seluruh rakyat Indonesia tanpa diskriminasi suku, agama, ras, dan antar-golongan sesuai amanat konstitusi dan pembukaan UUD 1945.
                                </p>
                            </div>
                            <div class="pt-6 mt-6 bg-surface-container-low -mx-8 -mb-8 px-8 pb-6 rounded-b-2xl flex flex-col gap-2">
                                <span class="font-caption text-caption font-semibold uppercase tracking-wider text-on-surface">Prinsip Pokok:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="px-2.5 py-1 rounded bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm">Toleransi Beragama</span>
                                    <span class="px-2.5 py-1 rounded bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm">Kesetaraan Warga</span>
                                    <span class="px-2.5 py-1 rounded bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm">Kemanusiaan Adil</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-surface-container-lowest rounded-2xl p-8 flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow group">
                            <div class="flex flex-col gap-space-md">
                                <div class="w-14 h-14 rounded-2xl bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed group-hover:bg-secondary group-hover:text-on-secondary transition-colors">
                                    <span class="material-symbols-outlined text-[30px]">record_voice_over</span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span class="font-caption text-caption text-secondary font-semibold uppercase tracking-wider">Pilar 02</span>
                                    <h3 class="font-headline-lg text-headline-md text-on-surface font-bold">Demokrasi Partisipatif</h3>
                                </div>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                    Membuka ruang publik yang sehat dan terlindungi untuk kebebasan berpendapat, kemerdekaan pers, dan partisipasi aktif masyarakat sipil dalam evaluasi kebijakan.
                                </p>
                            </div>
                            <div class="pt-6 mt-6 bg-surface-container-low -mx-8 -mb-8 px-8 pb-6 rounded-b-2xl flex flex-col gap-2">
                                <span class="font-caption text-caption font-semibold uppercase tracking-wider text-on-surface">Prinsip Pokok:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="px-2.5 py-1 rounded bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm">Kebebasan Berekspresi</span>
                                    <span class="px-2.5 py-1 rounded bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm">Transparansi Kebijakan</span>
                                    <span class="px-2.5 py-1 rounded bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm">Aspirasi Warga</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-surface-container-lowest rounded-2xl p-8 flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow group">
                            <div class="flex flex-col gap-space-md">
                                <div class="w-14 h-14 rounded-2xl bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                    <span class="material-symbols-outlined text-[30px]">balance</span>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span class="font-caption text-caption text-secondary font-semibold uppercase tracking-wider">Pilar 03</span>
                                    <h3 class="font-headline-lg text-headline-md text-on-surface font-bold">Perlindungan HAM</h3>
                                </div>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                    Mekanisme respon cepat terhadap dugaan pelanggaran hak asasi, pelindungan hukum untuk saksi dan korban, serta penegakan supremasi keadilan restoratif yang netral.
                                </p>
                            </div>
                            <div class="pt-6 mt-6 bg-surface-container-low -mx-8 -mb-8 px-8 pb-6 rounded-b-2xl flex flex-col gap-2">
                                <span class="font-caption text-caption font-semibold uppercase tracking-wider text-on-surface">Prinsip Pokok:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="px-2.5 py-1 rounded bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm">Perlindungan Whistleblower</span>
                                    <span class="px-2.5 py-1 rounded bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm">Bantuan Hukum</span>
                                    <span class="px-2.5 py-1 rounded bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm">Investigasi Terbuka</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- HOW IT WORKS SECTION -->
            <section class="w-full py-20 bg-surface-container-low" id="alur-pengaduan">
                <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col gap-14">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="flex flex-col gap-2 max-w-2xl">
                            <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-semibold">Alur Pengaduan Resmi</span>
                            <h2 class="font-headline-xl text-headline-xl-mobile lg:text-headline-xl text-on-surface font-bold">
                                Alur Mudah &amp; Transparan Melaporkan Pelanggaran
                            </h2>
                            <p class="font-body-md text-body-md text-on-surface-variant">
                                Setiap aduan diproses dengan standar integritas tinggi, menjamin pelapor tetap terlindungi di setiap fase pelacakan.
                            </p>
                        </div>
                    </div>

                    <div class="relative grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="relative bg-surface-container-lowest rounded-2xl p-8 flex flex-col justify-between shadow-sm">
                            <div class="flex flex-col gap-5">
                                <div class="flex items-center justify-between">
                                    <span class="font-display-lg text-headline-xl font-extrabold text-secondary opacity-90">01</span>
                                    <div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-on-surface">
                                        <span class="material-symbols-outlined text-[24px]">edit_document</span>
                                    </div>
                                </div>
                                <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Tulis Laporan &amp; Unggah Bukti</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                    Isi formulir pengaduan dengan rincian kronologi, lokasi, pihak terlapor, dan lampirkan bukti otentik seperti dokumen, foto, atau video.
                                </p>
                            </div>
                            <div class="pt-6 mt-6 flex items-center justify-between">
                                <span class="px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm font-semibold">
                                    Jalur Aman Warga
                                </span>
                                <span class="material-symbols-outlined text-outline-variant text-[20px]">enhanced_encryption</span>
                            </div>
                        </div>

                        <div class="relative bg-surface-container-lowest rounded-2xl p-8 flex flex-col justify-between shadow-sm">
                            <div class="flex flex-col gap-5">
                                <div class="flex items-center justify-between">
                                    <span class="font-display-lg text-headline-xl font-extrabold text-on-surface opacity-90">02</span>
                                    <div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-on-surface">
                                        <span class="material-symbols-outlined text-[24px]">policy</span>
                                    </div>
                                </div>
                                <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Verifikasi Independen</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                    Tim analis hukum independen memvalidasi kelayakan berkas, yurisdiksi HAM, dan keabsahan alat bukti dalam jangka waktu maksimal 1x24 jam kerja.
                                </p>
                            </div>
                            <div class="pt-6 mt-6 flex items-center justify-between">
                                <span class="px-3 py-1 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-semibold">
                                    Audit Standar Komnas
                                </span>
                                <span class="material-symbols-outlined text-outline-variant text-[20px]">fact_check</span>
                            </div>
                        </div>

                        <div class="relative bg-surface-container-lowest rounded-2xl p-8 flex flex-col justify-between shadow-sm">
                            <div class="flex flex-col gap-5">
                                <div class="flex items-center justify-between">
                                    <span class="font-display-lg text-headline-xl font-extrabold text-secondary opacity-90">03</span>
                                    <div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-on-surface">
                                        <span class="material-symbols-outlined text-[24px]">monitoring</span>
                                    </div>
                                </div>
                                <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Pantau Tindak Lanjut</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                    Dapatkan nomor tiket unik dan pantau perkembangan advokasi, mediasi, atau penerusan perkara ke instansi penegak hukum secara real-time.
                                </p>
                            </div>
                            <div class="pt-6 mt-6 flex items-center justify-between">
                                <span class="px-3 py-1 rounded-full bg-surface-variant text-on-tertiary-container font-label-sm text-label-sm font-semibold">
                                    Pelacakan Real-Time
                                </span>
                                <span class="material-symbols-outlined text-outline-variant text-[20px]">notifications_active</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA BAND & STATISTIK PUBLIK -->
            <section class="w-full py-20 bg-primary-container text-on-primary relative overflow-hidden" id="statistik-publik">
                <div class="absolute -top-24 right-10 w-96 h-96 bg-secondary-container/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-80 h-80 bg-surface-variant/10 rounded-full blur-2xl pointer-events-none"></div>
                <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10 flex flex-col gap-16">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-8 flex flex-col gap-space-sm">
                            <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary-fixed font-semibold">
                                Solidaritas &amp; Perlindungan Demokrasi
                            </span>
                            <h2 class="font-headline-xl text-headline-xl-mobile lg:text-headline-xl text-on-primary font-bold tracking-tight">
                                Setiap Suara Berharga, Setiap Hak Wajib Dilindungi.
                            </h2>
                            <p class="font-body-lg text-body-lg text-inverse-on-surface/80 max-w-2xl mt-1 leading-relaxed">
                                Jangan biarkan pelanggaran hak asasi terkubur dalam diam. Laporkan sekarang dengan rasa aman tanpa khawatir intimidasi hukum maupun sosial.
                            </p>
                        </div>
                        <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-space-md justify-center">
                            <a class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-xl bg-secondary-container hover:bg-secondary text-on-secondary font-headline-md text-body-md font-semibold shadow-lg hover:shadow-xl transition-all text-center" href="{{ route('reports.create') }}">
                                <span class="material-symbols-outlined text-[20px]">add_circle</span>
                                <span>Mulai Buat Pengaduan</span>
                            </a>
                            <a class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-surface-container-lowest/10 hover:bg-surface-container-lowest/20 text-on-primary font-label-md text-label-md backdrop-blur-md transition-all text-center" href="#alur-pengaduan">
                                <span class="material-symbols-outlined text-[20px]">policy</span>
                                <span>Pelajari Protokol Pengaduan</span>
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-10 border-t border-surface-tint/20">
                        <div class="flex items-center gap-4 p-5 rounded-xl bg-surface-container-lowest/5 backdrop-blur-sm">
                            <div class="w-12 h-12 rounded-xl bg-secondary-fixed/20 text-secondary-fixed flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[26px]">folder_open</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-headline-lg text-headline-lg font-bold text-on-primary">{{ $stats['total'] ?? 0 }}</span>
                                <span class="font-body-sm text-body-sm text-inverse-on-surface/70">Total Laporan Terdaftar</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-5 rounded-xl bg-surface-container-lowest/5 backdrop-blur-sm">
                            <div class="w-12 h-12 rounded-xl bg-tertiary-fixed/20 text-tertiary-fixed flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[26px]">sync</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-headline-lg text-headline-lg font-bold text-on-primary">{{ $stats['diproses'] ?? 0 }}</span>
                                <span class="font-body-sm text-body-sm text-inverse-on-surface/70">Laporan Sedang Diproses</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-5 rounded-xl bg-surface-container-lowest/5 backdrop-blur-sm">
                            <div class="w-12 h-12 rounded-xl bg-secondary-container/30 text-secondary-fixed flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[26px]">task_alt</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-headline-lg text-headline-lg font-bold text-on-primary">{{ $stats['selesai'] ?? 0 }}</span>
                                <span class="font-body-sm text-body-sm text-inverse-on-surface/70">Kasus Selesai Ditangani</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer class="w-full bg-surface-container-lowest shadow-[0_-1px_6px_rgba(11,28,48,0.03)] py-space-xl">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col md:flex-row items-center justify-between gap-space-lg">
            <div class="flex flex-col gap-space-xs text-center md:text-left">
                <p class="font-body-sm text-body-sm text-on-surface-variant">© 2026 LaporHAM — Kolaborasi Asta Cipta untuk Demokrasi &amp; Hak Asasi Manusia. Republik Indonesia.</p>
                <p class="font-caption text-caption text-on-surface-variant">Sistem Berlandaskan Prinsip Kerahasiaan, Pelindungan Saksi, dan Penegakan Keadilan Restoratif.</p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-space-lg">
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" href="{{ route('home') }}">Beranda</a>
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" href="{{ route('reports.create') }}">Buat Pengaduan</a>
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" href="{{ route('login') }}">Portal Masuk</a>
            </div>
        </div>
    </footer>
</body>
</html>