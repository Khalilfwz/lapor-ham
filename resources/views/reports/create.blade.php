@extends('layouts.app')

@section('title', 'Buat Pengaduan HAM Baru — LaporHAM')

@section('content')
<div class="bg-navy text-white py-12 border-b border-slate-800">
    <div class="max-w-4xl mx-auto px-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold uppercase tracking-wider text-slate-200 mb-4">
            <span class="material-symbols-outlined text-[15px] text-crimson">shield_person</span>
            <span>Kanal Resmi &amp; Terenkripsi</span>
        </div>
        <h1 class="font-display text-3xl md:text-4xl font-extrabold tracking-tight">Buat Pengaduan Baru</h1>
        <p class="text-slate-300 mt-2 text-sm md:text-base max-w-2xl">
            Sampaikan dugaan pelanggaran hak asasi manusia atau aspirasi demokrasi secara akurat. Data NIK dan nomor telepon Anda dilindungi dengan enkripsi penuh.
        </p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-6 py-10">
    <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- Section 1: Identitas Pelapor -->
        <section class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 md:p-8">
            <div class="flex items-center gap-3 pb-5 mb-6 border-b border-slate-100">
                <span class="w-9 h-9 rounded-xl bg-navy text-white font-display font-bold text-sm flex items-center justify-center shrink-0">01</span>
                <div>
                    <h2 class="font-display text-lg font-bold text-navy">Identitas Pelapor</h2>
                    <p class="text-xs text-slate-500">Digunakan khusus untuk verifikasi validitas laporan oleh tim Verifikator HAM.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="reporter_nik" class="block text-sm font-semibold text-navy mb-2">
                        NIK (Nomor Induk Kependudukan) <span class="text-crimson">*</span>
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">badge</span>
                        </span>
                        <input type="text"
                               id="reporter_nik"
                               name="nik"
                               value="{{ old('nik') }}"
                               maxlength="16"
                               inputmode="numeric"
                               required
                               placeholder="Contoh: 3171012345678901"
                               class="w-full h-11 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                    </div>
                    @error('nik')
                        <p class="mt-1.5 text-xs text-crimson font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="reporter_phone" class="block text-sm font-semibold text-navy mb-2">
                        Nomor Telepon / WhatsApp Aktif <span class="text-crimson">*</span>
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">call</span>
                        </span>
                        <input type="text"
                               id="reporter_phone"
                               name="phone"
                               value="{{ old('reporter_phone', auth()->user()->phone ?? '') }}"
                               required
                               placeholder="Contoh: 081234567890"
                               class="w-full h-11 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                    </div>
                    @error('phone')
                        <p class="mt-1.5 text-xs text-crimson font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Section 2: Detail Peristiwa (relative z-30 & NO overflow-hidden so dropdown floats cleanly) -->
        <section class="relative z-30 bg-white border border-slate-200 rounded-2xl shadow-sm p-6 md:p-8">
            <div class="flex items-center gap-3 pb-5 mb-6 border-b border-slate-100">
                <span class="w-9 h-9 rounded-xl bg-navy text-white font-display font-bold text-sm flex items-center justify-center shrink-0">02</span>
                <div>
                    <h2 class="font-display text-lg font-bold text-navy">Detail Peristiwa</h2>
                    <p class="text-xs text-slate-500">Jelaskan judul, kategori pelanggaran, waktu, dan lokasi kejadian secara spesifik.</p>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-semibold text-navy mb-2">
                        Judul Laporan <span class="text-crimson">*</span>
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">edit_note</span>
                        </span>
                        <input type="text"
                               id="title"
                               name="caseTitle"
                               value="{{ old('caseTitle') }}"
                               required
                               placeholder="Ringkasan singkat peristiwa atau aspirasi..."
                               class="w-full h-11 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                    </div>
                    @error('caseTitle')
                        <p class="mt-1.5 text-xs text-crimson font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="category" class="block text-sm font-semibold text-navy mb-2">
                            Kategori Pengaduan <span class="text-crimson">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]">category</span>
                            </span>
                            <select id="category"
                                    name="category"
                                    required
                                    class="w-full h-11 pl-11 pr-10 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition appearance-none">
                                <option value="" disabled {{ old('category') ? '' : 'selected' }}>Pilih kategori pelanggaran / aspirasi</option>
                                @php
                                    $categories = [
                                        'Kebebasan Berekspresi & Pers',
                                        'Pelayanan Publik & Diskriminasi',
                                        'Hak Lingkungan & Agraria',
                                        'Kekerasan Aparat & Penegakan Hukum',
                                        'Hak Pekerja & Kesejahteraan',
                                        'Aspirasi Reformasi Demokrasi',
                                    ];
                                @endphp
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]">expand_more</span>
                            </span>
                        </div>
                        @error('category')
                            <p class="mt-1.5 text-xs text-crimson font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="incident_date" class="block text-sm font-semibold text-navy mb-2">
                            Tanggal Kejadian <span class="text-crimson">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                            </span>
                            <input type="date"
                                   id="incident_date"
                                   name="eventDate"
                                   value="{{ old('eventDate') }}"
                                   max="{{ date('Y-m-d') }}"
                                   required
                                   class="w-full h-11 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">
                        </div>
                        @error('eventDate')
                            <p class="mt-1.5 text-xs text-crimson font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <label for="incident_location" class="block text-sm font-semibold text-navy">
                            Lokasi Kejadian <span class="text-crimson">*</span>
                        </label>
                        <button type="button"
                                id="btn-geolocate"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-crimson hover:text-crimson-dark transition-colors">
                            <span class="material-symbols-outlined text-[16px]">my_location</span>
                            <span>Gunakan Lokasi Saat Ini</span>
                        </button>
                    </div>

                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">location_on</span>
                        </span>
                        <input type="text"
                               id="incident_location"
                               name="location"
                               value="{{ old('location') }}"
                               required
                               autocomplete="off"
                               placeholder="Ketik nama jalan, kecamatan, atau kota/kabupaten..."
                               class="w-full h-11 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition">

                        <div id="location-results"
                             class="hidden absolute left-0 right-0 top-full mt-1.5 z-50 bg-white border border-slate-200 rounded-xl shadow-xl max-h-60 overflow-y-auto divide-y divide-slate-100">
                        </div>
                    </div>
                    <p id="location-status" class="mt-1.5 text-xs text-slate-500">
                        Ketik minimal 3 huruf untuk saran alamat otomatis dari OpenStreetMap.
                    </p>
                    @error('location')
                        <p class="mt-1 text-xs text-crimson font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Section 3: Kronologi & Bukti (relative z-10 so Section 2 dropdown floats cleanly above it) -->
        <section class="relative z-10 bg-white border border-slate-200 rounded-2xl shadow-sm p-6 md:p-8">
            <div class="flex items-center gap-3 pb-5 mb-6 border-b border-slate-100">
                <span class="w-9 h-9 rounded-xl bg-navy text-white font-display font-bold text-sm flex items-center justify-center shrink-0">03</span>
                <div>
                    <h2 class="font-display text-lg font-bold text-navy">Kronologi &amp; Bukti Pendukung</h2>
                    <p class="text-xs text-slate-500">Uraikan kronologi kejadian secara runtut dan lampirkan bukti bila tersedia.</p>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label for="description" class="block text-sm font-semibold text-navy mb-2">
                        Kronologi Lengkap Peristiwa <span class="text-crimson">*</span>
                    </label>
                    <textarea id="description"
                              name="chronology"
                              rows="6"
                              required
                              placeholder="Jelaskan siapa yang terlibat, apa yang terjadi, kapan dan bagaimana rangkaian peristiwa berlangsung..."
                              class="w-full p-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm text-navy placeholder:text-slate-400 focus:bg-white focus:border-navy focus:ring-2 focus:ring-navy/10 outline-none transition leading-relaxed">{{ old('chronology') }}</textarea>
                    @error('chronology')
                        <p class="mt-1.5 text-xs text-crimson font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="evidence" class="block text-sm font-semibold text-navy mb-2">
                        Dokumen / Foto Bukti (Opsional)
                    </label>
                    <label for="evidence"
                           class="flex flex-col items-center justify-center w-full px-6 py-8 border-2 border-dashed border-slate-300 rounded-xl bg-slate-50/60 hover:bg-slate-50 hover:border-navy/40 cursor-pointer transition">
                        <span class="w-11 h-11 rounded-full bg-navy/5 text-navy flex items-center justify-center mb-3">
                            <span class="material-symbols-outlined text-[24px]">upload_file</span>
                        </span>
                        <span class="text-sm font-semibold text-navy">Klik untuk memilih berkas bukti</span>
                        <span id="evidence-filename" class="text-xs text-slate-500 mt-1">
                            Format: JPG, JPEG, PNG, atau PDF (Maks. 5 MB) — Disimpan di penyimpanan privat terproteksi.
                        </span>
                        <input id="evidence"
                               name="evidence"
                               type="file"
                               accept=".jpg,.jpeg,.png,.pdf"
                               class="sr-only">
                    </label>
                    @error('evidence')
                        <p class="mt-1.5 text-xs text-crimson font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Form Actions -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
            <a href="{{ route('reports.index') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Kembali ke Laporan Saya</span>
            </a>

            <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3 rounded-xl bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-sm transition">
                <span class="material-symbols-outlined text-[18px]">send</span>
                <span>Kirim Pengaduan Resmi</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const locationInput = document.getElementById('incident_location');
    const resultsBox = document.getElementById('location-results');
    const statusText = document.getElementById('location-status');
    const geolocateBtn = document.getElementById('btn-geolocate');
    const evidenceInput = document.getElementById('evidence');
    const evidenceFilename = document.getElementById('evidence-filename');

    if (evidenceInput && evidenceFilename) {
        evidenceInput.addEventListener('change', () => {
            if (evidenceInput.files && evidenceInput.files.length > 0) {
                evidenceFilename.textContent = 'Berkas terpilih: ' + evidenceInput.files[0].name;
                evidenceFilename.classList.add('text-navy', 'font-medium');
            }
        });
    }

    let debounceTimer = null;

    const renderLocations = (items) => {
        resultsBox.innerHTML = '';
        if (!items || items.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'px-4 py-3 text-xs text-slate-500';
            empty.textContent = 'Lokasi tidak ditemukan. Anda tetap dapat mengetik alamat secara manual.';
            resultsBox.appendChild(empty);
            resultsBox.classList.remove('hidden');
            return;
        }

        items.forEach((item) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'w-full text-left px-4 py-3 hover:bg-slate-50 flex items-start gap-2.5 transition-colors';

            const icon = document.createElement('span');
            icon.className = 'material-symbols-outlined text-[18px] text-crimson shrink-0 mt-0.5';
            icon.textContent = 'place';

            const label = document.createElement('span');
            label.className = 'text-xs font-medium text-navy leading-relaxed';
            label.textContent = item.display_name;

            btn.appendChild(icon);
            btn.appendChild(label);

            btn.addEventListener('click', () => {
                locationInput.value = item.display_name;
                resultsBox.classList.add('hidden');
                statusText.textContent = 'Lokasi dipilih dari peta OpenStreetMap.';
            });

            resultsBox.appendChild(btn);
        });

        resultsBox.classList.remove('hidden');
    };

    if (locationInput && resultsBox) {
        locationInput.addEventListener('input', () => {
            const query = locationInput.value.trim();
            clearTimeout(debounceTimer);

            if (query.length < 3) {
                resultsBox.classList.add('hidden');
                return;
            }

            debounceTimer = setTimeout(async () => {
                try {
                    statusText.textContent = 'Mencari saran lokasi...';
                    const url = 'https://nominatim.openstreetmap.org/search?format=json&countrycodes=id&limit=5&q=' + encodeURIComponent(query);
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    renderLocations(data);
                    statusText.textContent = 'Pilih salah satu hasil atau lanjutkan mengetik manual.';
                } catch (err) {
                    resultsBox.classList.add('hidden');
                    statusText.textContent = 'Gagal memuat saran otomatis. Silakan ketik alamat secara manual.';
                }
            }, 400);
        });

        document.addEventListener('click', (e) => {
            if (!locationInput.contains(e.target) && !resultsBox.contains(e.target)) {
                resultsBox.classList.add('hidden');
            }
        });
    }

    if (geolocateBtn && locationInput) {
        geolocateBtn.addEventListener('click', () => {
            if (!navigator.geolocation) {
                statusText.textContent = 'Browser Anda tidak mendukung fitur geolokasi.';
                return;
            }
            statusText.textContent = 'Mengambil koordinat lokasi Anda...';
            navigator.geolocation.getCurrentPosition(
                async (pos) => {
                    try {
                        const { latitude, longitude } = pos.coords;
                        const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`;
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        const data = await res.json();
                        if (data && data.display_name) {
                            locationInput.value = data.display_name;
                            statusText.textContent = 'Alamat berhasil diisi berdasarkan lokasi Anda saat ini.';
                        } else {
                            locationInput.value = `${latitude.toFixed(5)}, ${longitude.toFixed(5)}`;
                            statusText.textContent = 'Koordinat lokasi berhasil diambil.';
                        }
                    } catch (err) {
                        statusText.textContent = 'Gagal mengonversi koordinat ke alamat. Silakan ketik manual.';
                    }
                },
                () => {
                    statusText.textContent = 'Izin lokasi ditolak atau tidak tersedia.';
                },
                { enableHighAccuracy: true, timeout: 8000 }
            );
        });
    }
});
</script>
@endpush
