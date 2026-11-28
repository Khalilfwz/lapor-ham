<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>LaporHAM Admin — Log Aktivitas Keamanan</title>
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
                <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg font-body-sm text-body-sm text-on-primary-container hover:bg-inverse-surface hover:text-on-primary transition-colors" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined text-[20px]">fact_check</span>
                    <span>Dashboard &amp; Laporan</span>
                </a>
                <a class="flex items-center gap-space-sm px-space-md py-space-sm rounded-lg bg-inverse-surface text-on-primary font-label-md text-body-sm transition-colors" href="{{ route('admin.security-logs') }}">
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
            <h1 class="font-headline-md text-headline-md text-on-surface">Log Aktivitas &amp; Audit Keamanan</h1>
            <div class="flex items-center gap-space-md">
                <span class="font-body-sm text-body-sm text-on-surface-variant">{{ now()->translatedFormat('l, d F Y') }}</span>
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </div>
            </div>
        </header>

        <main class="relative pt-16 bg-surface min-h-screen w-full px-8">
            <div class="flex flex-col w-full gap-space-lg py-space-lg">
                <div class="bg-surface-container-high rounded-xl p-space-md flex items-start gap-space-md">
                    <div class="w-10 h-10 rounded-lg bg-tertiary-container text-tertiary-fixed flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">monitoring</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="font-label-md text-label-md font-semibold text-on-surface">Audit Trail Keamanan Sistem (OWASP A09)</span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Menampilkan rekaman peristiwa autentikasi, akses tidak sah, dan aktivitas administratif yang tercatat pada tabel <code>security_logs</code>.
                        </p>
                    </div>
                </div>

                <section class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
                    @if($logs->isEmpty())
                        <div class="p-12 text-center flex flex-col items-center gap-space-md">
                            <div class="w-14 h-14 rounded-full bg-surface-container-low text-outline flex items-center justify-center">
                                <span class="material-symbols-outlined text-[28px]">history_toggle_off</span>
                            </div>
                            <div class="max-w-lg">
                                <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Belum Ada Log Aktivitas Keamanan</h2>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                    Belum ada peristiwa keamanan (seperti percobaan login gagal atau akses ditolak) yang terekam pada sistem saat ini.
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-surface-container-low text-on-surface-variant">
                                        <th class="py-3.5 px-space-lg font-label-sm text-label-sm uppercase tracking-wider">Waktu</th>
                                        <th class="py-3.5 px-space-md font-label-sm text-label-sm uppercase tracking-wider">Tipe Event</th>
                                        <th class="py-3.5 px-space-md font-label-sm text-label-sm uppercase tracking-wider">User</th>
                                        <th class="py-3.5 px-space-md font-label-sm text-label-sm uppercase tracking-wider">IP Address</th>
                                        <th class="py-3.5 px-space-lg font-label-sm text-label-sm uppercase tracking-wider">Deskripsi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-surface-container-low">
                                    @foreach($logs as $log)
                                        <tr class="hover:bg-surface-container-low/60 transition-colors">
                                            <td class="py-4 px-space-lg font-mono text-caption text-on-surface-variant whitespace-nowrap">
                                                {{ $log->created_at?->translatedFormat('d M Y, H:i:s') }}
                                            </td>
                                            <td class="py-4 px-space-md whitespace-nowrap">
                                                <span class="px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed-variant font-label-sm text-label-sm">
                                                    {{ $log->event_type }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-space-md font-body-sm text-body-sm text-on-surface whitespace-nowrap">
                                                {{ $log->user ? $log->user->name . ' (' . $log->user->email . ')' : 'Guest / Tidak Terautentikasi' }}
                                            </td>
                                            <td class="py-4 px-space-md font-mono text-body-sm text-on-surface-variant whitespace-nowrap">
                                                {{ $log->ip_address }}
                                            </td>
                                            <td class="py-4 px-space-lg font-body-sm text-body-sm text-on-surface">
                                                {{ $log->description }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </div>
        </main>
    </div>
</body>
</html>