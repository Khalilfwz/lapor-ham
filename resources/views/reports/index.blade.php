<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Laporan Saya — LaporHAM</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <style>
        @layer base {
            html, body { margin: 0; padding: 0; }
            body { overscroll-behavior: none; }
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
<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen flex flex-col">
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
                <a aria-current="page" class="px-space-md py-space-sm transition-colors bg-secondary text-on-secondary font-label-md rounded-lg shadow-sm" href="{{ route('reports.index') }}">Laporan Saya</a>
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

    <main class="w-full pt-20 bg-surface flex-1">
        <section class="w-full bg-surface-container-low py-space-lg">
            <div class="max-w-7xl mx-auto px-gutter flex flex-col md:flex-row md:items-center justify-between gap-space-md">
                <div>
                    <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Daftar Pengaduan Saya</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1">
                        Pantau perkembangan verifikasi, catatan penelaah, dan status tindak lanjut setiap pengaduan yang Anda ajukan.
                    </p>
                </div>
                <a href="{{ route('reports.create') }}" class="inline-flex items-center justify-center gap-space-sm px-6 py-3 rounded-xl bg-secondary hover:bg-secondary-container text-on-secondary font-label-md text-label-md shadow-sm transition-all shrink-0">
                    <span class="material-symbols-outlined text-[20px]">add_circle</span>
                    <span>Buat Pengaduan Baru</span>
                </a>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-gutter py-space-xl">
            @if(session('success'))
                <div class="mb-space-lg p-space-md rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center gap-space-sm shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    <span class="font-body-sm text-body-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if($reports->isEmpty())
                <div class="bg-surface-container-lowest rounded-2xl p-12 text-center shadow-sm flex flex-col items-center gap-space-md">
                    <div class="w-16 h-16 rounded-full bg-surface-container-low text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[32px]">inbox</span>
                    </div>
                    <div class="max-w-md">
                        <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Belum Ada Pengaduan</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                            Anda belum mengajukan laporan pengaduan pelanggaran HAM atau aspirasi demokrasi.
                        </p>
                    </div>
                    <a href="{{ route('reports.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-secondary text-on-secondary hover:bg-secondary-container font-label-md text-label-md shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-[18px]">campaign</span>
                        <span>Buat Pengaduan Pertama</span>
                    </a>
                </div>
            @else
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-surface-container-low text-on-surface-variant">
                                    <th class="py-3.5 px-space-lg font-label-sm text-label-sm uppercase tracking-wider">Kode Tiket</th>
                                    <th class="py-3.5 px-space-md font-label-sm text-label-sm uppercase tracking-wider">Judul Pengaduan</th>
                                    <th class="py-3.5 px-space-md font-label-sm text-label-sm uppercase tracking-wider">Kategori</th>
                                    <th class="py-3.5 px-space-md font-label-sm text-label-sm uppercase tracking-wider">Tanggal</th>
                                    <th class="py-3.5 px-space-md font-label-sm text-label-sm uppercase tracking-wider">Status</th>
                                    <th class="py-3.5 px-space-lg font-label-sm text-label-sm uppercase tracking-wider text-right">Detail</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-surface-container-low">
                                @foreach($reports as $report)
                                    @php
                                        $badgeMap = [
                                            'pending' => ['label' => 'Pending', 'icon' => 'schedule', 'class' => 'bg-secondary-fixed text-on-secondary-fixed-variant'],
                                            'diproses' => ['label' => 'Diproses', 'icon' => 'sync', 'class' => 'bg-tertiary-fixed text-on-tertiary-fixed-variant'],
                                            'selesai' => ['label' => 'Selesai', 'icon' => 'check_circle', 'class' => 'bg-primary-fixed text-on-primary-fixed-variant'],
                                            'ditolak' => ['label' => 'Ditolak', 'icon' => 'cancel', 'class' => 'bg-error-container text-on-error-container'],
                                        ];
                                        $badge = $badgeMap[$report->status] ?? ['label' => ucfirst($report->status), 'icon' => 'info', 'class' => 'bg-surface-container text-on-surface'];
                                    @endphp
                                    <tr class="hover:bg-surface-container-low/60 transition-colors">
                                        <td class="py-4 px-space-lg font-mono font-bold text-label-md text-on-surface whitespace-nowrap">
                                            #{{ $report->ticket_code }}
                                        </td>
                                        <td class="py-4 px-space-md max-w-md">
                                            <p class="font-label-md text-label-md text-on-surface font-semibold">{{ $report->title }}</p>
                                            <p class="font-caption text-caption text-on-surface-variant">{{ $report->incident_location }}</p>
                                        </td>
                                        <td class="py-4 px-space-md font-body-sm text-body-sm text-on-surface-variant">
                                            {{ $report->category }}
                                        </td>
                                        <td class="py-4 px-space-md font-body-sm text-body-sm text-on-surface-variant whitespace-nowrap">
                                            {{ $report->incident_date?->translatedFormat('d M Y') ?? $report->created_at?->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="py-4 px-space-md whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-sm text-label-sm {{ $badge['class'] }}">
                                                <span class="material-symbols-outlined text-[14px]">{{ $badge['icon'] }}</span>
                                                {{ $badge['label'] }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-space-lg text-right whitespace-nowrap">
                                            <a href="{{ route('reports.show', $report->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm hover:bg-inverse-surface transition-colors">
                                                <span>Lihat Detail</span>
                                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </section>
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