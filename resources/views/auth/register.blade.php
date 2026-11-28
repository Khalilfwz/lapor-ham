@extends('layouts.app')

@section('title', 'Daftar Akun Warga — LaporHAM')

@section('content')
<div class="py-12 md:py-16 px-4 sm:px-6">
    <div class="max-w-5xl mx-auto bg-white border border-[#e2e8f0] rounded-2xl shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12" data-reveal>

        <!-- Left Branding & Legal Panel -->
        <div class="lg:col-span-5 bg-[#131b2e] text-white p-8 md:p-10 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold tracking-wider uppercase text-slate-200 mb-6">
                    <span class="material-symbols-outlined text-[15px] text-[#bb0112]" aria-hidden="true">how_to_reg</span>
                    <span>Registrasi Warga</span>
                </div>
                <h1 class="font-display text-2xl md:text-3xl font-extrabold tracking-tight leading-snug">
                    Bergabung Bersama <span class="text-[#bb0112]">LaporHAM</span>
                </h1>
                <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                    Buat akun pelapor resmi untuk mengajukan pengaduan pelanggaran HAM, melampirkan bukti secara aman, dan melacak tindak lanjut secara langsung.
                </p>

                <ul class="mt-8 space-y-4 text-xs text-slate-300">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[18px] text-[#bb0112] shrink-0" aria-hidden="true">gavel</span>
                        <span>Dijamin kerahasiaannya dan hanya diakses oleh Anda dan Verifikator berwenang.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[18px] text-[#bb0112] shrink-0" aria-hidden="true">password</span>
                        <span>Gunakan kata sandi kuat (minimal 8 karakter dengan huruf besar, huruf kecil, dan angka).</span>
                    </li>
                </ul>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 text-xs text-slate-300">
                &copy; 2026 LaporHAM &bull; Keamanan Informasi &amp; Perlindungan Pelapor
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="lg:col-span-7 p-8 md:p-12 flex flex-col justify-center">
            <div class="mb-7">
                <h2 class="font-display text-2xl font-bold text-[#131b2e]">Buat Akun Baru</h2>
                <p class="text-sm text-slate-600 mt-1">Lengkapi data diri dasar Anda untuk mulai membuat laporan.</p>
            </div>

            <form action="{{ route('register.post') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-[#131b2e] mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
                        </span>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="name"
                               placeholder="Nama lengkap sesuai identitas"
                               class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-slate-300 bg-slate-50/50 text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                    </div>
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-[#bb0112]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-[#131b2e] mb-2">Alamat Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span>
                        </span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="email"
                               placeholder="nama@email.com"
                               class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-slate-300 bg-slate-50/50 text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-[#bb0112]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-[#131b2e] mb-2">Kata Sandi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
                        </span>
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
                               class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border border-slate-300 bg-slate-50/50 text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                        <button type="button"
                                data-toggle-password="password"
                                aria-label="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-[#bb0112]">{{ $message }}</p>
                    @enderror

                    <!-- Password Strength Progress & Live Criteria Card -->
                    <div class="mt-3 rounded-xl bg-slate-50/90 border border-slate-200/80 p-3.5 space-y-2.5">
                        <!-- Dynamic Character Progress Bar & Counter -->
                        <div>
                            <div class="h-1.5 w-full bg-slate-200 rounded-full overflow-hidden">
                                <div id="password-progress-bar"
                                     class="h-full w-0 bg-[#bb0112] rounded-full transition-all duration-300 ease-out"></div>
                            </div>
                            <div class="mt-1.5 flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-600">
                                    Kriteria Keamanan Kata Sandi
                                </span>
                                <span id="password-char-counter" class="text-[11px] font-medium text-slate-500 tabular-nums transition-colors">
                                    0 / 8 karakter
                                </span>
                            </div>
                        </div>

                        <!-- Live Interactive Password Criteria Checklist -->
                        <ul class="space-y-1.5 text-xs pt-1 border-t border-slate-200/70" aria-live="polite">
                            <li id="rule-length" class="flex items-center gap-2 text-slate-500 transition-colors">
                                <span class="rule-icon material-symbols-outlined text-[16px] text-slate-400 shrink-0 transition-colors" aria-hidden="true">radio_button_unchecked</span>
                                <span class="rule-text">Minimal 8 karakter.</span>
                            </li>
                            <li id="rule-case" class="flex items-center gap-2 text-slate-500 transition-colors">
                                <span class="rule-icon material-symbols-outlined text-[16px] text-slate-400 shrink-0 transition-colors" aria-hidden="true">radio_button_unchecked</span>
                                <span class="rule-text">Mengandung minimal satu huruf besar (A–Z) dan satu huruf kecil (a–z).</span>
                            </li>
                            <li id="rule-number" class="flex items-center gap-2 text-slate-500 transition-colors">
                                <span class="rule-icon material-symbols-outlined text-[16px] text-slate-400 shrink-0 transition-colors" aria-hidden="true">radio_button_unchecked</span>
                                <span class="rule-text">Mengandung minimal satu angka (0–9).</span>
                            </li>
                            <li id="rule-match" class="flex items-center gap-2 text-slate-500 transition-colors">
                                <span class="rule-icon material-symbols-outlined text-[16px] text-slate-400 shrink-0 transition-colors" aria-hidden="true">radio_button_unchecked</span>
                                <span class="rule-text">Konfirmasi kata sandi cocok.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-[#131b2e] mb-2">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
                        </span>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               required
                               autocomplete="new-password"
                               placeholder="Ulangi kata sandi"
                               class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border border-slate-300 bg-slate-50/50 text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                        <button type="button"
                                data-toggle-password="password_confirmation"
                                aria-label="Tampilkan konfirmasi kata sandi"
                                class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#9e010f] shadow-sm shadow-[#bb0112]/25 hover:shadow-md hover:shadow-[#bb0112]/35 active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    Daftar Akun Warga
                </button>
            </form>

            <p class="mt-8 pt-6 border-t border-slate-100 text-center text-sm text-slate-600">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#bb0112] hover:text-[#99000e] rounded px-1 py-0.5 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePassword);
            const icon = btn.querySelector('.material-symbols-outlined');
            if (!input || !icon) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.textContent = isHidden ? 'visibility_off' : 'visibility';
        });
    });

    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    const progressBar = document.getElementById('password-progress-bar');
    const charCounter = document.getElementById('password-char-counter');

    const rules = {
        length: document.getElementById('rule-length'),
        case: document.getElementById('rule-case'),
        number: document.getElementById('rule-number'),
        match: document.getElementById('rule-match'),
    };

    const updateRuleRow = (el, passed) => {
        if (!el) return;
        const icon = el.querySelector('.rule-icon');
        el.classList.toggle('text-slate-800', passed);
        el.classList.toggle('font-medium', passed);
        el.classList.toggle('text-slate-500', !passed);

        if (icon) {
            icon.textContent = passed ? 'check_circle' : 'radio_button_unchecked';
            icon.classList.toggle('text-emerald-600', passed);
            icon.classList.toggle('text-slate-400', !passed);
        }
    };

    const evaluatePassword = () => {
        if (!passwordInput || !confirmInput) return;

        const val = passwordInput.value;
        const confirmVal = confirmInput.value;
        const len = val.length;

        const hasLength = len >= 8;
        const hasCase = /[A-Z]/.test(val) && /[a-z]/.test(val);
        const hasNumber = /[0-9]/.test(val);
        const hasMatch = len > 0 && val === confirmVal;
        const allSatisfied = hasLength && hasCase && hasNumber && hasMatch;

        updateRuleRow(rules.length, hasLength);
        updateRuleRow(rules.case, hasCase);
        updateRuleRow(rules.number, hasNumber);
        updateRuleRow(rules.match, hasMatch);

        if (progressBar) {
            const percent = Math.min((len / 8) * 100, 100);
            progressBar.style.width = `${percent}%`;
            progressBar.classList.toggle('bg-emerald-500', allSatisfied);
            progressBar.classList.toggle('bg-[#bb0112]', !allSatisfied);
        }

        if (charCounter) {
            charCounter.textContent = `${len} / 8 karakter`;
            charCounter.classList.toggle('text-emerald-600', allSatisfied);
            charCounter.classList.toggle('font-semibold', allSatisfied);
            charCounter.classList.toggle('text-slate-500', !allSatisfied);
        }
    };

    if (passwordInput && confirmInput) {
        passwordInput.addEventListener('input', evaluatePassword);
        confirmInput.addEventListener('input', evaluatePassword);
        evaluatePassword();
    }
});
</script>
@endpush