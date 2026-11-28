@extends('layouts.app')

@section('title', 'Pengaturan Profil — LaporHAM')

@section('content')
<div class="bg-navy text-white py-12 border-b border-slate-800">
    <div class="max-w-4xl mx-auto px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold uppercase tracking-wider text-slate-200 mb-3">
                <span class="material-symbols-outlined text-[15px] text-crimson">manage_accounts</span>
                <span>Pengaturan Akun</span>
            </div>
            <h1 class="font-display text-3xl font-extrabold tracking-tight">Profil &amp; Keamanan Akun</h1>
            <p class="text-slate-300 mt-1.5 text-sm">Perbarui informasi kontak, kata sandi, atau kelola penghapusan akun Anda.</p>
        </div>

        <div class="px-4 py-3 rounded-xl bg-white/10 border border-white/15 text-xs">
            <span class="block text-slate-300">Peran Akun</span>
            <span class="font-display font-bold text-sm text-white uppercase tracking-wider">
                {{ auth()->user()->role === 'admin' ? 'Verifikator HAM (Admin)' : 'Warga Pelapor' }}
            </span>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-6 py-10 space-y-8">

    <!-- Card 1: Update Profile -->
    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 md:p-8">
        <div class="flex items-start gap-3 pb-5 mb-6 border-b border-slate-100">
            <span class="w-10 h-10 rounded-xl bg-navy/5 border border-slate-200 text-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">person</span>
            </span>
            <div>
                <h2 class="font-display text-lg font-bold text-navy">Informasi Profil</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui nama lengkap, alamat email, dan nomor telepon aktif Anda.</p>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-semibold text-navy mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">person</span>
                        </span>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $user->name ?? auth()->user()->name) }}"
                               required
                               class="w-full h-11 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-navy mb-2">Alamat Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">mail</span>
                        </span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $user->email ?? auth()->user()->email) }}"
                               required
                               class="w-full h-11 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                    </div>
                </div>
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-navy mb-2">Nomor Telepon</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <span class="material-symbols-outlined text-[20px]">call</span>
                    </span>
                    <input type="text"
                           id="phone"
                           name="phone"
                           value="{{ old('phone', $user->phone ?? auth()->user()->phone) }}"
                           placeholder="Contoh: 081234567890"
                           class="w-full h-11 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 h-11 rounded-xl bg-navy hover:bg-navy-light text-white text-sm font-semibold shadow-sm transition">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Simpan Perubahan Profil</span>
                </button>
            </div>
        </form>
    </section>

    <!-- Card 2: Change Password -->
    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 md:p-8">
        <div class="flex items-start gap-3 pb-5 mb-6 border-b border-slate-100">
            <span class="w-10 h-10 rounded-xl bg-navy/5 border border-slate-200 text-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">lock</span>
            </span>
            <div>
                <h2 class="font-display text-lg font-bold text-navy">Ubah Kata Sandi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Gunakan kombinasi huruf besar, kecil, angka, dan simbol agar akun tetap aman.</p>
            </div>
        </div>

        <form action="{{ Route::has('profile.password') ? route('profile.password') : (Route::has('profile.password.update') ? route('profile.password.update') : url('/profil/password')) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-semibold text-navy mb-2">Kata Sandi Saat Ini</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <span class="material-symbols-outlined text-[20px]">lock</span>
                    </span>
                    <input type="password"
                           id="current_password"
                           name="current_password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan kata sandi saat ini"
                           class="w-full h-11 pl-11 pr-11 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                    <button type="button"
                            data-toggle-password="current_password"
                            aria-label="Tampilkan kata sandi saat ini"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-navy transition-colors">
                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="new_password" class="block text-sm font-semibold text-navy mb-2">Kata Sandi Baru</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">key</span>
                        </span>
                        <input type="password"
                               id="new_password"
                               name="password"
                               required
                               autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
                               class="w-full h-11 pl-11 pr-11 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                        <button type="button"
                                data-toggle-password="new_password"
                                aria-label="Tampilkan kata sandi baru"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-navy transition-colors">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-semibold text-navy mb-2">Konfirmasi Kata Sandi Baru</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">key</span>
                        </span>
                        <input type="password"
                               id="new_password_confirmation"
                               name="password_confirmation"
                               required
                               autocomplete="new-password"
                               placeholder="Ulangi kata sandi baru"
                               class="w-full h-11 pl-11 pr-11 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                        <button type="button"
                                data-toggle-password="new_password_confirmation"
                                aria-label="Tampilkan konfirmasi kata sandi baru"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-navy transition-colors">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 h-11 rounded-xl bg-navy hover:bg-navy-light text-white text-sm font-semibold shadow-sm transition">
                    <span class="material-symbols-outlined text-[18px]">lock_reset</span>
                    <span>Perbarui Kata Sandi</span>
                </button>
            </div>
        </form>
    </section>

    <!-- Card 3: Danger Zone (Delete Account) -->
    <section class="bg-red-50/40 border border-red-200 rounded-2xl shadow-sm p-6 md:p-8">
        <div class="flex items-start gap-3 pb-5 mb-6 border-b border-red-200/70">
            <span class="w-10 h-10 rounded-xl bg-red-100 border border-red-200 text-crimson flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">delete_forever</span>
            </span>
            <div>
                <h2 class="font-display text-lg font-bold text-crimson">Zona Berbahaya — Hapus Akun</h2>
                <p class="text-xs text-slate-600 mt-0.5">
                    Menghapus akun akan menghapus permanen seluruh data profil serta riwayat laporan Anda dan tidak dapat dibatalkan.
                </p>
            </div>
        </div>

        <form action="{{ route('profile.destroy') }}" method="POST" class="space-y-5">
            @csrf
            @method('DELETE')

            <div>
                <label for="delete_password" class="block text-sm font-semibold text-navy mb-2">
                    Konfirmasi Kata Sandi untuk Menghapus Akun
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <span class="material-symbols-outlined text-[20px]">lock</span>
                    </span>
                    <input type="password"
                           id="delete_password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan kata sandi Anda untuk konfirmasi"
                           class="w-full h-11 pl-11 pr-11 rounded-xl border border-red-200 bg-white text-sm text-navy placeholder:text-slate-400 focus:border-crimson focus:ring-2 focus:ring-crimson/15 outline-none transition">
                    <button type="button"
                            data-toggle-password="delete_password"
                            aria-label="Tampilkan kata sandi konfirmasi hapus akun"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-crimson transition-colors">
                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between flex-wrap gap-4 pt-1">
                <label class="inline-flex items-center gap-2 text-xs font-medium text-red-900 cursor-pointer">
                    <input type="checkbox" required class="w-4 h-4 rounded border-red-300 text-crimson focus:ring-crimson">
                    <span>Saya memahami bahwa penghapusan akun bersifat permanen.</span>
                </label>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 h-11 rounded-xl bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-sm transition">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                    <span>Hapus Akun Permanen</span>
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
