<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Detail Tiket #{{ $report->ticket_code }} — LaporHAM</title>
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
                        "on-surface": "#0b1c30",
                        "tertiary-fixed-dim": "#b4c5ff",
                        "on-tertiary-container": "#497cff",
                        "error-container": "#ffdad6",
                        "surface-container": "#e5eeff",
                        "surface-variant": "#d3e4fe",
                        "outline": "#76777d",
                        "surface-bright": "#f8f9ff",
                        "primary-container": "#131b2e",
                        "tertiary-fixed": "#dbe1ff",
                        "surface-container-low": "#eff4ff",
                        "surface": "#f8f9ff",
                        "on-error-container": "#93000a",
                        "on-primary": "#ffffff",
                        "on-secondary-container": "#fffbff",
                        "on-error": "#ffffff",
                        "on-secondary": "#ffffff",
                        "on-primary-fixed": "#131b2e",
                        "secondary-container": "#e02928",
                        "secondary-fixed-dim": "#ffb4ab",
                        "inverse-surface": "#213145",
                        "secondary": "#bb0112",
                        "on-tertiary-fixed": "#00174b",
                        "outline-variant": "#c6c6cd",
                        "primary-fixed-dim": "#bec6e0",
                        "inverse-primary": "#bec6e0",
                        "on-secondary-fixed": "#410002",
                        "on-tertiary": "#ffffff",
                        "surface-tint": "#565e74",
                        "tertiary-container": "#00174b",
                        "on-background": "#0b1c30",
                        "error": "#ba1a1a",
                        "primary": "#000000",
                        "on-tertiary-fixed-variant": "#003ea8",
                        "tertiary": "#000000",
                        "surface-container-high": "#dce9ff",
                        "primary-fixed": "#dae2fd",
                        "on-primary-fixed-variant": "#3f465c",
                        "background": "#f8f9ff",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-fixed-variant": "#93000b",
                        "surface-container-highest": "#d3e4fe",
                        "surface-dim": "#cbdbf5",
                        "on-surface-variant": "#45464d",
                        "on-primary-container": "#7c839b",
                        "secondary-fixed": "#ffdad6",
                        "inverse-on-surface": "#eaf1ff"
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    spacing: {
                        "space-sm": "0.5rem",
                        "gutter-mobile": "1rem",
                        "space-xs": "0.25rem",
                        "gutter": "1.5rem",
                        "margin": "2.5rem",
                        "space-lg": "1.5rem",
                        "space-md": "1rem",
                        "margin-mobile": "1rem",
                        "space-xl": "2.5rem"
                    },
                    fontFamily: {
                        "label-sm": ["Inter"],
                        "headline-xl-mobile": ["Plus Jakarta Sans"],
                        "body-md": ["Inter"],
                        "caption": ["Inter"],
                        "label-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "display-lg": ["Plus Jakarta Sans"],
                        "body-sm": ["Inter"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "display-lg-mobile": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"]
                    },
                    fontSize: {
                        "label-sm": ["0.75rem", { lineHeight: "1rem", letterSpacing: "0.02em", fontWeight: "600" }],
                        "headline-xl-mobile": ["1.75rem", { lineHeight: "2.25rem", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "body-md": ["1rem", { lineHeight: "1.5rem", letterSpacing: "0", fontWeight: "400" }],
                        "caption": ["0.75rem", { lineHeight: "1rem", letterSpacing: "0.01em", fontWeight: "400" }],
                        "label-md": ["0.875rem", { lineHeight: "1.25rem", letterSpacing: "0.01em", fontWeight: "600" }],
                        "body-lg": ["1.125rem", { lineHeight: "1.75rem", letterSpacing: "0", fontWeight: "400" }],
                        "display-lg": ["3.5rem", { lineHeight: "4rem", letterSpacing: "-0.025em", fontWeight: "800" }],
                        "body-sm": ["0.875rem", { lineHeight: "1.25rem", letterSpacing: "0.005em", fontWeight: "400" }],
                        "headline-lg": ["1.75rem", { lineHeight: "2.25rem", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "headline-md": ["1.25rem", { lineHeight: "1.75rem", letterSpacing: "-0.01em", fontWeight: "600" }],
                        "display-lg-mobile": ["2.25rem", { lineHeight: "2.75rem", letterSpacing: "-0.02em", fontWeight: "800" }],
                        "headline-xl": ["2.25rem", { lineHeight: "2.75rem", letterSpacing: "-0.02em", fontWeight: "700" }]
                    }
                }
            }
        };
    </script>
</head>
@php
    $statusBadges = [
        'pending' => ['label' => 'Menunggu Verifikasi', 'pill' => 'bg-secondary-fixed text-on-secondary-fixed-variant', 'dot' => 'bg-secondary'],
        'diproses' => ['label' => 'Sedang Diproses', 'pill' => 'bg-tertiary-fixed text-on-tertiary-fixed-variant', 'dot' => 'bg-on-tertiary-container'],
        'selesai' => ['label' => 'Selesai Ditangani', 'pill' => 'bg-primary-fixed text-on-primary-fixed-variant', 'dot' => 'bg-on-primary-fixed-variant'],
        'ditolak' => ['label' => 'Ditolak', 'pill' => 'bg-error-container text-on-error-container', 'dot' => 'bg-error'],
    ];
    $currentBadge = $statusBadges[$report->status] ?? ['label' => ucfirst($report->status), 'pill' => 'bg-surface-container text-on-surface', 'dot' => 'bg-outline'];
@endphp
<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen">
    <header class="fixed top-0 left-0 w-full z-50 bg-primary-container text-on-primary shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
        <div class="h-20 max-w-7xl mx-auto px-gutter flex items-center justify-between gap-gutter">
            <a href="{{ route('home') }}" class="flex items-center gap-space-md">
                <div class="w-10 h-10 rounded-lg bg-surface-container-lowest text-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]">balance</span>
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center gap-space-xs">
                        <span class="font-headline-md text-headline-md tracking-tight text-on-primary">LaporHAM</span>
                        <span class="px-space-xs py-0.5 rounded bg-secondary text-on-secondary font-label-sm text-label-sm uppercase">Asta Cipta</span>
                    </div>
                    <span class="font-caption text-caption text-primary-fixed-dim hidden sm:inline-block">Portal Perlindungan HAM &amp; Aspirasi Demokrasi</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-space-xs">
                <a class="px-space-md py-space-sm rounded-lg font-label-md text-label-md text-primary-fixed-dim hover:bg-inverse-surface hover:text-on-primary transition-colors" href="{{ route('reports.index') }}">Laporan Saya</a>
                <a class="px-space-md py-space-sm rounded-lg font-label-md text-label-md text-primary-fixed-dim hover:bg-inverse-surface hover:text-on-primary transition-colors" href="{{ route('reports.create') }}">Buat Pengaduan</a>
                @if(Auth::user()->isAdmin())
                    <a class="px-space-md py-space-sm rounded-lg font-label-md text-label-md text-primary-fixed-dim hover:bg-inverse-surface hover:text-on-primary transition-colors" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @endif
            </nav>

            <div class="flex items-center gap-space-md shrink-0">
                <div class="hidden md:flex flex-col items-end">
                    <span class="font-label-md text-label-md text-on-primary leading-tight">{{ Auth::user()->name }}</span>
                    <span class="font-caption text-caption text-tertiary-fixed-dim flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">verified_user</span>
                        {{ ucfirst(Auth::user()->role) }} Terdaftar
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-space-md py-space-sm rounded-lg bg-inverse-surface hover:bg-secondary text-on-primary font-label-sm text-label-sm transition-colors flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="w-full pt-20 bg-surface min-h-[calc(100vh-160px)]">
        <div class="flex flex-col w-full">
            <!-- Top Constitutional & Trust Strip -->
            <section class="w-full bg-surface-container-low py-space-sm px-gutter">
                <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-start md:items-center justify-between gap-space-xs text-on-surface-variant font-caption text-caption">
                    <div class="flex items-center gap-space-sm">
                        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface">
                            <span class="material-symbols-outlined text-[16px] text-tertiary-container">verified</span>
                            Lembaga Pengawas Terakreditasi
                        </span>
                        <span class="text-outline-variant">•</span>
                        <span>Komnas HAM &amp; Lembaga Perlindungan Saksi dan Korban (LPSK)</span>
                    </div>
                    <div class="flex items-center gap-space-md">
                        <span class="inline-flex items-center gap-1 bg-surface-container-lowest px-space-xs py-0.5 rounded text-on-surface-variant shadow-sm">
                            <span class="material-symbols-outlined text-[14px] text-secondary">security</span>
                            Rekam Berkas Pengaduan Resmi
                        </span>
                    </div>
                </div>
            </section>

            <!-- Breadcrumb & Control Action Bar -->
            <section class="w-full bg-surface-container-lowest shadow-sm py-space-md px-gutter">
                <div class="max-w-7xl mx-auto flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
                    <div class="flex flex-col gap-space-xs">
                        <div class="flex items-center gap-space-xs font-caption text-caption text-on-surface-variant flex-wrap">
                            <a class="inline-flex items-center gap-1 text-on-surface font-label-md text-label-md hover:text-secondary transition-colors" href="{{ route('reports.index') }}">
                                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                                Kembali ke Laporan Saya
                            </a>
                            <span class="text-outline-variant">/</span>
                            <span>Laporan Saya</span>
                            <span class="text-outline-variant">/</span>
                            <span class="text-on-surface font-medium">Detail Tiket #{{ $report->ticket_code }}</span>
                        </div>

                        <div class="flex items-center gap-space-sm flex-wrap">
                            <span class="font-display-lg text-headline-md font-bold tracking-tight text-on-surface">
                                Tiket Pengaduan Warga
                            </span>
                            <div class="inline-flex items-center gap-1.5 bg-surface-container px-space-sm py-1 rounded font-mono font-semibold text-on-surface text-body-sm shadow-sm" id="ticket-id-tag">
                                <span class="text-secondary select-none">#</span>
                                <span id="ticket-code">{{ $report->ticket_code }}</span>
                                <button class="text-on-surface-variant hover:text-on-surface p-0.5 ml-1 transition-colors" onclick="navigator.clipboard.writeText('{{ $report->ticket_code }}');" title="Salin Nomor Tiket" type="button">
                                    <span class="material-symbols-outlined text-[16px]">content_copy</span>
                                </button>
                            </div>
                            <div class="inline-flex items-center gap-2 px-space-sm py-1 rounded-full {{ $currentBadge['pill'] }} text-label-sm font-label-sm shadow-sm">
                                <span class="relative flex h-2 w-2">
                                    <span class="relative inline-flex rounded-full h-2 w-2 {{ $currentBadge['dot'] }}"></span>
                                </span>
                                <span>{{ $currentBadge['label'] }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-space-sm flex-wrap shrink-0">
                        <button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md shadow-sm transition-all" onclick="window.print()" type="button">
                            <span class="material-symbols-outlined text-[18px]">print</span>
                            Cetak Salinan Bukti
                        </button>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-primary-container hover:bg-inverse-surface text-on-primary font-label-md text-label-md shadow-sm transition-all">
                                <span class="material-symbols-outlined text-[18px]">fact_check</span>
                                Panel Verifikator
                            </a>
                        @endif
                    </div>
                </div>
            </section>

            @if(session('success'))
                <div class="max-w-7xl mx-auto w-full px-gutter pt-space-lg">
                    <div class="p-space-md rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center gap-space-sm shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        <span class="font-body-sm text-body-sm font-semibold">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Main Content Grid Layout (fixed inner wrapper: div instead of nested main) -->
            <div class="w-full py-space-xl px-gutter">
                <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
                    <!-- Left Column (8 of 12 cols) -->
                    <div class="lg:col-span-8 flex flex-col gap-space-lg">
                        <div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg md:p-space-xl flex flex-col gap-space-lg">
                            <div class="flex flex-col gap-space-sm">
                                <div class="flex flex-wrap items-center gap-space-xs">
                                    <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded bg-surface-container text-on-surface font-label-sm text-label-sm uppercase tracking-wider">
                                        <span class="material-symbols-outlined text-[16px] text-secondary">gavel</span>
                                        {{ $report->category }}
                                    </span>
                                    <span class="px-space-xs py-0.5 rounded bg-surface-container-high text-on-surface-variant font-caption text-caption">
                                        ID Laporan: #{{ $report->id }}
                                    </span>
                                </div>

                                <h1 class="font-headline-xl text-headline-xl text-on-surface font-bold tracking-tight">
                                    {{ $report->title }}
                                </h1>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-sm pt-space-xs">
                                    <div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-1">
                                        <span class="flex items-center gap-1 text-on-surface-variant font-caption text-caption">
                                            <span class="material-symbols-outlined text-[16px] text-outline">calendar_today</span>
                                            Tanggal Peristiwa
                                        </span>
                                        <span class="font-label-md text-label-md text-on-surface font-semibold">
                                            {{ $report->incident_date?->translatedFormat('d M Y') ?? $report->incident_date }}
                                        </span>
                                    </div>
                                    <div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-1">
                                        <span class="flex items-center gap-1 text-on-surface-variant font-caption text-caption">
                                            <span class="material-symbols-outlined text-[16px] text-outline">pin_drop</span>
                                            Lokasi Insiden
                                        </span>
                                        <span class="font-label-md text-label-md text-on-surface font-semibold" title="{{ $report->incident_location }}">
                                            {{ $report->incident_location }}
                                        </span>
                                    </div>
                                    <div class="bg-surface-container-low p-space-sm rounded-lg flex flex-col gap-1">
                                        <span class="flex items-center gap-1 text-on-surface-variant font-caption text-caption">
                                            <span class="material-symbols-outlined text-[16px] text-outline">schedule</span>
                                            Waktu Pelaporan
                                        </span>
                                        <span class="font-label-md text-label-md text-on-surface font-semibold">
                                            {{ $report->created_at?->translatedFormat('d M Y, H:i') }} WIB
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="h-1 w-full bg-surface-container-low rounded-full overflow-hidden">
                                <div class="h-full bg-secondary w-1/3 rounded-full"></div>
                            </div>

                            <!-- Chronological Narrative (Intentionally unescaped in v1 for Stored XSS testing) -->
                            <div class="flex flex-col gap-space-sm">
                                <div class="flex items-center justify-between">
                                    <h2 class="font-headline-md text-headline-md text-on-surface font-semibold flex items-center gap-2">
                                        <span class="material-symbols-outlined text-secondary">description</span>
                                        Kronologi Lengkap Kejadian
                                    </h2>
                                    <span class="font-caption text-caption text-on-surface-variant bg-surface-container px-space-xs py-0.5 rounded">
                                        Catatan Pelapor
                                    </span>
                                </div>
                                <div class="bg-surface-container-lowest p-space-md rounded-lg border border-surface-container font-body-md text-body-md text-on-surface-variant leading-relaxed whitespace-pre-line">
                                    {!! $report->description !!}
                                </div>
                            </div>

                            <!-- Evidence Attachment Section -->
                            <div class="flex flex-col gap-space-md">
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <h3 class="font-headline-md text-headline-md text-on-surface font-semibold flex items-center gap-2">
                                        <span class="material-symbols-outlined text-secondary">folder_special</span>
                                        Lampiran Dokumen &amp; Bukti Pendukung
                                    </h3>
                                </div>

                                @if($report->evidence_path)
                                    <div class="bg-surface-container-low rounded-xl p-space-md flex flex-col sm:flex-row sm:items-center justify-between gap-space-md shadow-sm">
                                        <div class="flex items-center gap-space-sm min-w-0">
                                            <div class="w-12 h-12 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0 shadow-sm">
                                                <span class="material-symbols-outlined text-[24px]">attach_file</span>
                                            </div>
                                            <div class="flex flex-col min-w-0">
                                                <span class="font-label-md text-label-md text-on-surface font-semibold truncate">
                                                    {{ basename($report->evidence_path) }}
                                                </span>
                                                <span class="font-caption text-caption text-on-surface-variant">
                                                    Path: {{ $report->evidence_path }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-space-sm shrink-0">
                                            <a href="{{ route('reports.evidence', $report->id) }}" class="inline-flex items-center gap-1.5 px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm hover:bg-inverse-surface transition-colors">
                                                <span class="material-symbols-outlined text-[16px]">download</span>
                                                <span>Unduh Bukti</span>
                                            </a>
                                            <a href="{{ asset($report->evidence_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm hover:bg-surface-container transition-colors">
                                                <span class="material-symbols-outlined text-[16px]">visibility</span>
                                                <span>Buka Langsung</span>
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-surface-container-low rounded-xl p-space-md flex items-center gap-space-sm text-on-surface-variant">
                                        <span class="material-symbols-outlined text-[20px]">folder_off</span>
                                        <span class="font-body-sm text-body-sm">Tidak ada berkas bukti lampiran pada laporan ini.</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right Column (4 of 12 cols): Identity & Timeline -->
                    <div class="lg:col-span-4 flex flex-col gap-space-lg">
                        <!-- Card 1: Reporter Identity Card (Plaintext in v1 for A01/A04 testing) -->
                        <div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-on-surface">
                                        <span class="material-symbols-outlined text-[18px]">verified_user</span>
                                    </span>
                                    <h3 class="font-headline-md text-headline-md text-on-surface font-semibold">
                                        Identitas Pelapor
                                    </h3>
                                </div>
                                <span class="font-label-sm text-label-sm px-space-xs py-0.5 rounded bg-surface-container-low text-secondary font-semibold">
                                    Data Terdaftar
                                </span>
                            </div>

                            <div class="flex flex-col gap-space-sm text-body-sm divide-y divide-surface-container-low">
                                <div class="flex flex-col gap-0.5 pt-space-xs first:pt-0">
                                    <span class="font-caption text-caption text-outline">Nama Pelapor</span>
                                    <span class="font-semibold text-on-surface">{{ $report->user->name ?? 'Warga Pelapor' }}</span>
                                </div>
                                <div class="flex flex-col gap-0.5 pt-space-xs">
                                    <span class="font-caption text-caption text-outline">Nomor Induk Kependudukan (NIK)</span>
                                    <span class="font-mono font-semibold text-on-surface">{{ $report->reporter_nik }}</span>
                                </div>
                                <div class="flex flex-col gap-0.5 pt-space-xs">
                                    <span class="font-caption text-caption text-outline">Nomor Telepon / WhatsApp</span>
                                    <span class="font-mono font-semibold text-on-surface">{{ $report->reporter_phone }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Investigation Timeline -->
                        <div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
                            <div class="flex items-center justify-between">
                                <h3 class="font-headline-md text-headline-md text-on-surface font-semibold flex items-center gap-2">
                                    <span class="material-symbols-outlined text-secondary">timeline</span>
                                    Riwayat Penanganan Kasus
                                </h3>
                                <span class="font-caption text-caption text-outline">{{ $report->histories->count() }} Entri</span>
                            </div>

                            <div class="relative pl-6 space-y-space-lg before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-[2px] before:bg-surface-container">
                                @forelse($report->histories->sortByDesc('created_at') as $history)
                                    <div class="relative flex flex-col gap-1">
                                        <div class="absolute -left-6 top-1 w-6 h-6 rounded-full bg-surface-container-lowest flex items-center justify-center">
                                            @if($loop->first)
                                                <span class="relative flex h-3 w-3">
                                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
                                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-secondary"></span>
                                                </span>
                                            @else
                                                <span class="w-3.5 h-3.5 rounded-full bg-on-tertiary-container flex items-center justify-center text-on-primary">
                                                    <span class="material-symbols-outlined text-[10px]">check</span>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-label-md text-label-md {{ $loop->first ? 'text-secondary font-bold' : 'text-on-surface font-semibold' }}">
                                                {{ ucfirst($history->status) }}
                                            </span>
                                            <span class="font-caption text-caption text-on-surface-variant font-mono">
                                                {{ $history->created_at?->translatedFormat('d M, H:i') }}
                                            </span>
                                        </div>
                                        <p class="font-body-sm text-body-sm text-on-surface leading-normal">
                                            {{ $history->admin_note }}
                                        </p>
                                        @if($history->admin)
                                            <div class="mt-1 bg-surface-container-low p-space-xs rounded font-caption text-caption text-on-surface-variant flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[14px]">account_circle</span>
                                                <span>Verifikator: {{ $history->admin->name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada riwayat pembaruan.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Card 3: 24/7 Support Hotline -->
                        <div class="bg-primary-container text-on-primary rounded-xl shadow-lg p-space-lg flex flex-col gap-space-md">
                            <div class="flex items-center gap-space-sm">
                                <div class="w-10 h-10 rounded-lg bg-secondary text-on-secondary flex items-center justify-center shrink-0 shadow-md">
                                    <span class="material-symbols-outlined text-[22px]">support_agent</span>
                                </div>
                                <div class="flex flex-col">
                                    <h4 class="font-headline-md text-label-md text-on-primary font-bold">Siaga Perlindungan Saksi</h4>
                                    <span class="font-caption text-caption text-tertiary-fixed-dim">Respons Cepat LPSK &amp; Komnas HAM</span>
                                </div>
                            </div>
                            <p class="font-body-sm text-body-sm text-primary-fixed-dim leading-relaxed">
                                Menghadapi intimidasi fisik atau tekanan akibat pengaduan ini? Segera hubungi hotline siaga untuk pendampingan hukum darurat.
                            </p>
                            <a class="w-full bg-secondary hover:bg-on-secondary-fixed-variant text-on-secondary font-label-md text-label-md py-space-sm px-space-md rounded-lg flex items-center justify-center gap-2 shadow-sm transition-colors" href="tel:148">
                                <span class="material-symbols-outlined text-[18px]">call</span>
                                Hotline 24 Jam: 148
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="w-full bg-surface-container-low text-on-surface-variant">
        <div class="max-w-7xl mx-auto px-gutter py-space-xl">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-space-sm font-caption text-caption text-outline">
                <p>© 2026 LaporHAM. Seluruh hak cipta dilindungi undang-undang.</p>
                <p class="flex items-center gap-space-xs"><span class="material-symbols-outlined text-[16px]">shield</span>Implementasi Asta Cipta — Penguatan Hak Asasi &amp; Hukum Berkeadilan</p>
            </div>
        </div>
    </footer>
</body>
</html>