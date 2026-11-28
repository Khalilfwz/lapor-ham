@extends('layouts.app')

@section('title', 'Buat Pengaduan Baru — LaporHAM')

@section('content')
    <!-- Top Header & Breadcrumb -->
    <section class="w-full bg-white border-b border-border-subtle">
        <div class="max-w-4xl mx-auto px-6 py-6" data-reveal>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-medium text-slate-500 mb-3">
                <a href="{{ route('reports.index') }}" class="hover:text-navy flex items-center gap-1 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">home</span>
                    <span>Laporan Saya</span>
                </a>
                <span class="material-symbols-outlined text-[15px]">chevron_right</span>
                <span class="text-navy font-semibold">Buat Pengaduan</span>
            </nav>

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h1 class="font-display font-bold text-2xl sm:text-3xl text-navy tracking-tight">Formulir Pengaduan Pelanggaran HAM</h1>
                    <p class="text-sm text-slate-600 mt-1">
                        Lengkapi tiga bagian di bawah ini secara runut dan objektif untuk mempermudah proses verifikasi independen.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 border border-border-subtle text-navy text-xs font-semibold shrink-0">
                    <span class="material-symbols-outlined text-[15px] text-crimson">verified_user</span>
                    Protokol LPSK
                </span>
            </div>
        </div>
    </section>

    <div class="max-w-4xl mx-auto px-6 py-8">
        <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" id="grievanceForm" class="flex flex-col gap-6">
            @csrf

            <!-- SECTION 1: Identitas Pelapor -->
            <section data-reveal data-delay="100" class="bg-white rounded-2xl border border-border-subtle p-6 sm:p-8 shadow-sm">
                <div class="flex items-center justify-between pb-5 mb-5 border-b border-border-subtle">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-navy text-white flex items-center justify-center font-display font-bold text-sm">1</span>
                        <div>
                            <h2 class="font-display font-bold text-lg text-navy">Identitas Pelapor</h2>
                            <p class="text-xs text-slate-500">Data identitas kependudukan &amp; nomor aktif pelapor ({{ Auth::user()->name }})</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="flex flex-col gap-1.5">
                        <label for="nik" class="text-sm font-semibold text-navy">
                            NIK (16 Digit KTP) <span class="text-crimson">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-slate-400 text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">badge</span>
                            <input
                                id="nik"
                                name="nik"
                                type="text"
                                maxlength="16"
                                value="{{ old('nik') }}"
                                placeholder="3171xxxxxxxxxxxx"
                                required
                                class="w-full pl-11 pr-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                            />
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="phone" class="text-sm font-semibold text-navy">
                            Nomor WhatsApp / Seluler Aktif <span class="text-crimson">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-slate-400 text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">call</span>
                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                value="{{ old('phone') }}"
                                placeholder="0812xxxxxxxx"
                                required
                                class="w-full pl-11 pr-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                            />
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: Detail Peristiwa -->
            <section data-reveal data-delay="200" class="bg-white rounded-2xl border border-border-subtle p-6 sm:p-8 shadow-sm">
                <div class="flex items-center justify-between pb-5 mb-5 border-b border-border-subtle">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-navy text-white flex items-center justify-center font-display font-bold text-sm">2</span>
                        <div>
                            <h2 class="font-display font-bold text-lg text-navy">Detail Peristiwa</h2>
                            <p class="text-xs text-slate-500">Judul perkara, klasifikasi HAM, waktu, dan lokasi insiden</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-5">
                    <div class="flex flex-col gap-1.5">
                        <label for="caseTitle" class="text-sm font-semibold text-navy">
                            Judul Pokok Pengaduan <span class="text-crimson">*</span>
                        </label>
                        <input
                            id="caseTitle"
                            name="caseTitle"
                            type="text"
                            value="{{ old('caseTitle') }}"
                            placeholder="Contoh: Dugaan Pembubaran Sepihak Forum Diskusi Akademik"
                            required
                            class="w-full px-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                        />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="category" class="text-sm font-semibold text-navy">
                            Klasifikasi Hak Asasi Manusia <span class="text-crimson">*</span>
                        </label>
                        <select
                            id="category"
                            name="category"
                            required
                            class="w-full px-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                        >
                            <option value="Kebebasan Berpendapat & Berkumpul" @selected(old('category') === 'Kebebasan Berpendapat & Berkumpul')>Kebebasan Berpendapat &amp; Berkumpul (Pasal 28E UUD 1945)</option>
                            <option value="Diskriminasi & Intoleransi" @selected(old('category') === 'Diskriminasi & Intoleransi')>Diskriminasi, Intoleransi, &amp; Perlakuan Tak Adil</option>
                            <option value="Penyalahgunaan Wewenang" @selected(old('category') === 'Penyalahgunaan Wewenang')>Penyalahgunaan Wewenang / Tindakan Represif Aparat</option>
                            <option value="Hak Sipil & Politik" @selected(old('category') === 'Hak Sipil & Politik')>Pelanggaran Hak Sipil, Politik, dan Akses Hukum</option>
                            <option value="Hak atas Rasa Aman & Tempat Tinggal" @selected(old('category') === 'Hak atas Rasa Aman & Tempat Tinggal')>Hak atas Rasa Aman, Tempat Tinggal &amp; Ruang Hidup</option>
                            <option value="Aspirasi Kebijakan Demokrasi" @selected(old('category') === 'Aspirasi Kebijakan Demokrasi')>Aspirasi Reformasi Regulasi &amp; Kebijakan Publik Demokratis</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-1.5">
                            <label for="eventDate" class="text-sm font-semibold text-navy">
                                Tanggal Kejadian <span class="text-crimson">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined text-slate-400 text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">calendar_today</span>
                                <input
                                    id="eventDate"
                                    name="eventDate"
                                    type="date"
                                    value="{{ old('eventDate') }}"
                                    required
                                    class="w-full pl-11 pr-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                                />
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="location" class="text-sm font-semibold text-navy">
                                Lokasi Kejadian <span class="text-crimson">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined text-slate-400 text-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">location_on</span>
                                <input
                                    id="location"
                                    name="location"
                                    type="text"
                                    value="{{ old('location') }}"
                                    placeholder="Contoh: Jakarta Pusat, DKI Jakarta"
                                    required
                                    class="w-full pl-11 pr-4 py-2.5 bg-white border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 3: Kronologi & Bukti -->
            <section data-reveal data-delay="300" class="bg-white rounded-2xl border border-border-subtle p-6 sm:p-8 shadow-sm">
                <div class="flex items-center justify-between pb-5 mb-5 border-b border-border-subtle">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-navy text-white flex items-center justify-center font-display font-bold text-sm">3</span>
                        <div>
                            <h2 class="font-display font-bold text-lg text-navy">Kronologi &amp; Bukti</h2>
                            <p class="text-xs text-slate-500">Uraian fakta kejadian dan lampiran berkas bukti pendukung</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-5">
                    <div class="flex flex-col gap-1.5">
                        <div class="flex items-center justify-between">
                            <label for="chronology" class="text-sm font-semibold text-navy">
                                Uraian Kronologis Kejadian <span class="text-crimson">*</span>
                            </label>
                            <span id="charCounter" class="text-xs text-slate-500 tabular-nums">{{ mb_strlen(old('chronology', '')) }} / 3000 karakter</span>
                        </div>
                        <textarea
                            id="chronology"
                            name="chronology"
                            rows="6"
                            maxlength="3000"
                            oninput="document.getElementById('charCounter').textContent = this.value.length + ' / 3000 karakter'"
                            placeholder="Jelaskan urutan waktu, pihak yang terlibat, tindakan yang terjadi, dan saksi di lokasi..."
                            required
                            class="w-full p-4 bg-white border border-border-subtle rounded-xl text-sm text-navy placeholder:text-slate-400 leading-relaxed focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e] transition-all duration-200"
                        >{{ old('chronology') }}</textarea>
                    </div>

                    <!-- Interactive Drag & Drop Upload Box -->
                    <div class="flex flex-col gap-2">
                        <label for="evidenceInput" class="text-sm font-semibold text-navy">
                            Unggah Berkas Bukti Pendukung (Opsional)
                        </label>
                        <div
                            id="dropzone"
                            onclick="document.getElementById('evidenceInput').click()"
                            class="w-full p-8 rounded-xl bg-surface border-2 border-dashed border-slate-300 hover:border-navy hover:bg-slate-100/70 transition-all duration-200 cursor-pointer flex flex-col items-center justify-center text-center"
                        >
                            <input type="file" name="evidence" id="evidenceInput" class="hidden" onchange="handleEvidenceSelected(this)" />
                            <div class="w-12 h-12 rounded-full bg-white border border-border-subtle text-navy flex items-center justify-center mb-3 shadow-sm">
                                <span class="material-symbols-outlined text-[26px]">cloud_upload</span>
                            </div>
                            <p class="font-display font-semibold text-sm text-navy">Tarik &amp; lepaskan berkas ke sini, atau klik untuk memilih</p>
                            <p class="text-xs text-slate-500 mt-1 mb-4">Lampirkan dokumen, foto dokumentasi, atau rekaman terkait laporan Anda.</p>
                            <button
                                type="button"
                                onclick="event.stopPropagation(); document.getElementById('evidenceInput').click();"
                                class="px-4 py-2 rounded-lg bg-white border border-border-subtle text-navy text-xs font-semibold shadow-sm hover:bg-slate-50 transition-colors inline-flex items-center gap-1.5"
                            >
                                <span class="material-symbols-outlined text-[16px]">folder_open</span>
                                <span>Pilih Berkas dari Komputer</span>
                            </button>
                        </div>

                        <!-- Selected File Indicator -->
                        <div id="evidencePreview" class="hidden p-3.5 bg-surface border border-border-subtle rounded-xl items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-white border border-border-subtle text-crimson flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">attach_file</span>
                                </div>
                                <div class="min-w-0">
                                    <p id="evidenceFileName" class="text-sm font-semibold text-navy truncate"></p>
                                    <p id="evidenceFileSize" class="text-xs text-slate-500"></p>
                                </div>
                            </div>
                            <button type="button" onclick="clearEvidence()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-crimson hover:bg-white transition-colors" title="Hapus berkas">
                                <span class="material-symbols-outlined text-[18px]">close</span>
                            </button>
                        </div>
                    </div>

                    <label class="p-4 rounded-xl bg-surface border border-border-subtle flex items-start gap-3 cursor-pointer select-none">
                        <input type="checkbox" checked required class="mt-0.5 w-4 h-4 rounded border-slate-300 text-crimson focus:ring-crimson shrink-0" />
                        <span class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Saya menyatakan bahwa seluruh keterangan dan dokumen bukti yang disampaikan adalah benar serta dapat dipertanggungjawabkan sesuai ketentuan hukum yang berlaku.
                        </span>
                    </label>
                </div>
            </section>

            <!-- Sticky Submit Action Bar -->
            <div class="sticky bottom-4 z-30 bg-white/95 backdrop-blur-md border border-border-subtle rounded-2xl p-4 shadow-lg flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="{{ route('reports.index') }}" class="w-full sm:w-auto px-4 py-2.5 rounded-lg text-sm font-semibold text-slate-600 hover:text-navy hover:bg-slate-100 transition-colors flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Batal &amp; Kembali</span>
                </a>
                <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-lg bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-sm hover:shadow active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2">
                    <span>Kirim Pengaduan Sekarang</span>
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const dropzone = document.getElementById('dropzone');
    const evidenceInput = document.getElementById('evidenceInput');

    ['dragenter', 'dragover'].forEach(evtName => {
        dropzone.addEventListener(evtName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('border-navy', 'bg-slate-100');
        });
    });

    ['dragleave', 'drop'].forEach(evtName => {
        dropzone.addEventListener(evtName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('border-navy', 'bg-slate-100');
        });
    });

    dropzone.addEventListener('drop', (e) => {
        const files = e.dataTransfer.files;
        if (files && files.length > 0) {
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            evidenceInput.files = dt.files;
            handleEvidenceSelected(evidenceInput);
        }
    });

    function handleEvidenceSelected(input) {
        const preview = document.getElementById('evidencePreview');
        const nameEl = document.getElementById('evidenceFileName');
        const sizeEl = document.getElementById('evidenceFileSize');

        if (input.files && input.files.length > 0) {
            const file = input.files[0];
            const sizeText = file.size >= 1024 * 1024
                ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
                : Math.max(1, Math.round(file.size / 1024)) + ' KB';

            nameEl.textContent = file.name;
            sizeEl.textContent = sizeText + ' • Siap diunggah';
            preview.classList.remove('hidden');
            preview.classList.add('flex');
        } else {
            clearEvidence();
        }
    }

    function clearEvidence() {
        const preview = document.getElementById('evidencePreview');
        evidenceInput.value = '';
        preview.classList.add('hidden');
        preview.classList.remove('flex');
    }
</script>
@endpush