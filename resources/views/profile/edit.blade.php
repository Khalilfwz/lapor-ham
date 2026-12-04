@extends('layouts.app')

@section('title', 'Pengaturan Profil — LaporHAM')

@push('styles')
<style>
    @media (prefers-reduced-motion: reduce) {
        [data-reveal] {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="bg-[#131b2e] text-white py-12 border-b border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4" data-reveal>
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold uppercase tracking-wider text-slate-200 mb-3">
                <span class="material-symbols-outlined text-[15px] text-[#bb0112]" aria-hidden="true">manage_accounts</span>
                <span>Pengaturan Akun</span>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight">Profil &amp; Keamanan Akun</h1>
            <p class="text-slate-300 mt-1.5 text-sm leading-relaxed">
                Perbarui informasi kontak, kata sandi, atau kelola penghapusan akun Anda.
            </p>
        </div>

        <div class="px-4 py-3 rounded-xl bg-white/10 border border-white/15 text-xs shrink-0">
            <span class="block text-slate-300">Peran Akun</span>
            <span class="font-display font-bold text-sm text-white uppercase tracking-wider mt-0.5 block">
                {{ auth()->user()->role === 'admin' ? 'Verifikator HAM (Admin)' : 'Warga Pelapor' }}
            </span>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10 space-y-8">

    <!-- Card 1: Update Profile -->
    <section aria-labelledby="profile-info-heading" data-reveal
             class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 md:p-8 hover:border-slate-300 transition-colors duration-200">
        <div class="flex items-start gap-3.5 pb-5 mb-6 border-b border-slate-100">
            <span class="w-10 h-10 rounded-xl bg-[#131b2e]/5 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
            </span>
            <div>
                <h2 id="profile-info-heading" class="font-display text-lg font-bold text-[#131b2e]">Informasi Profil</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Perbarui nama lengkap, alamat email, dan nomor telepon aktif Anda.</p>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-semibold text-[#131b2e] mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
                        </span>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $user->name ?? auth()->user()->name) }}"
                               required
                               autocomplete="name"
                               class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-slate-300 bg-[#f8fafc] text-sm text-[#131b2e] focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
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
                               value="{{ old('email', $user->email ?? auth()->user()->email) }}"
                               required
                               autocomplete="email"
                               class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-slate-300 bg-[#f8fafc] text-sm text-[#131b2e] focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-[#bb0112]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-[#131b2e] mb-2">Nomor Telepon</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>
                    </span>
                    <input type="text"
                           id="phone"
                           name="phone"
                           value="{{ old('phone', $user->phone ?? auth()->user()->phone) }}"
                           autocomplete="tel"
                           placeholder="Contoh: 081234567890"
                           class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-slate-300 bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                </div>
                @error('phone')
                    <p class="mt-1.5 text-xs font-medium text-[#bb0112]">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                        class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#131b2e] border border-[#0f172a] hover:bg-[#1e293b] shadow-sm hover:shadow active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </section>

    <!-- Card 2: Change Password -->
    <section aria-labelledby="password-security-heading" data-reveal data-delay="100"
             class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 md:p-8 hover:border-slate-300 transition-colors duration-200">
        <div class="flex items-start gap-3.5 pb-5 mb-6 border-b border-slate-100">
            <span class="w-10 h-10 rounded-xl bg-[#131b2e]/5 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
            </span>
            <div>
                <h2 id="password-security-heading" class="font-display text-lg font-bold text-[#131b2e]">Ubah Kata Sandi</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5 leading-relaxed">
                    Gunakan minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, dan angka untuk menjaga keamanan akun.
                </p>
            </div>
        </div>

        <form action="{{ Route::has('profile.password') ? route('profile.password') : (Route::has('profile.password.update') ? route('profile.password.update') : url('/profil/password')) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-semibold text-[#131b2e] mb-2">Kata Sandi Saat Ini</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
                    </span>
                    <input type="password"
                           id="current_password"
                           name="current_password"
                           required
                           autocomplete="current_password"
                           placeholder="Masukkan kata sandi saat ini"
                           class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border border-slate-300 bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                    <button type="button"
                            data-toggle-password="current_password"
                            aria-label="Tampilkan kata sandi saat ini"
                            class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                    </button>
                </div>
                @error('current_password')
                    <p class="mt-1.5 text-xs font-medium text-[#bb0112]">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="new_password" class="block text-sm font-semibold text-[#131b2e] mb-2">Kata Sandi Baru</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">key</span>
                        </span>
                        <input type="password"
                               id="new_password"
                               name="password"
                               required
                               autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
                               class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border border-slate-300 bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                        <button type="button"
                                data-toggle-password="new_password"
                                aria-label="Tampilkan kata sandi baru"
                                class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-semibold text-[#131b2e] mb-2">Konfirmasi Kata Sandi Baru</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">key</span>
                        </span>
                        <input type="password"
                               id="new_password_confirmation"
                               name="password_confirmation"
                               required
                               autocomplete="new-password"
                               placeholder="Ulangi kata sandi baru"
                               class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border border-slate-300 bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                        <button type="button"
                                data-toggle-password="new_password_confirmation"
                                aria-label="Tampilkan konfirmasi kata sandi baru"
                                class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                        class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#131b2e] border border-[#0f172a] hover:bg-[#1e293b] shadow-sm hover:shadow active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    Perbarui Kata Sandi
                </button>
            </div>
        </form>
    </section>

    <!-- Card 3: Danger Zone (Delete Account) -->
    <section aria-labelledby="danger-zone-heading" data-reveal data-delay="200"
             class="bg-red-50/40 border border-red-200 rounded-2xl shadow-sm p-6 md:p-8">
        <div class="flex items-start gap-3.5 pb-5 mb-6 border-b border-red-200/70">
            <span class="w-10 h-10 rounded-xl bg-red-100 border border-red-200 text-[#bb0112] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">delete_forever</span>
            </span>
            <div>
                <h2 id="danger-zone-heading" class="font-display text-lg font-bold text-[#bb0112]">Zona Berbahaya — Hapus Akun</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5 leading-relaxed">
                    Menghapus akun akan menghapus permanen seluruh data profil serta riwayat laporan Anda dan tidak dapat dibatalkan.
                </p>
            </div>
        </div>

        <form action="{{ route('profile.destroy') }}" method="POST" class="space-y-5">
            @csrf
            @method('DELETE')

            <div>
                <label for="delete_password" class="block text-sm font-semibold text-[#131b2e] mb-2">
                    Konfirmasi Kata Sandi untuk Menghapus Akun
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
                    </span>
                    <input type="password"
                           id="delete_password"
                           name="current_password"
                           required
                           autocomplete="current_password"
                           placeholder="Masukkan kata sandi Anda untuk konfirmasi"
                           class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border border-red-200 bg-white text-sm text-[#131b2e] placeholder:text-slate-400 focus:border-[#bb0112] focus:ring-2 focus:ring-[#bb0112]/15 outline-none transition-all duration-200">
                    <button type="button"
                            data-toggle-password="delete_password"
                            aria-label="Tampilkan kata sandi konfirmasi hapus akun"
                            class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#bb0112] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                    </button>
                </div>
                @error('current_password', 'userDeletion')
                    <p class="mt-1.5 text-xs font-medium text-[#bb0112]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between flex-wrap gap-4 pt-1">
                <label class="inline-flex items-center gap-2.5 text-xs sm:text-sm font-medium text-red-900 cursor-pointer select-none min-h-[44px]">
                    <input type="checkbox" required class="w-4 h-4 rounded border-red-300 text-[#bb0112] focus:ring-[#bb0112]">
                    <span>Saya memahami bahwa penghapusan akun bersifat permanen.</span>
                </label>

                <button type="submit"
                        class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#9e010f] shadow-sm shadow-[#bb0112]/25 hover:shadow-md hover:shadow-[#bb0112]/30 active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    Hapus Akun Permanen
                </button>
            </div>
        </form>
    </section>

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