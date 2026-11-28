@extends('layouts.app')

@section('title', 'Verifikasi MFA Admin — LaporHAM')

@section('content')
<div class="py-12 md:py-16 px-6">
    <div class="max-w-5xl mx-auto bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12" data-reveal>

        <!-- Left Branding & Security Panel -->
        <div class="lg:col-span-5 bg-[#131b2e] text-white p-8 md:p-10 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold tracking-wider uppercase text-slate-200 mb-6">
                    <span class="material-symbols-outlined text-[15px] text-[#bb0112]">security</span>
                    <span>2-Step Verification (A07:2025)</span>
                </div>
                <h1 class="font-display text-2xl md:text-3xl font-extrabold tracking-tight leading-snug">
                    Otentikasi Ganda <span class="text-[#bb0112]">Verifikator HAM</span>
                </h1>
                <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                    Akses ke Dashboard Verifikator dan Log Keamanan memerlukan verifikasi kode OTP 6 digit guna mencegah penyalahgunaan akun istimewa.
                </p>

                <ul class="mt-8 space-y-4 text-xs text-slate-300">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[18px] text-[#bb0112] shrink-0">timer</span>
                        <span>Kode OTP berlaku untuk sesi verifikasi aktif dan langsung dihapus setelah tervalidasi.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[18px] text-[#bb0112] shrink-0">history</span>
                        <span>Setiap percobaan verifikasi MFA dicatat ke dalam tabel audit <code class="text-white">security_logs</code>.</span>
                    </li>
                </ul>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 text-xs text-slate-400">
                &copy; 2026 LaporHAM &bull; Multi-Factor Authentication Gate
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="lg:col-span-7 p-8 md:p-12 flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="font-display text-2xl font-bold text-[#131b2e]">Masukkan Kode OTP</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Verifikasi identitas Anda untuk akun <span class="font-semibold text-[#131b2e]">{{ auth()->user()->email }}</span>.
                </p>
            </div>

            @php
                $persistentOtp = session('admin_mfa_code') ?? session('mfa_simulation_code');
            @endphp

            @if($persistentOtp)
                <div class="mb-6 p-4 rounded-xl bg-amber-50/90 border border-amber-300/80 shadow-xs">
                    <div class="flex items-center justify-between gap-3 flex-wrap">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-[#131b2e] text-amber-300 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[18px]">developer_mode</span>
                            </span>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-[#131b2e]">
                                    Simulasi OTP Localhost (Aktif di Sesi)
                                </p>
                                <p class="text-xs text-amber-900">
                                    Gunakan kode 6 digit ini walaupun halaman di-refresh:
                                </p>
                            </div>
                        </div>

                        <span class="px-3.5 py-1.5 rounded-lg bg-[#131b2e] text-white font-mono text-base font-bold tracking-[0.25em] select-all shadow-xs">
                            {{ $persistentOtp }}
                        </span>
                    </div>
                </div>
            @endif

            <form action="{{ Route::has('admin.mfa.verify') ? route('admin.mfa.verify') : (Route::has('admin.mfa.post') ? route('admin.mfa.post') : url('/admin/mfa')) }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="otp" class="block text-sm font-semibold text-[#131b2e] mb-2">Kode Verifikasi 6 Digit</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">key</span>
                        </span>
                        <input type="text"
                               id="otp"
                               name="otp"
                               required
                               autofocus
                               maxlength="6"
                               inputmode="numeric"
                               autocomplete="one-time-code"
                               placeholder="••••••"
                               class="w-full h-11 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 font-mono text-base tracking-[0.35em] text-[#131b2e] placeholder:text-slate-400 placeholder:tracking-normal focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/10 outline-none transition">
                    </div>
                </div>

                <button type="submit"
                        class="w-full h-11 rounded-xl bg-[#bb0112] hover:bg-[#99000e] text-white text-sm font-semibold shadow-sm inline-flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    <span>Verifikasi &amp; Masuk Dashboard</span>
                </button>
            </form>

            <div class="mt-7 pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                @if(Route::has('admin.mfa.resend'))
                    <form action="{{ route('admin.mfa.resend') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#131b2e] hover:text-[#bb0112] active:scale-[0.98] transition-all">
                            <span class="material-symbols-outlined text-[16px]">refresh</span>
                            <span>Kirim Ulang Kode OTP</span>
                        </button>
                    </form>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-[#bb0112] active:scale-[0.98] transition-all">
                        <span class="material-symbols-outlined text-[16px]">logout</span>
                        <span>Keluar dari Sesi</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
