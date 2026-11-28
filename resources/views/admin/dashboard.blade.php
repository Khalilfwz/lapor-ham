<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>LaporHAM Admin — Manajemen &amp; Verifikasi Pengaduan</title>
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
                        "surface-variant": "#d3e4fe",
                        "surface-container-highest": "#d3e4fe",
                        "on-secondary-fixed-variant": "#93000b",
                        "secondary-fixed-dim": "#ffb4ab",
                        "surface-container": "#e5eeff",
                        "error-container": "#ffdad6",
                        "primary": "#000000",
                        "inverse-surface": "#213145",
                        "primary-container": "#131b2e",
                        "primary-fixed": "#dae2fd",
                        "on-secondary-container": "#fffbff",
                        "background": "#f8f9ff",
                        "outline": "#76777d",
                        "surface-container-lowest": "#ffffff",
                        "tertiary": "#000000",
                        "surface-tint": "#565e74",
                        "primary-fixed-dim": "#bec6e0",
                        "inverse-primary": "#bec6e0",
                        "outline-variant": "#c6c6cd",
                        "surface-container-high": "#dce9ff",
                        "on-primary-container": "#7c839b",
                        "surface-bright": "#f8f9ff",
                        "secondary-container": "#e02928",
                        "tertiary-fixed-dim": "#b4c5ff",
                        "secondary-fixed": "#ffdad6",
                        "on-error-container": "#93000a",
                        "on-tertiary-container": "#497cff",
                        "on-tertiary-fixed": "#00174b",
                        "on-secondary": "#ffffff",
                        "on-secondary-fixed": "#410002",
                        "on-error": "#ffffff",
                        "secondary": "#bb0112",
                        "on-surface-variant": "#45464d",
                        "error": "#ba1a1a",
                        "on-primary-fixed-variant": "#3f465c",
                        "on-background": "#0b1c30",
                        "surface": "#f8f9ff",
                        "on-tertiary": "#ffffff",
                        "on-surface": "#0b1c30",
                        "inverse-on-surface": "#eaf1ff",
                        "tertiary-container": "#00174b",
                        "surface-dim": "#cbdbf5",
                        "tertiary-fixed": "#dbe1ff",
                        "on-primary-fixed": "#131b2e",
                        "surface-container-low": "#eff4ff",
                        "on-tertiary-fixed-variant": "#003ea8",
                        "on-primary": "#ffffff"
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    spacing: {
                        "gutter-mobile": "1rem",
                        "margin": "2.5rem",
                        "space-xs": "0.25rem",
                        "space-xl": "2.5rem",
                        "space-sm": "0.5rem",
                        "margin-mobile": "1rem",
                        "space-lg": "1.5rem",
                        "space-md": "1rem",
                        "gutter": "1.5rem"
                    },
                    fontFamily: {
                        "caption": ["Inter"],
                        "body-md": ["Inter"],
                        "label-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "display-lg": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "body-sm": ["Inter"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "headline-xl-mobile": ["Plus Jakarta Sans"],
                        "display-lg-mobile": ["Plus Jakarta Sans"]
                    },
                    fontSize: {
                        "caption": ["0.75rem", { lineHeight: "1rem", letterSpacing: "0.01em", fontWeight: "400" }],
                        "body-md": ["1rem", { lineHeight: "1.5rem", letterSpacing: "0", fontWeight: "400" }],
                        "label-md": ["0.875rem", { lineHeight: "1.25rem", letterSpacing: "0.01em", fontWeight: "600" }],
                        "label-sm": ["0.75rem", { lineHeight: "1rem", letterSpacing: "0.02em", fontWeight: "600" }],
                        "headline-lg": ["1.75rem", { lineHeight: "2.25rem", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "display-lg": ["3.5rem", { lineHeight: "4rem", letterSpacing: "-0.025em", fontWeight: "800" }],
                        "body-lg": ["1.125rem", { lineHeight: "1.75rem", letterSpacing: "0", fontWeight: "400" }],
                        "headline-xl": ["2.25rem", { lineHeight: "2.75rem", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "body-sm": ["0.875rem", { lineHeight: "1.25rem", letterSpacing: "0.005em", fontWeight: "400" }],
                        "headline-md": ["1.25rem", { lineHeight: "1.75rem", letterSpacing: "-0.01em", fontWeight: "600" }],
                        "headline-xl-mobile": ["1.75rem", { lineHeight: "2.25rem", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "display-lg-mobile": ["2.25rem", { lineHeight: "2.75rem", letterSpacing: "-0.02em", fontWeight: "800" }]
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-surface font-body-md text-on-surface">
    <aside class="fixed left-0 top-0 h-full w-60 bg-primary-container text-on-primary z-50 flex flex-col justify-between py-space-lg px-space-md">
        <div class="flex flex-col gap-space-xl">
            <a href="{{ route('home') }}" class="flex items-center gap-space-sm px-space-sm">
                <div class="w-9 h-9 rounded-lg bg-inverse-surface flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-on-primary text-[20px]">balance</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline-md text-headline-md text-on-primary leading-tight">LaporHAM Admin</span>
                    <span class="font-label-sm text-label-sm text-on-primary-container tracking-wide">Asta Cipta</span>
                </div>
            </a>

            <nav class="flex flex-col gap-space-xs">
                <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg bg-inverse-surface text-on-primary font-label-md text-body-sm transition-colors" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined text-[20px]">fact_check</span>
                    <span>Dashboard &amp; Laporan</span>
                </a>
                <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-body-sm text-body-sm text-on-primary-container hover:bg-inverse-surface hover:text-on-primary transition-colors" href="{{ route('admin.security-logs') }}">
                    <span class="material-symbols-outlined text-[20px]">security</span>
                    <span>Log Aktivitas Keamanan</span>
                </a>
                <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-body-sm text-body-sm text-on-primary-container hover:bg-inverse-surface hover:text-on-primary transition-colors" href="{{ route('reports.index') }}">
                    <span class="material-symbols-outlined text-[20px]">folder_shared</span>
                    <span>Portal Warga</span>
                </a>
            </nav>
        </div>

        <div class="flex flex-col gap-space-md">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-body-sm text-body-sm text-on-primary-container hover:bg-inverse-surface hover:text-on-primary transition-colors">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
            <div class="flex items-center gap-space-sm px-space-sm py-space-sm rounded-lg bg-inverse-surface/60">
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">verified_user</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-label-sm text-label-sm text-on-primary truncate">{{ Auth::user()->name }}</span>
                    <span class="font-caption text-caption text-on-primary-container truncate">Role: {{ Auth::user()->role }}</span>
                </div>
            </div>
        </div>
    </aside>

    <div class="pl-60">
        <header class="fixed top-0 left-60 right-0 h-16 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-8">
            <h1 class="font-headline-md text-headline-md text-on-surface">Manajemen &amp; Verifikasi Pengaduan</h1>
            <div class="flex items-center gap-space-md">
                <span class="font-body-sm text-body-sm text-on-surface-variant">{{ now()->translatedFormat('l, d F Y') }}</span>
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </div>
            </div>
        </header>

        <main class="relative pt-16 bg-surface min-h-screen w-full px-8">
            <div class="flex flex-col w-full gap-space-lg py-space-lg">
                @if(session('success'))
                    <div class="p-space-md rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center gap-space-sm shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        <span class="font-body-sm text-body-sm font-semibold">{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-space-md rounded-xl bg-error-container text-on-error-container flex items-start gap-space-sm shadow-sm">
                        <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5">error</span>
                        <ul class="list-disc list-inside font-body-sm text-body-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- KPI Summary Row -->
                <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-lg">
                    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-label-md text-on-surface-variant">Total Pengaduan</span>
                            <div class="w-10 h-10 rounded-lg bg-surface-container-low flex items-center justify-center text-on-surface">
                                <span class="material-symbols-outlined text-[20px]">folder_open</span>
                            </div>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <span class="font-headline-xl text-headline-xl text-on-surface tabular-nums">{{ $stats['total'] }}</span>
                            <span class="font-caption text-caption text-on-surface-variant">Seluruh Kasus</span>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-label-md text-on-surface-variant">Menunggu Verifikasi</span>
                            <div class="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed-variant">
                                <span class="material-symbols-outlined text-[20px]">schedule</span>
                            </div>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <span class="font-headline-xl text-headline-xl text-on-surface tabular-nums">{{ $stats['pending'] }}</span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                Perlu Tinjauan
                            </span>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-label-md text-on-surface-variant">Sedang Diproses</span>
                            <div class="w-10 h-10 rounded-lg bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed-variant">
                                <span class="material-symbols-outlined text-[20px]">sync</span>
                            </div>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <span class="font-headline-xl text-headline-xl text-on-surface tabular-nums">{{ $stats['diproses'] }}</span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed-variant font-label-sm text-label-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-on-tertiary-fixed-variant"></span>
                                Investigasi
                            </span>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between gap-space-md hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-label-md text-on-surface-variant">Selesai Ditangani</span>
                            <div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-on-primary-fixed-variant">
                                <span class="material-symbols-outlined text-[20px]">verified</span>
                            </div>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <span class="font-headline-xl text-headline-xl text-on-surface tabular-nums">{{ $stats['selesai'] }}</span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-on-primary-fixed-variant"></span>
                                Terselesaikan
                            </span>
                        </div>
                    </div>
                </section>

                <!-- Main Workspace: Data Table + Quick Verification -->
                <div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg items-start">
                    <!-- Filter & Data Table Card -->
                    <section class="xl:col-span-8 bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
                        <form action="{{ route('admin.dashboard') }}" method="GET" class="p-space-lg bg-surface-container-lowest flex flex-col md:flex-row md:items-center justify-between gap-space-md">
                            <div class="relative flex-1 min-w-0">
                                <span class="material-symbols-outlined text-[18px] text-outline absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                                <input name="q" value="{{ request('q') }}" class="w-full pl-9 pr-3 py-2 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container transition-colors" id="searchInput" placeholder="Cari kode tiket atau judul..." type="text" />
                            </div>
                            <div class="flex flex-wrap items-center gap-space-sm">
                                <select name="status" class="px-3 py-2 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:bg-surface-container transition-colors cursor-pointer" id="statusFilter">
                                    <option value="all" @selected(request('status') === 'all' || !request('status'))>Semua Status</option>
                                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                                    <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                                    <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                                </select>
                                <select name="category" class="px-3 py-2 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:bg-surface-container transition-colors cursor-pointer" id="categoryFilter">
                                    <option value="all" @selected(request('category') === 'all' || !request('category'))>Semua Kategori</option>
                                    <option value="Kebebasan Berpendapat & Berkumpul" @selected(request('category') === 'Kebebasan Berpendapat & Berkumpul')>Kebebasan Berpendapat &amp; Berkumpul</option>
                                    <option value="Hak atas Rasa Aman & Tempat Tinggal" @selected(request('category') === 'Hak atas Rasa Aman & Tempat Tinggal')>Hak atas Rasa Aman &amp; Tempat Tinggal</option>
                                    <option value="Diskriminasi & Intoleransi" @selected(request('category') === 'Diskriminasi & Intoleransi')>Diskriminasi &amp; Intoleransi</option>
                                    <option value="Penyalahgunaan Wewenang" @selected(request('category') === 'Penyalahgunaan Wewenang')>Penyalahgunaan Wewenang</option>
                                    <option value="Hak Sipil & Politik" @selected(request('category') === 'Hak Sipil & Politik')>Hak Sipil &amp; Politik</option>
                                </select>
                                <button type="submit" class="px-3 py-2 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm hover:bg-inverse-surface transition-colors">
                                    Filter
                                </button>
                            </div>
                        </form>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-surface-container-low text-on-surface-variant">
                                        <th class="py-3 px-space-lg font-label-sm text-label-sm uppercase tracking-wider">Kode Tiket</th>
                                        <th class="py-3 px-space-md font-label-sm text-label-sm uppercase tracking-wider">Tanggal</th>
                                        <th class="py-3 px-space-md font-label-sm text-label-sm uppercase tracking-wider">Pelapor</th>
                                        <th class="py-3 px-space-md font-label-sm text-label-sm uppercase tracking-wider">Judul &amp; Kategori</th>
                                        <th class="py-3 px-space-md font-label-sm text-label-sm uppercase tracking-wider">Status</th>
                                        <th class="py-3 px-space-lg font-label-sm text-label-sm uppercase tracking-wider text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-surface-container-lowest divide-y divide-surface-container-low" id="reportTableBody">
                                    @forelse($reports as $report)
                                        @php
                                            $badgeMap = [
                                                'pending' => ['label' => 'Pending', 'icon' => 'schedule', 'class' => 'bg-secondary-fixed text-on-secondary-fixed-variant'],
                                                'diproses' => ['label' => 'Diproses', 'icon' => 'sync', 'class' => 'bg-tertiary-fixed text-on-tertiary-fixed-variant'],
                                                'selesai' => ['label' => 'Selesai', 'icon' => 'check_circle', 'class' => 'bg-primary-fixed text-on-primary-fixed-variant'],
                                                'ditolak' => ['label' => 'Ditolak', 'icon' => 'cancel', 'class' => 'bg-error-container text-on-error-container'],
                                            ];
                                            $badge = $badgeMap[$report->status] ?? ['label' => ucfirst($report->status), 'icon' => 'info', 'class' => 'bg-surface-container text-on-surface'];
                                        @endphp
                                        <tr
                                            class="hover:bg-surface-container-low/60 transition-colors"
                                            data-category="{{ $report->category }}"
                                            data-status="{{ $report->status }}"
                                            data-ticket="{{ $report->ticket_code }}"
                                            data-title="{{ $report->title }}"
                                        >
                                            <td class="py-4 px-space-lg font-label-md text-label-md text-on-surface tabular-nums whitespace-nowrap">
                                                <a href="{{ route('reports.show', $report->id) }}" class="hover:text-secondary hover:underline">
                                                    #{{ $report->ticket_code }}
                                                </a>
                                            </td>
                                            <td class="py-4 px-space-md font-body-sm text-body-sm text-on-surface-variant whitespace-nowrap">
                                                {{ $report->created_at?->translatedFormat('d M Y') }}
                                            </td>
                                            <td class="py-4 px-space-md whitespace-nowrap">
                                                <div class="flex items-center gap-2">
                                                    <span class="material-symbols-outlined text-[16px] text-outline">person</span>
                                                    <span class="font-body-sm text-body-sm text-on-surface">{{ $report->user->name ?? 'Warga' }}</span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-space-md max-w-xs">
                                                <p class="font-label-md text-label-md text-on-surface truncate">{{ $report->title }}</p>
                                                <p class="font-caption text-caption text-on-surface-variant truncate">{{ $report->category }}</p>
                                            </td>
                                            <td class="py-4 px-space-md whitespace-nowrap">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-sm text-label-sm {{ $badge['class'] }}">
                                                    <span class="material-symbols-outlined text-[14px]">{{ $badge['icon'] }}</span>
                                                    {{ $badge['label'] }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-space-lg text-right whitespace-nowrap">
                                                <button
                                                    class="px-3 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm hover:bg-inverse-surface transition-colors"
                                                    onclick="selectTicket({{ $report->id }}, @js($report->ticket_code), @js($report->status), @js($report->title))"
                                                    type="button"
                                                >
                                                    Tinjau &amp; Verifikasi
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="py-10 px-space-lg text-center font-body-sm text-body-sm text-on-surface-variant">
                                                Belum ada laporan pengaduan yang sesuai dengan filter.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <!-- Quick Verification Form -->
                    @php
                        $firstReport = $reports->first();
                    @endphp
                    <aside class="xl:col-span-4 bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-lg">
                        <div class="flex items-start justify-between gap-space-sm">
                            <div class="flex flex-col gap-1 min-w-0">
                                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tindakan Verifikator</span>
                                <h2 class="font-headline-md text-headline-md text-on-surface" id="previewTitle">
                                    {{ $firstReport ? 'Pratinjau Verifikasi Cepat — #' . $firstReport->ticket_code : 'Pilih Laporan untuk Diverifikasi' }}
                                </h2>
                            </div>
                            <span class="material-symbols-outlined text-on-surface-variant text-[22px] shrink-0">fact_check</span>
                        </div>

                        <div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-1">
                            <span class="font-label-sm text-label-sm text-on-surface-variant">Ringkasan Kasus</span>
                            <p class="font-body-sm text-body-sm text-on-surface" id="previewSummary">
                                {{ $firstReport ? $firstReport->title : 'Klik tombol "Tinjau & Verifikasi" pada salah satu baris laporan di sebelah kiri.' }}
                            </p>
                        </div>

                        <form
                            action="{{ $firstReport ? '/admin/laporan/' . $firstReport->id : '#' }}"
                            method="POST"
                            class="flex flex-col gap-space-md"
                            id="verificationForm"
                        >
                            @csrf
                            @method('PATCH')

                            <div class="flex flex-col gap-space-xs">
                                <label class="font-label-md text-label-md text-on-surface" for="statusSelect">Status Laporan</label>
                                <select name="statusSelect" class="w-full px-3 py-2.5 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:bg-surface-container transition-colors cursor-pointer" id="statusSelect" required>
                                    <option value="pending" @selected(($firstReport?->status ?? '') === 'pending')>Pending</option>
                                    <option value="diproses" @selected(($firstReport?->status ?? '') === 'diproses')>Diproses</option>
                                    <option value="selesai" @selected(($firstReport?->status ?? '') === 'selesai')>Selesai</option>
                                    <option value="ditolak" @selected(($firstReport?->status ?? '') === 'ditolak')>Ditolak</option>
                                </select>
                            </div>

                            <div class="flex flex-col gap-space-xs">
                                <label class="font-label-md text-label-md text-on-surface" for="followUpNotes">Catatan Tindak Lanjut</label>
                                <textarea name="followUpNotes" class="w-full px-3 py-2.5 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container transition-colors resize-none" id="followUpNotes" placeholder="Tuliskan hasil verifikasi berkas, rekomendasi investigasi, atau alasan penolakan..." rows="4" required></textarea>
                            </div>

                            <button
                                id="saveStatusBtn"
                                class="w-full py-2.5 px-4 rounded-lg bg-secondary-container text-on-secondary-container font-label-md text-label-md hover:bg-secondary transition-colors flex items-center justify-center gap-2 shadow-sm disabled:opacity-50"
                                type="submit"
                                {{ $firstReport ? '' : 'disabled' }}
                            >
                                <span class="material-symbols-outlined text-[18px]">save</span>
                                <span>Simpan Perubahan Status</span>
                            </button>
                        </form>
                    </aside>
                </div>
            </div>
        </main>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const categoryFilter = document.getElementById('categoryFilter');
        const tableRows = document.querySelectorAll('#reportTableBody tr[data-ticket]');

        function filterTable() {
            const query = searchInput.value.toLowerCase();
            const status = statusFilter.value;
            const category = categoryFilter.value;

            tableRows.forEach(row => {
                const ticket = row.dataset.ticket.toLowerCase();
                const title = row.dataset.title.toLowerCase();
                const rowStatus = row.dataset.status;
                const rowCategory = row.dataset.category;

                const matchesSearch = ticket.includes(query) || title.includes(query);
                const matchesStatus = !status || status === 'all' || rowStatus === status;
                const matchesCategory = !category || category === 'all' || rowCategory === category;

                row.style.display = (matchesSearch && matchesStatus && matchesCategory) ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterTable);
        statusFilter.addEventListener('change', filterTable);
        categoryFilter.addEventListener('change', filterTable);

        function selectTicket(reportId, ticketCode, currentStatus, title) {
            const form = document.getElementById('verificationForm');
            form.action = '/admin/laporan/' + reportId;

            document.getElementById('previewTitle').textContent = 'Pratinjau Verifikasi Cepat — #' + ticketCode;
            document.getElementById('previewSummary').textContent = title;
            document.getElementById('statusSelect').value = currentStatus;
            document.getElementById('saveStatusBtn').disabled = false;
            document.getElementById('followUpNotes').focus();
        }
    </script>
</body>
</html>