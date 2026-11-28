@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — LaporHAM')

@section('content')
<div class="py-12 md:py-16 px-6">
    <div class="max-w-5xl mx-auto bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Branding & Legal Panel -->
        <div class="lg:col-span-5 bg-navy text-white p-8 md:p-10 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold tracking-wider uppercase text-slate-200 mb-6">
                    <span class="material-symbols-outlined text-[15px] text-crimson">lock_reset</span>
                    <span>Pemulihan Akun</span>
                </div>
                <h1 class="font-display text-2xl md:text-3xl font-extrabold tracking-tight leading-snug">
                    Pulihkan Akses Akun <span class="text-crimson">LaporHAM</span>
                </h1>
                <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                    Untuk melindungi privasi pelapor, sistem tidak mengungkapkan apakah suatu alamat email terdaftar atau tidak (anti-enumeration protection).
                </p>

                <div class="mt-8 p-4 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300 leading-relaxed">
                    Tautan pemulihan hanya berlaku selama 60 menit dan hanya dapat digunakan satu kali.
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 text-xs text-slate-400">
                &copy; 2026 LaporHAM &bull; Keamanan Pemulihan Kredensial
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="lg:col-span-7 p-8 md:p-12 flex flex-col justify-center">
            <div class="mb-7">
                <h2 class="font-display text-2xl font-bold text-navy">Lupa Kata Sandi?</h2>
                <p class="text-sm text-slate-500 mt-1">Masukkan alamat email akun Anda untuk menerima tautan pengaturan ulang kata sandi.</p>
            </div>

            @if(session('demo_reset_link'))
                <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                    <div class="flex items-center gap-2 font-semibold text-xs uppercase tracking-wider mb-1.5">
                        <span class="material-symbols-outlined text-[16px]">developer_mode</span>
                        <span>Simulasi Localhost (Tanpa SMTP)</span>
                    </div>
                    <p class="text-xs text-amber-800 mb-2">Gunakan tautan reset berikut untuk melanjutkan uji coba di localhost:</p>
                    <a href="{{ session('demo_reset_link') }}"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-crimson underline break-all">
                        {{ session('demo_reset_link') }}
                    </a>
                </div>
            @endif

            <form action="{{ Route::has('password.email') ? route('password.email') : url('/forgot-password') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-navy mb-2">Alamat Email Terdaftar</label>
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

                <button type="submit"
                        class="w-full h-11 rounded-xl bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-sm inline-flex items-center justify-center gap-2 transition">
                    <span class="material-symbols-outlined text-[18px]">mark_email_read</span>
                    <span>Kirim Tautan Pemulihan</span>
                </button>
            </form>

            <p class="mt-8 pt-6 border-t border-slate-100 text-center text-sm text-slate-600">
                Ingat kata sandi Anda?
                <a href="{{ route('login') }}" class="font-semibold text-crimson hover:text-crimson-dark transition-colors">
                    Kembali ke Halaman Masuk
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
