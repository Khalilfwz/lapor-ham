@extends('layouts.app')

@section('title', 'Masuk & Daftar — Portal LaporHAM')

@php
    $isRegisterDefault = (($activeTab ?? null) === 'register')
        || request()->routeIs('register')
        || old('_auth_mode') === 'register';
@endphp

@section('content')
    <div class="max-w-5xl mx-auto px-6 py-10 sm:py-14" data-reveal>
        <div class="bg-white rounded-2xl border border-border-subtle shadow-lg overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- Left Institutional Panel -->
            <aside class="lg:col-span-5 bg-navy text-white p-8 flex flex-col justify-between gap-8 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-navy-light border border-slate-700 text-xs font-semibold uppercase tracking-wider text-slate-200 mb-6">
                        <span class="material-symbols-outlined text-[15px] text-red-400">verified_user</span>
                        <span>Asta Cipta Civic Portal</span>
                    </div>
                    <h1 class="font-display font-bold text-2xl sm:text-3xl leading-snug text-white">
                        Saluran Resmi Perlindungan Hak Asasi Warga
                    </h1>
                    <p class="text-sm text-slate-300 mt-3 leading-relaxed">
                        Masuk untuk menyampaikan laporan pengaduan pelanggaran HAM, melampirkan bukti pendukung, dan memantau perkembangan verifikasi secara langsung.
                    </p>
                </div>

                <div class="relative z-10 space-y-4">
                    <div class="p-4 rounded-xl bg-navy-light border border-slate-700/80 flex items-start gap-3">
                        <span class="material-symbols-outlined text-red-400 text-[22px] shrink-0 mt-0.5">shield</span>
                        <div>
                            <h2 class="text-sm font-semibold text-white">Perlindungan Saksi &amp; Korban</h2>
                            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                                Mengacu pada amanat Pasal 28G (1) UUD 1945 dan UU No. 31/2014 tentang Perlindungan Saksi dan Korban.
                            </p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400">© 2026 LaporHAM RI. Seluruh hak cipta dilindungi.</p>
                </div>
            </aside>

            <!-- Right Auth Form Panel -->
            <div class="lg:col-span-7 p-6 sm:p-8 lg:p-10 flex flex-col gap-6">
                <!-- Crisp Tab Switcher -->
                <div class="bg-surface p-1 rounded-xl border border-border-subtle grid grid-cols-2 gap-1">
                    <button
                        type="button"
                        id="tab-login-btn"
                        onclick="switchMode('login')"
                        class="py-2.5 px-4 rounded-lg text-sm font-semibold flex items-center justify-center gap-2 transition-all duration-200 {{ $isRegisterDefault ? 'text-slate-600 hover:text-[#131b2e]' : 'bg-white text-[#131b2e] shadow-sm border border-border-subtle' }}"
                    >
                        <span class="material-symbols-outlined text-[18px] {{ $isRegisterDefault ? '' : 'text-[#bb0112]' }}">lock_open</span>
                        <span>Masuk Portal</span>
                    </button>
                    <button
                        type="button"
                        id="tab-register-btn"
                        onclick="switchMode('register')"
                        class="py-2.5 px-4 rounded-lg text-sm font-semibold flex items-center justify-center gap-2 transition-all duration-200 {{ $isRegisterDefault ? 'bg-white text-[#131b2e] shadow-sm border border-border-subtle' : 'text-slate-600 hover:text-[#131b2e]' }}"
                    >
                        <span class="material-symbols-outlined text-[18px] {{ $isRegisterDefault ? 'text-[#bb0112]' : '' }}">person_add</span>
                        <span>Daftar Akun Baru</span>
                    </button>
                </div>

                <!-- LOGIN VIEW -->
                <div id="login-view" class="{{ $isRegisterDefault ? 'hidden opacity-0' : 'opacity-100' }} flex flex-col gap-5 transition-opacity duration-300">
                    <div>
                        <h2 class="font-display font-bold text-xl text-navy">Masuk ke Akun LaporHAM</h2>
                        <p class="text-sm text-slate-500 mt-1">Gunakan alamat email dan kata sandi terdaftar Anda.</p>
                    </div>

                    <form action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-4">
                        @csrf
                        <input type="hidden" name="_auth_mode" value="login" />

                        <div class="flex flex-col gap-1.5">
                            <label for="login-email" class="text-sm font-semibold text-navy">Alamat Email</label>
                            <div class="relative">
                                <span class="material-symbols-outlined text-slate-400 text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">mail</span>
                                <input
                                    id="login-email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    required
                                    class="w-full pl-11 pr-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                                />
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="login-password" class="text-sm font-semibold text-navy">Kata Sandi</label>
                            <div class="relative">
                                <span class="material-symbols-outlined text-slate-400 text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">key</span>
                                <input
                                    id="login-password"
                                    name="password"
                                    type="password"
                                    placeholder="••••••••"
                                    required
                                    class="w-full pl-11 pr-11 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                                />
                                <button type="button" onclick="togglePasswordVisibility('login-password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-navy p-1 transition-colors">
                                    <span class="material-symbols-outlined text-[19px]">visibility</span>
                                </button>
                            </div>
                        </div>

                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-slate-300 text-navy focus:ring-navy" />
                            <span class="text-sm text-slate-600">Ingat perangkat ini</span>
                        </label>

                        <button type="submit" class="w-full py-3 px-5 rounded-lg bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-sm hover:shadow active:scale-[0.99] transition-all duration-200 flex items-center justify-center gap-2">
                            <span>Masuk Sekarang</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>
                    </form>

                    <!-- Quick Public Ticket Search Shortcut -->
                    <form action="{{ route('home') }}" method="GET" class="p-4 rounded-xl bg-surface border border-border-subtle flex flex-col gap-2.5">
                        <span class="text-xs font-semibold text-navy flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-crimson text-[17px]">tag</span>
                            Cek Status Tiket Tanpa Login
                        </span>
                        <div class="flex gap-2">
                            <input name="q" type="text" required placeholder="Contoh: LHM-2026-001" class="flex-1 px-3 py-2 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200" />
                            <button type="submit" class="px-4 py-2 rounded-lg bg-navy hover:bg-navy-light text-white text-xs font-semibold transition-colors whitespace-nowrap">
                                Lacak
                            </button>
                        </div>
                    </form>
                </div>

                <!-- REGISTER VIEW -->
                <div id="register-view" class="{{ $isRegisterDefault ? 'opacity-100' : 'hidden opacity-0' }} flex flex-col gap-5 transition-opacity duration-300">
                    <div>
                        <h2 class="font-display font-bold text-xl text-navy">Daftar Akun Warga LaporHAM</h2>
                        <p class="text-sm text-slate-500 mt-1">Buat akun pelapor untuk mengirim aduan dan memantau prosesnya.</p>
                    </div>

                    <form action="{{ route('register.post') }}" method="POST" class="flex flex-col gap-4">
                        @csrf
                        <input type="hidden" name="_auth_mode" value="register" />

                        <div class="flex flex-col gap-1.5">
                            <label for="reg-name" class="text-sm font-semibold text-navy">Nama Lengkap</label>
                            <div class="relative">
                                <span class="material-symbols-outlined text-slate-400 text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">badge</span>
                                <input
                                    id="reg-name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    placeholder="Contoh: Budi Santoso"
                                    required
                                    class="w-full pl-11 pr-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                                />
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="reg-email" class="text-sm font-semibold text-navy">Alamat Email Aktif</label>
                            <div class="relative">
                                <span class="material-symbols-outlined text-slate-400 text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">mail</span>
                                <input
                                    id="reg-email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    required
                                    class="w-full pl-11 pr-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label for="reg-password" class="text-sm font-semibold text-navy">Kata Sandi</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined text-slate-400 text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">lock</span>
                                    <input
                                        id="reg-password"
                                        name="password"
                                        type="password"
                                        placeholder="••••••••"
                                        required
                                        class="w-full pl-11 pr-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                                    />
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="reg-confirm-password" class="text-sm font-semibold text-navy">Konfirmasi Sandi</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined text-slate-400 text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">check_circle</span>
                                    <input
                                        id="reg-confirm-password"
                                        name="password_confirmation"
                                        type="password"
                                        placeholder="••••••••"
                                        required
                                        class="w-full pl-11 pr-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                                    />
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3 px-5 rounded-lg bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-sm hover:shadow active:scale-[0.99] transition-all duration-200 flex items-center justify-center gap-2">
                            <span>Buat Akun Sekarang</span>
                            <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function switchMode(mode) {
        const loginView = document.getElementById('login-view');
        const registerView = document.getElementById('register-view');
        const tabLoginBtn = document.getElementById('tab-login-btn');
        const tabRegisterBtn = document.getElementById('tab-register-btn');

        const activeClass = "py-2.5 px-4 rounded-lg text-sm font-semibold flex items-center justify-center gap-2 transition-all duration-200 bg-white text-[#131b2e] shadow-sm border border-border-subtle";
        const inactiveClass = "py-2.5 px-4 rounded-lg text-sm font-semibold flex items-center justify-center gap-2 transition-all duration-200 text-slate-600 hover:text-[#131b2e]";

        if (mode === 'register') {
            loginView.classList.add('hidden', 'opacity-0');
            loginView.classList.remove('opacity-100');
            registerView.classList.remove('hidden');
            requestAnimationFrame(() => {
                registerView.classList.remove('opacity-0');
                registerView.classList.add('opacity-100');
            });

            tabRegisterBtn.className = activeClass;
            tabLoginBtn.className = inactiveClass;
            tabRegisterBtn.querySelector('.material-symbols-outlined').classList.add('text-[#bb0112]');
            tabLoginBtn.querySelector('.material-symbols-outlined').classList.remove('text-[#bb0112]');
        } else {
            registerView.classList.add('hidden', 'opacity-0');
            registerView.classList.remove('opacity-100');
            loginView.classList.remove('hidden');
            requestAnimationFrame(() => {
                loginView.classList.remove('opacity-0');
                loginView.classList.add('opacity-100');
            });

            tabLoginBtn.className = activeClass;
            tabRegisterBtn.className = inactiveClass;
            tabLoginBtn.querySelector('.material-symbols-outlined').classList.add('text-[#bb0112]');
            tabRegisterBtn.querySelector('.material-symbols-outlined').classList.remove('text-[#bb0112]');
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
@endpush