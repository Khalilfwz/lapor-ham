@extends('layouts.app')

@section('title', 'Masuk Akun — LaporHAM')

@section('content')
<div class="py-12 md:py-16 px-6">
    <div class="max-w-5xl mx-auto bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Branding & Legal Panel -->
        <div class="lg:col-span-5 bg-navy text-white p-8 md:p-10 flex flex-col justify-between relative overflow-hidden">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold tracking-wider uppercase text-slate-200 mb-6">
                    <span class="material-symbols-outlined text-[15px] text-crimson">verified_user</span>
                    <span>Akses Terproteksi</span>
                </div>
                <h1 class="font-display text-2xl md:text-3xl font-extrabold tracking-tight leading-snug">
                    Masuk ke Portal <span class="text-crimson">LaporHAM</span>
                </h1>
                <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                    Pantau perkembangan tiket pengaduan HAM Anda, kelola laporan, dan ikuti proses verifikasi resmi secara transparan.
                </p>

                <ul class="mt-8 space-y-4 text-xs text-slate-300">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[18px] text-crimson shrink-0">lock</span>
                        <span>Otentikasi sesi terenkripsi &amp; kontrol akses berbasis peran (RBAC).</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[18px] text-crimson shrink-0">policy</span>
                        <span>Identitas pelapor dilindungi sesuai standar perlindungan saksi &amp; pelapor.</span>
                    </li>
                </ul>
            </div>

            <div class="relative z-10 mt-10 pt-6 border-t border-white/10 text-xs text-slate-400">
                &copy; 2026 LaporHAM &bull; Pilar Hukum, Demokrasi &amp; HAM Asta Cipta
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="lg:col-span-7 p-8 md:p-12 flex flex-col justify-center">
            <div class="mb-7">
                <h2 class="font-display text-2xl font-bold text-navy">Selamat Datang Kembali</h2>
                <p class="text-sm text-slate-500 mt-1">Masukkan email dan kata sandi akun LaporHAM Anda.</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-navy mb-2">Alamat Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">mail</span>
                        </span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="nama@email.com"
                               class="w-full h-11 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-semibold text-navy">Kata Sandi</label>
                        <a href="{{ Route::has('password.request') ? route('password.request') : url('/forgot-password') }}"
                           class="text-xs font-semibold text-crimson hover:text-crimson-dark transition-colors">
                            Lupa kata sandi?
                        </a>
                    </div>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">lock</span>
                        </span>
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan kata sandi"
                               class="w-full h-11 pl-11 pr-11 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                        <button type="button"
                                data-toggle-password="password"
                                aria-label="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-navy transition-colors">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-crimson focus:ring-crimson">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full h-11 rounded-xl bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-sm inline-flex items-center justify-center gap-2 transition">
                    <span class="material-symbols-outlined text-[18px]">login</span>
                    <span>Masuk ke Portal</span>
                </button>
            </form>

            <p class="mt-8 pt-6 border-t border-slate-100 text-center text-sm text-slate-600">
                Belum memiliki akun warga?
                <a href="{{ route('register') }}" class="font-semibold text-crimson hover:text-crimson-dark transition-colors">
                    Daftar Sekarang
                </a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
</script>
@endpush
