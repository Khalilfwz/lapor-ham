@extends('layouts.app')

@section('title', 'Buat Pengaduan HAM Baru — LaporHAM')

@section('content')
<div class="bg-[#131b2e] text-white py-12 border-b border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold uppercase tracking-wider text-slate-100 mb-4">
            <span class="material-symbols-outlined text-[15px] text-red-300" aria-hidden="true">shield_person</span>
            <span>Kanal Resmi &amp; Terenkripsi</span>
        </div>
        <h1 class="font-display text-3xl md:text-4xl font-extrabold tracking-tight">Buat Pengaduan Baru</h1>
        <p class="text-slate-200 mt-2 text-sm md:text-base max-w-2xl leading-relaxed">
            Sampaikan dugaan pelanggaran hak asasi manusia atau aspirasi demokrasi secara akurat. Data identitas pelapor dilindungi dengan enkripsi penuh dan kontrol akses ketat.
        </p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
    <!-- 3-Step Form Progress Bar -->
    <nav aria-label="Tahapan Pengisian Pengaduan" class="mb-8 bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-3 sm:p-4">
        <ol class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-4">
            <li>
                <a href="#step-identitas"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] hover:border-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <span class="w-7 h-7 rounded-lg bg-[#bb0112] text-white font-display font-bold text-xs flex items-center justify-center shrink-0">01</span>
                    <span class="text-xs sm:text-sm font-semibold text-[#131b2e]">Identitas Pelapor</span>
                </a>
            </li>
            <li>
                <a href="#step-peristiwa"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] hover:border-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <span class="w-7 h-7 rounded-lg bg-[#131b2e] text-white font-display font-bold text-xs flex items-center justify-center shrink-0">02</span>
                    <span class="text-xs sm:text-sm font-semibold text-[#131b2e]">Detail Peristiwa</span>
                </a>
            </li>
            <li>
                <a href="#step-kronologi"
                   class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] hover:border-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <span class="w-7 h-7 rounded-lg bg-[#131b2e] text-white font-display font-bold text-xs flex items-center justify-center shrink-0">03</span>
                    <span class="text-xs sm:text-sm font-semibold text-[#131b2e]">Kronologi &amp; Bukti</span>
                </a>
            </li>
        </ol>
    </nav>

    <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- Section 1: Identitas Pelapor -->
        <section id="step-identitas" class="scroll-mt-24 bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 md:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 mb-6 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#131b2e] text-white font-display font-bold text-sm flex items-center justify-center shrink-0">01</span>
                    <div>
                        <h2 class="font-display text-lg font-bold text-[#131b2e]">Identitas Pelapor</h2>
                        <p class="text-xs text-slate-600">Digunakan khusus untuk verifikasi validitas laporan oleh tim Verifikator HAM.</p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800 self-start sm:self-center shrink-0">
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">enhanced_encryption</span>
                    <span>NIK &amp; No. Telepon dienkripsi AES-256</span>
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="reporter_nik" class="block text-sm font-semibold text-[#131b2e] mb-2">
                        NIK (Nomor Induk Kependudukan) <span class="text-[#bb0112]">*</span>
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">badge</span>
                        </span>
                        <input type="text"
                               id="reporter_nik"
                               name="nik"
                               value="{{ old('nik') }}"
                               maxlength="16"
                               inputmode="numeric"
                               required
                               placeholder="Contoh: 3171012345678901"
                               class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-[#e2e8f0] bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 transition-all duration-200">
                    </div>
                    @error('nik')
                        <p class="mt-1.5 text-xs text-[#bb0112] font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="reporter_phone" class="block text-sm font-semibold text-[#131b2e] mb-2">
                        Nomor Telepon / WhatsApp Aktif <span class="text-[#bb0112]">*</span>
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>
                        </span>
                        <input type="text"
                               id="reporter_phone"
                               name="phone"
                               value="{{ old('phone', auth()->user()->phone ?? '') }}"
                               required
                               placeholder="Contoh: 081234567890"
                               class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-[#e2e8f0] bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 transition-all duration-200">
                    </div>
                    @error('phone')
                        <p class="mt-1.5 text-xs text-[#bb0112] font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Section 2: Detail Peristiwa (relative z-30 & NO overflow-hidden so dropdown floats cleanly) -->
        <section id="step-peristiwa" class="scroll-mt-24 relative z-30 bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 md:p-8">
            <div class="flex items-center gap-3 pb-5 mb-6 border-b border-slate-100">
                <span class="w-9 h-9 rounded-xl bg-[#131b2e] text-white font-display font-bold text-sm flex items-center justify-center shrink-0">02</span>
                <div>
                    <h2 class="font-display text-lg font-bold text-[#131b2e]">Detail Peristiwa</h2>
                    <p class="text-xs text-slate-600">Jelaskan judul, kategori pelanggaran, waktu, dan lokasi kejadian secara spesifik.</p>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-semibold text-[#131b2e] mb-2">
                        Judul Laporan <span class="text-[#bb0112]">*</span>
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">edit_note</span>
                        </span>
                        <input type="text"
                               id="title"
                               name="caseTitle"
                               value="{{ old('caseTitle') }}"
                               required
                               placeholder="Ringkasan singkat peristiwa atau aspirasi..."
                               class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-[#e2e8f0] bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 transition-all duration-200">
                    </div>
                    @error('caseTitle')
                        <p class="mt-1.5 text-xs text-[#bb0112] font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="category" class="block text-sm font-semibold text-[#131b2e] mb-2">
                            Kategori Pengaduan <span class="text-[#bb0112]">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">category</span>
                            </span>
                            <select id="category"
                                    name="category"
                                    required
                                    class="w-full min-h-[44px] h-11 pl-11 pr-10 rounded-xl border border-[#e2e8f0] bg-[#f8fafc] text-sm text-[#131b2e] focus:bg-white focus:border-[#131b2e] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 transition-all duration-200 appearance-none cursor-pointer">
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
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
                            </span>
                        </div>
                        @error('category')
                            <p class="mt-1.5 text-xs text-[#bb0112] font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="incident_date" class="block text-sm font-semibold text-[#131b2e] mb-2">
                            Tanggal Kejadian <span class="text-[#bb0112]">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">calendar_today</span>
                            </span>
                            <input type="date"
                                   id="incident_date"
                                   name="eventDate"
                                   value="{{ old('eventDate') }}"
                                   max="{{ date('Y-m-d') }}"
                                   required
                                   class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-[#e2e8f0] bg-[#f8fafc] text-sm text-[#131b2e] focus:bg-white focus:border-[#131b2e] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 transition-all duration-200">
                        </div>
                        @error('eventDate')
                            <p class="mt-1.5 text-xs text-[#bb0112] font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <label for="incident_location" class="block text-sm font-semibold text-[#131b2e]">
                            Lokasi Kejadian <span class="text-[#bb0112]">*</span>
                        </label>
                        <button type="button"
                                id="btn-geolocate"
                                class="min-h-[36px] px-3 py-1 rounded-lg bg-[#f8fafc] border border-[#e2e8f0] hover:border-[#bb0112]/40 hover:bg-red-50 text-xs font-semibold text-[#bb0112] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1">
                            Gunakan Lokasi Saat Ini
                        </button>
                    </div>

                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">location_on</span>
                        </span>
                        <input type="text"
                               id="incident_location"
                               name="location"
                               value="{{ old('location') }}"
                               required
                               autocomplete="off"
                               placeholder="Ketik nama jalan, kecamatan, atau kota/kabupaten..."
                               class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border border-[#e2e8f0] bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 transition-all duration-200">

                        <div id="location-results"
                             class="hidden absolute left-0 right-0 top-full mt-1.5 z-50 bg-white border border-slate-200 rounded-xl shadow-xl max-h-60 overflow-y-auto divide-y divide-slate-100">
                        </div>
                    </div>
                    <p id="location-status" class="mt-1.5 text-xs text-slate-600">
                        Ketik minimal 3 huruf untuk saran alamat otomatis dari OpenStreetMap.
                    </p>
                    @error('location')
                        <p class="mt-1 text-xs text-[#bb0112] font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Section 3: Kronologi & Bukti (relative z-10 so Section 2 dropdown floats cleanly above it) -->
        <section id="step-kronologi" class="scroll-mt-24 relative z-10 bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 md:p-8">
            <div class="flex items-center gap-3 pb-5 mb-6 border-b border-slate-100">
                <span class="w-9 h-9 rounded-xl bg-[#131b2e] text-white font-display font-bold text-sm flex items-center justify-center shrink-0">03</span>
                <div>
                    <h2 class="font-display text-lg font-bold text-[#131b2e]">Kronologi &amp; Bukti Pendukung</h2>
                    <p class="text-xs text-slate-600">Uraikan kronologi kejadian secara runtut dan lampirkan bukti bila tersedia.</p>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label for="description" class="block text-sm font-semibold text-[#131b2e] mb-2">
                        Kronologi Lengkap Peristiwa <span class="text-[#bb0112]">*</span>
                    </label>
                    <textarea id="description"
                              name="chronology"
                              rows="6"
                              required
                              placeholder="Jelaskan siapa yang terlibat, apa yang terjadi, kapan dan bagaimana rangkaian peristiwa berlangsung..."
                              class="w-full p-4 rounded-xl border border-[#e2e8f0] bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 transition-all duration-200 leading-relaxed">{{ old('chronology') }}</textarea>
                    @error('chronology')
                        <p class="mt-1.5 text-xs text-[#bb0112] font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="evidence" class="block text-sm font-semibold text-[#131b2e] mb-2">
                        Dokumen / Foto Bukti (Opsional)
                    </label>
                    <label for="evidence"
                           class="flex flex-col items-center justify-center w-full px-6 py-8 border-2 border-dashed border-slate-300 rounded-xl bg-[#f8fafc] hover:bg-slate-100/70 hover:border-[#131b2e]/50 cursor-pointer transition-all duration-200">
                        <span class="w-11 h-11 rounded-full bg-[#131b2e]/5 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center mb-3">
                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">upload_file</span>
                        </span>
                        <span class="text-sm font-semibold text-[#131b2e]">Klik untuk memilih berkas bukti</span>
                        <span id="evidence-filename" class="text-xs text-slate-600 mt-1 text-center">
                            Format: JPG, JPEG, PNG, atau PDF (Maks. 2 MB) — Disimpan di penyimpanan privat terproteksi.
                        </span>
                        <input id="evidence"
                               name="evidence"
                               type="file"
                               accept=".jpg,.jpeg,.png,.pdf"
                               class="sr-only">
                    </label>
                    @error('evidence')
                        <p class="mt-1.5 text-xs text-[#bb0112] font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <!-- Clean Typographic Form Actions -->
        <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-4 pt-2">
            <a href="{{ route('reports.index') }}"
               class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-5 py-3 rounded-xl text-sm font-semibold text-[#131b2e] bg-white border border-slate-300 hover:border-[#131b2e] hover:bg-slate-50 shadow-2xs active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 transition-all duration-200 cursor-pointer">
                Kembali ke Laporan Saya
            </a>

            <button type="submit"
                    class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#9e010f] shadow-sm shadow-[#bb0112]/25 hover:shadow-md hover:shadow-[#bb0112]/35 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 transition-all duration-200 cursor-pointer">
                Kirim Pengaduan Resmi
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