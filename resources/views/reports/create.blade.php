<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Buat Pengaduan Baru — LaporHAM</title>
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
                <a aria-current="page" class="px-space-md py-space-sm transition-colors bg-secondary text-on-secondary font-label-md rounded-lg shadow-sm" href="{{ route('reports.create') }}">Buat Pengaduan</a>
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
            <section class="w-full bg-surface-container-low py-space-md border-b-0">
                <div class="max-w-5xl mx-auto px-gutter">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-space-sm">
                        <a class="hover:text-on-surface transition-colors flex items-center gap-1" href="{{ route('reports.index') }}">
                            <span class="material-symbols-outlined text-[18px]">home</span>
                            <span>Laporan Saya</span>
                        </a>
                        <span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
                        <span class="text-on-surface font-semibold">Buat Pengaduan</span>
                    </nav>

                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
                        <div>
                            <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Formulir Pengaduan Pelanggaran HAM &amp; Aspirasi</h1>
                            <p class="font-body-md text-body-md text-on-surface-variant mt-1 max-w-3xl">
                                Sampaikan laporan pelanggaran hak asasi atau aspirasi konstitusional Anda dengan jaminan penanganan independen.
                            </p>
                        </div>
                        <div class="flex items-center gap-2 px-space-md py-space-xs bg-surface-container rounded-full text-on-surface font-label-sm text-label-sm shrink-0">
                            <span class="material-symbols-outlined text-[16px] text-secondary">verified_user</span>
                            <span>Protokol LPSK</span>
                        </div>
                    </div>

                    <div class="mt-space-md bg-surface-container-high rounded-xl p-space-md flex items-start gap-space-md text-on-surface">
                        <div class="w-10 h-10 rounded-lg bg-tertiary-container text-tertiary-fixed flex items-center justify-center shrink-0 mt-0.5">
                            <span class="material-symbols-outlined text-[22px]">lock</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <div class="flex items-center gap-2">
                                <span class="font-label-md text-label-md font-semibold text-on-surface">Perlindungan Identitas Pelapor</span>
                                <span class="px-2 py-0.5 bg-surface-container-highest text-on-tertiary-fixed-variant rounded text-[11px] font-semibold">UU No. 31/2014</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                                Seluruh laporan yang masuk akan diverifikasi oleh tim penelaah independen LaporHAM dengan nomor tiket pelacakan unik.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="w-full py-space-xl">
                <div class="max-w-4xl mx-auto px-gutter">
                    @if($errors->any())
                        <div class="mb-space-lg p-space-md rounded-xl bg-error-container text-on-error-container flex items-start gap-space-sm shadow-sm">
                            <span class="material-symbols-outlined text-[22px] shrink-0 mt-0.5">error</span>
                            <div class="flex flex-col gap-1">
                                <span class="font-label-md text-label-md font-bold">Terdapat kesalahan pada formulir pengaduan:</span>
                                <ul class="list-disc list-inside font-body-sm text-body-sm space-y-0.5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-space-sm mb-space-lg">
                        <div class="flex items-center gap-3 p-space-sm rounded-xl bg-primary-container text-on-primary">
                            <div class="w-8 h-8 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label-md text-label-md">1</div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider">Langkah 1</span>
                                <span class="font-label-md text-label-md truncate">Identitas Pelapor</span>
                            </div>
                            <span class="material-symbols-outlined ml-auto text-[20px] text-tertiary-fixed">check_circle</span>
                        </div>
                        <div class="flex items-center gap-3 p-space-sm rounded-xl bg-surface-container-high text-on-surface">
                            <div class="w-8 h-8 rounded-full bg-surface-container text-on-surface flex items-center justify-center font-label-md text-label-md">2</div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Langkah 2</span>
                                <span class="font-label-md text-label-md truncate">Peristiwa &amp; Kronologi</span>
                            </div>
                            <span class="material-symbols-outlined ml-auto text-[20px] text-outline">pending</span>
                        </div>
                        <div class="flex items-center gap-3 p-space-sm rounded-xl bg-surface-container-low text-on-surface-variant">
                            <div class="w-8 h-8 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-label-md text-label-md">3</div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Langkah 3</span>
                                <span class="font-label-md text-label-md truncate">Bukti &amp; Pernyataan</span>
                            </div>
                            <span class="material-symbols-outlined ml-auto text-[20px] text-outline-variant">schedule</span>
                        </div>
                    </div>

                    <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md sm:p-space-xl flex flex-col gap-space-xl" id="grievanceForm">
                        @csrf

                        <!-- SECTION 1: Identitas Pelapor -->
                        <fieldset class="flex flex-col gap-space-md">
                            <div class="flex items-center justify-between pb-space-sm bg-surface-container-lowest">
                                <div class="flex items-center gap-space-sm">
                                    <span class="w-7 h-7 rounded-lg bg-surface-container text-on-surface flex items-center justify-center font-headline-md text-label-md">01</span>
                                    <div>
                                        <h2 class="font-headline-md text-headline-md text-on-surface">Identitas Pelapor &amp; Kontak Aktif</h2>
                                        <p class="font-caption text-caption text-on-surface-variant">Data identitas diperlukan untuk verifikasi validitas aduan warga</p>
                                    </div>
                                </div>
                                <span class="px-space-sm py-1 bg-surface-container text-on-surface font-label-sm text-label-sm rounded-lg flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px] text-secondary">shield</span>
                                    Pelapor: {{ Auth::user()->name }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface flex items-center justify-between" for="nik">
                                        <span>NIK (16 Digit KTP)</span>
                                        <span class="text-secondary font-bold">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">badge</span>
                                        <input class="w-full pl-10 pr-3 py-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/50 text-on-surface placeholder:text-outline-variant font-body-md text-body-md focus:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary-container" id="nik" maxlength="16" name="nik" value="{{ old('nik') }}" placeholder="3171xxxxxxxxxxxx" required type="text" />
                                    </div>
                                    <p class="font-caption text-caption text-on-surface-variant flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">verified_user</span>
                                        Digunakan untuk verifikasi kependudukan pelapor.
                                    </p>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface flex items-center justify-between" for="phone">
                                        <span>Nomor WhatsApp / Seluler Aktif</span>
                                        <span class="text-secondary font-bold">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">call</span>
                                        <input class="w-full pl-10 pr-3 py-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/50 text-on-surface placeholder:text-outline-variant font-body-md text-body-md focus:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary-container" id="phone" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx" required type="tel" />
                                    </div>
                                    <p class="font-caption text-caption text-on-surface-variant flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">key</span>
                                        Untuk koordinasi klarifikasi dan tindak lanjut darurat.
                                    </p>
                                </div>
                            </div>
                        </fieldset>

                        <!-- SECTION 2: Detail Peristiwa & Subjek -->
                        <fieldset class="flex flex-col gap-space-md pt-space-md">
                            <div class="flex items-center justify-between pb-space-sm">
                                <div class="flex items-center gap-space-sm">
                                    <span class="w-7 h-7 rounded-lg bg-surface-container text-on-surface flex items-center justify-center font-headline-md text-label-md">02</span>
                                    <div>
                                        <h2 class="font-headline-md text-headline-md text-on-surface">Detail Peristiwa &amp; Kategori Pelanggaran</h2>
                                        <p class="font-caption text-caption text-on-surface-variant">Tentukan ruang lingkup pengaduan dan lokasi yurisdiksi peristiwa</p>
                                    </div>
                                </div>
                                <span class="px-space-xs py-0.5 rounded bg-surface-container-high text-on-surface font-caption text-caption">Wajib Lengkap</span>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-label-md text-on-surface flex items-center justify-between" for="caseTitle">
                                    <span>Judul Pokok Pengaduan</span>
                                    <span class="text-secondary font-bold">*</span>
                                </label>
                                <input class="w-full px-4 py-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/50 text-on-surface placeholder:text-outline-variant font-body-md text-body-md focus:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary-container" id="caseTitle" name="caseTitle" value="{{ old('caseTitle') }}" placeholder="Contoh: Dugaan Pembungkaman Hak Berpendapat dan Pembubaran Forum Akademik" required type="text" />
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-label-md text-on-surface flex items-center justify-between" for="category">
                                    <span>Klasifikasi Hak Asasi Manusia Terkait</span>
                                    <span class="text-secondary font-bold">*</span>
                                </label>
                                <div class="relative">
                                    <select class="w-full appearance-none px-4 py-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/50 text-on-surface font-body-md text-body-md focus:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary-container pr-10" id="category" name="category" required>
                                        <option value="Kebebasan Berpendapat & Berkumpul" @selected(old('category') === 'Kebebasan Berpendapat & Berkumpul')>Kebebasan Berpendapat &amp; Berkumpul (Pasal 28E UUD 1945)</option>
                                        <option value="Diskriminasi & Intoleransi" @selected(old('category') === 'Diskriminasi & Intoleransi')>Diskriminasi, Intoleransi, &amp; Perlakuan Tak Adil</option>
                                        <option value="Penyalahgunaan Wewenang" @selected(old('category') === 'Penyalahgunaan Wewenang')>Penyalahgunaan Wewenang / Tindakan Represif Aparat</option>
                                        <option value="Hak Sipil & Politik" @selected(old('category') === 'Hak Sipil & Politik')>Pelanggaran Hak Sipil, Politik, dan Akses Hukum</option>
                                        <option value="Hak atas Rasa Aman & Tempat Tinggal" @selected(old('category') === 'Hak atas Rasa Aman & Tempat Tinggal')>Hak atas Rasa Aman, Tempat Tinggal &amp; Ruang Hidup</option>
                                        <option value="Aspirasi Kebijakan Demokrasi" @selected(old('category') === 'Aspirasi Kebijakan Demokrasi')>Aspirasi Reformasi Regulasi &amp; Kebijakan Publik Demokratis</option>
                                    </select>
                                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[20px]">expand_more</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface flex items-center justify-between" for="eventDate">
                                        <span>Tanggal Kejadian / Insiden</span>
                                        <span class="text-secondary font-bold">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">calendar_today</span>
                                        <input class="w-full pl-10 pr-3 py-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/50 text-on-surface font-body-md text-body-md focus:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary-container" id="eventDate" name="eventDate" value="{{ old('eventDate') }}" required type="date" />
                                    </div>
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface flex items-center justify-between" for="location">
                                        <span>Lokasi Kejadian (Kota / Kabupaten / Provinsi)</span>
                                        <span class="text-secondary font-bold">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">location_on</span>
                                        <input class="w-full pl-10 pr-3 py-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/50 text-on-surface placeholder:text-outline-variant font-body-md text-body-md focus:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary-container" id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Jakarta Pusat, DKI Jakarta" required type="text" />
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                        <!-- SECTION 3: Kronologi & Bukti Otentik -->
                        <fieldset class="flex flex-col gap-space-md pt-space-md">
                            <div class="flex items-center justify-between pb-space-sm">
                                <div class="flex items-center gap-space-sm">
                                    <span class="w-7 h-7 rounded-lg bg-surface-container text-on-surface flex items-center justify-center font-headline-md text-label-md">03</span>
                                    <div>
                                        <h2 class="font-headline-md text-headline-md text-on-surface">Kronologi Faktual &amp; Dokumen Pembuktian</h2>
                                        <p class="font-caption text-caption text-on-surface-variant">Lampirkan uraian kejadian dan dokumen pendukung (opsional)</p>
                                    </div>
                                </div>
                                <span class="px-space-xs py-0.5 rounded bg-surface-container-high text-on-surface font-caption text-caption">Krusial</span>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <div class="flex items-center justify-between">
                                    <label class="font-label-md text-label-md text-on-surface" for="chronology">
                                        Uraian Kronologis Kejadian <span class="text-secondary font-bold">*</span>
                                    </label>
                                    <span class="font-caption text-caption text-outline" id="charCounter">{{ mb_strlen(old('chronology', '')) }} / 3000 karakter</span>
                                </div>
                                <textarea class="w-full p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/50 text-on-surface placeholder:text-outline-variant font-body-md text-body-md focus:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary-container leading-relaxed" id="chronology" maxlength="3000" name="chronology" oninput="document.getElementById('charCounter').textContent = this.value.length + ' / 3000 karakter'" placeholder="Uraikan urutan peristiwa secara terperinci mencakup siapa saja pihak yang terlibat, bagaimana kronologi kejadian berlangsung, serta saksi-saksi di tempat kejadian..." required rows="6">{{ old('chronology') }}</textarea>
                            </div>

                            <!-- Upload Dropzone Area -->
                            <div class="flex flex-col gap-2 mt-2">
                                <label class="font-label-md text-label-md text-on-surface" for="evidenceInput">
                                    Unggah Dokumen Bukti Pendukung (Opsional)
                                </label>
                                <div onclick="document.getElementById('evidenceInput').click()" class="w-full p-8 rounded-2xl bg-surface-container-low border-2 border-dashed border-outline-variant hover:bg-surface-container transition-colors cursor-pointer flex flex-col items-center justify-center text-center">
                                    <input type="file" name="evidence" id="evidenceInput" class="hidden" onchange="handleEvidenceSelected(this)" />
                                    <div class="w-14 h-14 rounded-full bg-surface-container text-primary-container flex items-center justify-center mb-3">
                                        <span class="material-symbols-outlined text-[32px]">cloud_upload</span>
                                    </div>
                                    <h3 class="font-headline-md text-headline-md text-on-surface mb-1">Klik untuk Memilih Berkas Bukti</h3>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant max-w-md mb-4">
                                        Lampirkan dokumen pendukung, foto dokumentasi, surat keterangan, atau rekaman terkait peristiwa.
                                    </p>
                                    <button onclick="event.stopPropagation(); document.getElementById('evidenceInput').click();" class="px-space-md py-2.5 rounded-lg bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm hover:bg-surface-bright transition-colors flex items-center gap-2" type="button">
                                        <span class="material-symbols-outlined text-[18px]">folder_open</span>
                                        <span>Pilih Berkas dari Komputer</span>
                                    </button>
                                </div>

                                <!-- Selected File Preview -->
                                <div id="evidencePreview" class="hidden p-space-sm bg-surface-container rounded-xl items-center justify-between gap-space-sm mt-2">
                                    <div class="flex items-center gap-space-sm min-w-0">
                                        <div class="w-10 h-10 rounded-lg bg-surface-container-lowest text-secondary flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[22px]">attach_file</span>
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span id="evidenceFileName" class="font-label-md text-label-md text-on-surface truncate"></span>
                                            <span id="evidenceFileSize" class="font-caption text-caption text-on-surface-variant"></span>
                                        </div>
                                    </div>
                                    <button onclick="clearEvidence()" aria-label="Hapus Berkas" class="w-8 h-8 rounded-lg flex items-center justify-center text-outline hover:bg-surface-container-highest hover:text-secondary transition-colors" type="button">
                                        <span class="material-symbols-outlined text-[20px]">close</span>
                                    </button>
                                </div>
                            </div>
                        </fieldset>

                        <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
                            <label class="flex items-start gap-3 cursor-pointer select-none">
                                <input checked class="mt-1 w-4 h-4 rounded text-secondary focus:ring-secondary shrink-0" id="legalConsent" required type="checkbox" />
                                <span class="font-body-sm text-body-sm text-on-surface leading-relaxed">
                                    Saya menyatakan dengan penuh kesadaran dan itikad baik bahwa seluruh data, kronologi, serta bukti yang saya berikan adalah benar dan dapat dipertanggungjawabkan sesuai hukum Republik Indonesia.
                                </span>
                            </label>
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-space-md pt-space-md">
                            <a class="w-full sm:w-auto px-space-md py-3 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors font-label-md text-label-md flex items-center justify-center gap-2" href="{{ route('reports.index') }}">
                                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                                <span>Batal &amp; Kembali</span>
                            </a>
                            <button class="w-full sm:w-auto px-space-xl py-3 rounded-xl bg-secondary text-on-secondary hover:bg-secondary-container transition-all duration-200 font-label-md text-label-md shadow-sm hover:shadow-md flex items-center justify-center gap-2 shrink-0" type="submit">
                                <span>Kirim Pengaduan Sekarang</span>
                                <span class="material-symbols-outlined text-[20px]">send</span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>

    <footer class="w-full bg-surface-container-low text-on-surface-variant">
        <div class="max-w-7xl mx-auto px-gutter py-space-xl">
            <div class="pt-space-sm flex flex-col sm:flex-row items-center justify-between gap-space-sm font-caption text-caption text-outline">
                <p>© 2026 LaporHAM. Seluruh hak cipta dilindungi undang-undang.</p>
                <p class="flex items-center gap-space-xs"><span class="material-symbols-outlined text-[16px]">shield</span>Implementasi Asta Cipta — Penguatan Hak Asasi &amp; Hukum Berkeadilan</p>
            </div>
        </div>
    </footer>

    <script>
        function handleEvidenceSelected(input) {
            const preview = document.getElementById('evidencePreview');
            const nameEl = document.getElementById('evidenceFileName');
            const sizeEl = document.getElementById('evidenceFileSize');

            if (input.files && input.files.length > 0) {
                const file = input.files[0];
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                nameEl.textContent = file.name;
                sizeEl.textContent = sizeMb + ' MB • Siap diunggah';
                preview.classList.remove('hidden');
                preview.classList.add('flex');
            } else {
                clearEvidence();
            }
        }

        function clearEvidence() {
            const input = document.getElementById('evidenceInput');
            const preview = document.getElementById('evidencePreview');
            input.value = '';
            preview.classList.add('hidden');
            preview.classList.remove('flex');
        }
    </script>
</body>
</html>