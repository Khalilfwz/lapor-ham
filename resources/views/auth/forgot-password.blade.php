@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — LaporHAM')

@section('content')
<div class="py-12 md:py-16 px-4 sm:px-6">
    <div class="max-w-5xl mx-auto bg-white border border-[#e2e8f0] rounded-2xl shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12" data-reveal>

        <!-- Left Branding & Legal Panel -->
        <div class="lg:col-span-5 bg-[#131b2e] text-white p-8 md:p-10 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold tracking-wider uppercase text-slate-200 mb-6">
                    <span class="material-symbols-outlined text-[15px] text-[#bb0112]" aria-hidden="true">lock_reset</span>
                    <span>Pemulihan Akun</span>
                </div>
                <h1 class="font-display text-2xl md:text-3xl font-extrabold tracking-tight leading-snug">
                    Pulihkan Akses Akun <span class="text-[#bb0112]">LaporHAM</span>
                </h1>
                <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                    Untuk melindungi privasi pelapor, sistem tidak mengungkapkan apakah suatu alamat email terdaftar atau tidak (anti-enumeration protection).
                </p>

                <div class="mt-8 p-4 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300 leading-relaxed">
                    Tautan pemulihan hanya berlaku selama 60 menit dan hanya dapat digunakan satu kali.
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 text-xs text-slate-300">
                &copy; 2026 LaporHAM &bull; Keamanan Pemulihan Kredensial
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="lg:col-span-7 p-8 md:p-12 flex flex-col justify-center">
            <div class="mb-7">
                <h2 class="font-display text-2xl font-bold text-[#131b2e]">Lupa Kata Sandi?</h2>
                <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                    Masukkan alamat email akun Anda untuk menerima tautan pengaturan ulang kata sandi.
                </p>
            </div>

            @if(session('status'))
                <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-sm" role="status">
                    <span class="material-symbols-outlined text-emerald-700 text-[20px] mt-0.5" aria-hidden="true">check_circle</span>
                    <p class="text-xs sm:text-sm font-medium leading-relaxed">{{ session('status') }}</p>
                </div>
            @endif

            @if(session('demo_reset_link'))
                <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 shadow-sm">
                    <div class="flex items-center gap-2 font-semibold text-xs uppercase tracking-wider mb-1.5">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">developer_mode</span>
                        <span>Simulasi Localhost (Tanpa SMTP)</span>
                    </div>
                    <p class="text-xs text-amber-900 mb-2">Gunakan tautan reset berikut untuk melanjutkan uji coba di localhost:</p>
                    <a href="{{ session('demo_reset_link') }}"
                       class="inline-flex items-center text-xs font-semibold text-[#bb0112] hover:text-[#9e010f] underline underline-offset-2 break-all rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                        {{ session('demo_reset_link') }}
                    </a>
                </div>
            @endif

            <form action="{{ Route::has('password.email') ? route('password.email') : url('/forgot-password') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-[#131b2e] mb-2">Alamat Email Terdaftar</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span>
                        </span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="nama@email.com"
                               class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-slate-300 bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-[#bb0112]">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#9e010f] shadow-sm shadow-[#bb0112]/25 hover:shadow-md hover:shadow-[#bb0112]/35 active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    Kirim Tautan Pemulihan
                </button>
            </form>

            <p class="mt-8 pt-6 border-t border-slate-100 text-center text-sm text-slate-600">
                Ingat kata sandi Anda?
                <a href="{{ route('login') }}" class="font-semibold text-[#bb0112] hover:text-[#9e010f] rounded px-1 py-0.5 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                    Kembali ke Halaman Masuk
                </a>
            </p>
        </div>
    </div>
</div>
@endsection