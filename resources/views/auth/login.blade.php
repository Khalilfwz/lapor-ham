<!DOCTYPE html>
<html class="h-full" lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>LaporHAM — Portal Verifikasi &amp; Akses Warga</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <style>
        @layer base {
            html, body { margin: 0; padding: 0; height: 100%; }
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
                        "secondary": "#bb0112",
                        "secondary-container": "#e02928",
                        "surface": "#f8f9ff",
                        "surface-tint": "#565e74",
                        "surface-container-low": "#eff4ff",
                        "surface-container-high": "#dce9ff",
                        "surface-dim": "#cbdbf5",
                        "on-primary-fixed": "#131b2e",
                        "on-surface-variant": "#45464d",
                        "surface-container": "#e5eeff",
                        "tertiary": "#000000",
                        "on-error": "#ffffff",
                        "outline-variant": "#c6c6cd",
                        "tertiary-fixed": "#dbe1ff",
                        "secondary-fixed": "#ffdad6",
                        "on-primary-fixed-variant": "#3f465c",
                        "surface-bright": "#f8f9ff",
                        "inverse-surface": "#213145",
                        "error": "#ba1a1a",
                        "on-tertiary-container": "#497cff",
                        "on-primary-container": "#7c839b",
                        "surface-container-highest": "#d3e4fe",
                        "primary-fixed-dim": "#bec6e0",
                        "primary-fixed": "#dae2fd",
                        "primary": "#000000",
                        "on-secondary": "#ffffff",
                        "on-tertiary-fixed-variant": "#003ea8",
                        "tertiary-fixed-dim": "#b4c5ff",
                        "background": "#f8f9ff",
                        "on-tertiary-fixed": "#00174b",
                        "inverse-primary": "#bec6e0",
                        "inverse-on-surface": "#eaf1ff",
                        "tertiary-container": "#00174b",
                        "on-primary": "#ffffff",
                        "primary-container": "#131b2e",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a",
                        "on-secondary-container": "#fffbff",
                        "secondary-fixed-dim": "#ffb4ab",
                        "surface-variant": "#d3e4fe",
                        "on-secondary-fixed": "#410002",
                        "on-background": "#0b1c30",
                        "on-surface": "#0b1c30",
                        "outline": "#76777d",
                        "on-secondary-fixed-variant": "#93000b",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary": "#ffffff"
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    spacing: {
                        "gutter-mobile": "1rem",
                        "gutter": "1.5rem",
                        "space-xs": "0.25rem",
                        "space-sm": "0.5rem",
                        "space-lg": "1.5rem",
                        "margin-mobile": "1rem",
                        "space-xl": "2.5rem",
                        "space-md": "1rem",
                        "margin": "2.5rem"
                    },
                    fontFamily: {
                        "display-lg": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"],
                        "caption": ["Inter"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-sm": ["Inter"],
                        "display-lg-mobile": ["Plus Jakarta Sans"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "label-sm": ["Inter"],
                        "headline-xl-mobile": ["Plus Jakarta Sans"],
                        "body-md": ["Inter"]
                    },
                    fontSize: {
                        "display-lg": ["3.5rem", { lineHeight: "4rem", letterSpacing: "-0.025em", fontWeight: "800" }],
                        "headline-xl": ["2.25rem", { lineHeight: "2.75rem", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "body-lg": ["1.125rem", { lineHeight: "1.75rem", letterSpacing: "0", fontWeight: "400" }],
                        "caption": ["0.75rem", { lineHeight: "1rem", letterSpacing: "0.01em", fontWeight: "400" }],
                        "headline-md": ["1.25rem", { lineHeight: "1.75rem", letterSpacing: "-0.01em", fontWeight: "600" }],
                        "body-sm": ["0.875rem", { lineHeight: "1.25rem", letterSpacing: "0.005em", fontWeight: "400" }],
                        "display-lg-mobile": ["2.25rem", { lineHeight: "2.75rem", letterSpacing: "-0.02em", fontWeight: "800" }],
                        "label-md": ["0.875rem", { lineHeight: "1.25rem", letterSpacing: "0.01em", fontWeight: "600" }],
                        "headline-lg": ["1.75rem", { lineHeight: "2.25rem", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "label-sm": ["0.75rem", { lineHeight: "1rem", letterSpacing: "0.02em", fontWeight: "600" }],
                        "headline-xl-mobile": ["1.75rem", { lineHeight: "2.25rem", letterSpacing: "-0.015em", fontWeight: "700" }],
                        "body-md": ["1rem", { lineHeight: "1.5rem", letterSpacing: "0", fontWeight: "400" }]
                    }
                }
            }
        };
    </script>
</head>
@php
    $isRegisterDefault = (($activeTab ?? null) === 'register')
        || request()->routeIs('register')
        || old('_auth_mode') === 'register';
@endphp
<body class="bg-surface font-body-md text-body-md text-on-surface min-h-screen flex flex-col">
    <div class="min-h-screen w-full grid grid-cols-1 lg:grid-cols-12">
        <aside class="hidden lg:flex lg:col-span-5 xl:col-span-5 bg-tertiary-container text-on-tertiary flex-col justify-between p-space-xl relative overflow-hidden">
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="flex items-center gap-space-sm mb-space-xl">
                    <span class="material-symbols-outlined text-secondary text-headline-lg">balance</span>
                    <span class="font-headline-md text-headline-md tracking-tight text-surface-container-lowest font-bold">LaporHAM</span>
                </a>
                <div class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container-highest/10 text-on-tertiary-container mb-space-lg">
                    <span class="material-symbols-outlined text-[16px]">verified_user</span>
                    <span class="font-label-sm text-label-sm uppercase tracking-wider">Portal Aspirasi &amp; HAM Asta Cipta</span>
                </div>
                <h1 class="font-headline-xl text-headline-xl text-surface-container-lowest mb-space-md">Saluran Resmi Perlindungan Hak Asasi Warga</h1>
                <p class="font-body-md text-body-md text-primary-fixed-dim leading-relaxed">Sistem aduan konstitusional terpadu dengan perlindungan identitas dan pelacakan independen berstandar hukum.</p>
            </div>

            <div class="relative z-10 pt-space-xl">
                <div class="p-space-lg rounded-xl bg-surface-container-highest/5 mb-space-lg">
                    <div class="flex items-start gap-space-md">
                        <span class="material-symbols-outlined text-secondary-fixed-dim text-headline-md">shield</span>
                        <div>
                            <h2 class="font-headline-md text-body-md font-semibold text-surface-container-lowest mb-space-xs">Kerahasiaan Saksi &amp; Korban</h2>
                            <p class="font-body-sm text-body-sm text-primary-fixed-dim">Data pelapor dikelola secara hati-hati berdasarkan prinsip UU Perlindungan Saksi dan Korban.</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between font-caption text-caption text-outline">
                    <p>© 2026 LaporHAM RI. Dilindungi Undang-Undang.</p>
                    <span class="font-caption text-caption text-primary-fixed-dim">Asta Cipta Civic Tech</span>
                </div>
            </div>
        </aside>

        <div class="col-span-1 lg:col-span-7 xl:col-span-7 bg-surface-container-lowest flex flex-col justify-between min-h-screen">
            <header class="w-full p-space-md lg:p-space-xl flex items-center justify-between">
                <a class="inline-flex items-center gap-space-xs text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors" href="{{ route('home') }}">
                    <span class="material-symbols-outlined text-body-md">arrow_back</span>
                    <span>Kembali ke Beranda</span>
                </a>
                <div class="lg:hidden flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-secondary text-headline-md">balance</span>
                    <span class="font-headline-md text-body-md font-bold text-on-surface">LaporHAM</span>
                </div>
            </header>

            <main class="flex-1 flex flex-col justify-center px-gutter-mobile sm:px-space-xl md:px-margin max-w-xl w-full mx-auto py-space-lg">
                <div class="flex flex-col w-full gap-space-lg">
                    <!-- Segmented Tab: Masuk / Registrasi Baru -->
                    <div class="w-full bg-surface-container-low p-space-xs rounded-xl flex items-center justify-between shadow-sm">
                        <button
                            class="flex-1 py-space-sm px-space-md rounded-lg font-label-md text-label-md transition-all duration-200 flex items-center justify-center gap-space-xs {{ $isRegisterDefault ? 'text-on-surface-variant hover:text-on-surface' : 'bg-surface-container-lowest text-on-surface shadow-sm font-semibold' }}"
                            id="tab-login-btn"
                            onclick="switchMode('login')"
                            type="button"
                        >
                            <span class="material-symbols-outlined text-[18px] {{ $isRegisterDefault ? '' : 'text-secondary' }}">lock_open</span>
                            <span>Masuk Portal</span>
                        </button>
                        <button
                            class="flex-1 py-space-sm px-space-md rounded-lg font-label-md text-label-md transition-all duration-200 flex items-center justify-center gap-space-xs {{ $isRegisterDefault ? 'bg-surface-container-lowest text-on-surface shadow-sm font-semibold' : 'text-on-surface-variant hover:text-on-surface' }}"
                            id="tab-register-btn"
                            onclick="switchMode('register')"
                            type="button"
                        >
                            <span class="material-symbols-outlined text-[18px] {{ $isRegisterDefault ? 'text-secondary' : '' }}">person_add</span>
                            <span>Daftar Akun Baru</span>
                        </button>
                    </div>

                    <!-- Constitution & Civic Protection Micro-Banner -->
                    <div class="p-space-md rounded-xl bg-surface-container-low flex items-start gap-space-sm">
                        <span class="material-symbols-outlined text-secondary text-headline-md flex-shrink-0 mt-0.5">verified_user</span>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-space-xs">
                                <span class="font-label-sm text-label-sm font-bold text-on-surface uppercase tracking-wider">Asta Cipta — Supremasi Konstitusi</span>
                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-secondary"></span>
                            </div>
                            <p class="font-caption text-caption text-on-surface-variant line-clamp-1">
                                Amanat Pasal 28G (1) UUD 1945: Jaminan perlindungan &amp; rasa aman setiap warga.
                            </p>
                        </div>
                    </div>

                    <!-- Validation Errors -->
                    @if($errors->any())
                        <div class="p-space-md rounded-xl bg-error-container text-on-error-container flex items-start gap-space-sm shadow-sm">
                            <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5">error</span>
                            <div class="flex flex-col gap-1">
                                <span class="font-label-md text-label-md font-bold">Autentikasi Gagal</span>
                                <ul class="list-disc list-inside font-body-sm text-body-sm space-y-0.5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="p-space-md rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center gap-space-sm shadow-sm">
                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                            <span class="font-body-sm text-body-sm font-semibold">{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- VIEW 1: FORMULIR MASUK (LOGIN) -->
                    <div class="{{ $isRegisterDefault ? 'hidden' : '' }} flex flex-col gap-space-lg transition-opacity duration-300" id="login-view">
                        <div>
                            <h2 class="font-headline-lg text-headline-lg text-on-surface">Masuk ke Akun LaporHAM</h2>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">
                                Silakan masuk untuk membuat aduan konstitusional baru atau memantau status perkembangan perkara Anda secara langsung.
                            </p>
                        </div>

                        <form action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-space-md">
                            @csrf
                            <input type="hidden" name="_auth_mode" value="login" />

                            <div class="flex flex-col gap-space-xs">
                                <label class="font-label-md text-label-md text-on-surface font-semibold flex items-center justify-between" for="login-email">
                                    <span>Alamat Email Terdaftar</span>
                                    <span class="font-caption text-caption text-outline">Warga / Verifikator</span>
                                </label>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined absolute left-space-md text-outline text-[20px] pointer-events-none">mail</span>
                                    <input
                                        class="w-full bg-surface-container-lowest text-on-surface placeholder:text-outline pl-11 pr-space-md py-space-sm rounded-lg shadow-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-on-surface transition-all font-body-md text-body-md"
                                        id="login-email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="nama@email.com"
                                        required
                                        type="email"
                                    />
                                </div>
                            </div>

                            <div class="flex flex-col gap-space-xs">
                                <div class="flex items-center justify-between">
                                    <label class="font-label-md text-label-md text-on-surface font-semibold" for="login-password">Kata Sandi</label>
                                </div>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined absolute left-space-md text-outline text-[20px] pointer-events-none">key</span>
                                    <input
                                        class="w-full bg-surface-container-lowest text-on-surface placeholder:text-outline pl-11 pr-11 py-space-sm rounded-lg shadow-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-on-surface transition-all font-body-md text-body-md"
                                        id="login-password"
                                        name="password"
                                        placeholder="••••••••••••"
                                        required
                                        type="password"
                                    />
                                    <button aria-label="Lihat kata sandi" class="absolute right-space-md text-outline hover:text-on-surface p-1 transition-colors" onclick="togglePasswordVisibility('login-password', this)" type="button">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </button>
                                </div>
                            </div>

                            <div class="flex items-center justify-between py-space-xs">
                                <label class="flex items-center gap-space-sm cursor-pointer select-none">
                                    <input name="remember" value="1" class="w-4 h-4 rounded text-secondary focus:ring-secondary focus:ring-offset-0 bg-surface-container-lowest cursor-pointer accent-secondary" type="checkbox" />
                                    <span class="font-body-sm text-body-sm text-on-surface">Ingat perangkat ini</span>
                                </label>
                            </div>

                            <button class="w-full bg-secondary hover:bg-secondary-container text-on-secondary font-label-md text-label-md py-space-md px-space-lg rounded-lg shadow-md transition-all flex items-center justify-center gap-space-sm group mt-space-xs font-bold active:scale-[0.99]" type="submit">
                                <span>Masuk Sekarang</span>
                                <span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                            </button>
                        </form>

                        <div class="relative my-space-xs flex items-center justify-center">
                            <div class="w-full h-px bg-surface-container-high"></div>
                            <span class="absolute bg-surface-container-lowest px-space-md font-caption text-caption text-outline uppercase tracking-wider font-semibold">Atau Lacak Publik</span>
                        </div>

                        <form action="{{ route('home') }}" method="GET" class="bg-surface-container-low p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm">
                            <div class="flex items-center gap-space-sm">
                                <span class="material-symbols-outlined text-secondary text-[20px]">tag</span>
                                <h3 class="font-headline-md text-body-md font-bold text-on-surface">Cek Tiket Tanpa Login</h3>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                Gunakan kode unik tiket yang Anda peroleh saat membuat pengaduan.
                            </p>
                            <div class="flex gap-space-xs mt-space-xs">
                                <input name="q" class="flex-1 bg-surface-container-lowest font-body-sm text-body-sm px-space-md py-space-sm rounded-lg tracking-wider placeholder:text-outline text-on-surface focus:outline-none focus:ring-2 focus:ring-on-surface shadow-sm font-semibold" placeholder="LHM-2026-001" type="text" required />
                                <button class="bg-on-surface hover:bg-inverse-surface text-on-primary px-space-md py-space-sm rounded-lg font-label-md text-label-md flex items-center gap-space-xs shadow-sm transition-colors whitespace-nowrap" type="submit">
                                    <span class="material-symbols-outlined text-[18px]">search</span>
                                    <span>Lacak</span>
                                </button>
                            </div>
                        </form>

                        <div class="p-space-md rounded-xl bg-surface-container flex items-center justify-between">
                            <div class="min-w-0 pr-space-sm">
                                <p class="font-label-md text-label-md font-bold text-on-surface">Belum punya akun pelapor?</p>
                                <p class="font-caption text-caption text-on-surface-variant truncate">Daftarkan akun warga untuk mulai melapor.</p>
                            </div>
                            <button class="flex-shrink-0 bg-surface-container-lowest text-secondary font-label-md text-label-md px-space-md py-space-sm rounded-lg shadow-sm font-semibold hover:bg-surface-container-high transition-colors" onclick="switchMode('register')" type="button">
                                Daftar Baru
                            </button>
                        </div>
                    </div>

                    <!-- VIEW 2: FORMULIR PENDAFTARAN WARGA (REGISTER) -->
                    <div class="{{ $isRegisterDefault ? '' : 'hidden' }} flex flex-col gap-space-lg transition-opacity duration-300" id="register-view">
                        <div>
                            <div class="inline-flex items-center gap-space-xs px-space-sm py-0.5 rounded-full bg-surface-container-high text-on-surface mb-space-xs">
                                <span class="material-symbols-outlined text-[14px] text-secondary">shield</span>
                                <span class="font-label-sm text-label-sm font-semibold uppercase tracking-wider">Perlindungan Saksi &amp; Korban</span>
                            </div>
                            <h2 class="font-headline-lg text-headline-lg text-on-surface">Buat Akun Terlindungi</h2>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">
                                Akses saluran pengaduan HAM dan pantau proses tindak lanjut secara transparan.
                            </p>
                        </div>

                        <form action="{{ route('register.post') }}" method="POST" class="flex flex-col gap-space-md">
                            @csrf
                            <input type="hidden" name="_auth_mode" value="register" />

                            <div class="flex flex-col gap-space-xs">
                                <div class="flex items-center justify-between">
                                    <label class="font-label-md text-label-md text-on-surface font-semibold" for="reg-name">Nama Lengkap</label>
                                    <span class="font-caption text-caption text-secondary font-semibold">Wajib Diisi</span>
                                </div>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined absolute left-space-md text-outline text-[20px] pointer-events-none">badge</span>
                                    <input
                                        class="w-full bg-surface-container-lowest text-on-surface placeholder:text-outline pl-11 pr-space-md py-space-sm rounded-lg shadow-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-on-surface transition-all font-body-md text-body-md"
                                        id="reg-name"
                                        name="name"
                                        value="{{ old('name') }}"
                                        placeholder="Contoh: Budi Santoso"
                                        required
                                        type="text"
                                    />
                                </div>
                            </div>

                            <div class="flex flex-col gap-space-xs">
                                <label class="font-label-md text-label-md text-on-surface font-semibold" for="reg-email">Alamat Email Aktif</label>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined absolute left-space-md text-outline text-[20px] pointer-events-none">mail</span>
                                    <input
                                        class="w-full bg-surface-container-lowest text-on-surface placeholder:text-outline pl-11 pr-space-md py-space-sm rounded-lg shadow-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-on-surface transition-all font-body-md text-body-md"
                                        id="reg-email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="email.aktif@domain.id"
                                        required
                                        type="email"
                                    />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-label-md text-label-md text-on-surface font-semibold" for="reg-password">Kata Sandi</label>
                                    <div class="relative flex items-center">
                                        <span class="material-symbols-outlined absolute left-space-md text-outline text-[20px] pointer-events-none">lock</span>
                                        <input
                                            class="w-full bg-surface-container-lowest text-on-surface placeholder:text-outline pl-11 pr-space-md py-space-sm rounded-lg shadow-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-on-surface transition-all font-body-md text-body-md"
                                            id="reg-password"
                                            name="password"
                                            placeholder="••••••••"
                                            required
                                            type="password"
                                        />
                                    </div>
                                </div>
                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-label-md text-label-md text-on-surface font-semibold" for="reg-confirm-password">Konfirmasi Sandi</label>
                                    <div class="relative flex items-center">
                                        <span class="material-symbols-outlined absolute left-space-md text-outline text-[20px] pointer-events-none">check_circle</span>
                                        <input
                                            class="w-full bg-surface-container-lowest text-on-surface placeholder:text-outline pl-11 pr-space-md py-space-sm rounded-lg shadow-sm border border-outline-variant/40 focus:outline-none focus:ring-2 focus:ring-on-surface transition-all font-body-md text-body-md"
                                            id="reg-confirm-password"
                                            name="password_confirmation"
                                            placeholder="••••••••"
                                            required
                                            type="password"
                                        />
                                    </div>
                                </div>
                            </div>

                            <div class="p-space-sm rounded-lg bg-surface-container-low flex items-start gap-space-sm">
                                <span class="material-symbols-outlined text-[18px] text-secondary mt-0.5">policy</span>
                                <p class="font-caption text-caption text-on-surface-variant leading-relaxed">
                                    Data identitas Anda dikelola oleh sistem LaporHAM dan tidak akan dipublikasikan ke pihak terlapor tanpa persetujuan Anda.
                                </p>
                            </div>

                            <button class="w-full bg-secondary hover:bg-secondary-container text-on-secondary font-label-md text-label-md py-space-md px-space-lg rounded-lg shadow-md transition-all flex items-center justify-center gap-space-sm group mt-space-xs font-bold active:scale-[0.99]" type="submit">
                                <span>Buat Akun Terlindungi Sekarang</span>
                                <span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">how_to_reg</span>
                            </button>
                        </form>

                        <div class="p-space-md rounded-xl bg-surface-container flex items-center justify-between">
                            <div class="min-w-0 pr-space-sm">
                                <p class="font-label-md text-label-md font-bold text-on-surface">Sudah memiliki akun?</p>
                                <p class="font-caption text-caption text-on-surface-variant truncate">Masuk ke ruang pemantauan perkara Anda.</p>
                            </div>
                            <button class="flex-shrink-0 bg-surface-container-lowest text-on-surface font-label-md text-label-md px-space-md py-space-sm rounded-lg shadow-sm font-semibold hover:bg-surface-container-high transition-colors" onclick="switchMode('login')" type="button">
                                Masuk di Sini
                            </button>
                        </div>
                    </div>

                    <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-between">
                        <div class="flex items-center gap-space-sm min-w-0">
                            <div class="w-8 h-8 rounded-full bg-surface-container-low flex items-center justify-center text-secondary flex-shrink-0">
                                <span class="material-symbols-outlined text-[18px]">lock</span>
                            </div>
                            <div class="min-w-0">
                                <p class="font-label-sm text-label-sm font-bold text-on-surface truncate">Portal Pengaduan Resmi LaporHAM</p>
                                <p class="font-caption text-caption text-outline truncate">Asta Cipta — Demokrasi, Pancasila &amp; HAM</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-outline text-[20px] flex-shrink-0 ml-space-sm">gavel</span>
                    </div>
                </div>
            </main>

            <footer class="w-full p-space-md lg:p-space-xl text-center text-outline-variant font-caption text-caption">
                <p>© 2026 LaporHAM — Layanan publik untuk advokasi HAM dan transparansi sipil.</p>
            </footer>
        </div>
    </div>

    <script>
        function switchMode(mode) {
            const loginView = document.getElementById('login-view');
            const registerView = document.getElementById('register-view');
            const tabLoginBtn = document.getElementById('tab-login-btn');
            const tabRegisterBtn = document.getElementById('tab-register-btn');

            if (mode === 'register') {
                loginView.classList.add('hidden');
                registerView.classList.remove('hidden');
                tabRegisterBtn.className = "flex-1 py-space-sm px-space-md rounded-lg font-label-md text-label-md transition-all duration-200 flex items-center justify-center gap-space-xs bg-surface-container-lowest text-on-surface shadow-sm font-semibold";
                tabLoginBtn.className = "flex-1 py-space-sm px-space-md rounded-lg font-label-md text-label-md transition-all duration-200 flex items-center justify-center gap-space-xs text-on-surface-variant hover:text-on-surface";
            } else {
                registerView.classList.add('hidden');
                loginView.classList.remove('hidden');
                tabLoginBtn.className = "flex-1 py-space-sm px-space-md rounded-lg font-label-md text-label-md transition-all duration-200 flex items-center justify-center gap-space-xs bg-surface-container-lowest text-on-surface shadow-sm font-semibold";
                tabRegisterBtn.className = "flex-1 py-space-sm px-space-md rounded-lg font-label-md text-label-md transition-all duration-200 flex items-center justify-center gap-space-xs text-on-surface-variant hover:text-on-surface";
            }
        }

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('.material-symbols-outlined');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }
    </script>
</body>
</html>