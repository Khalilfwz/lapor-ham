@extends('layouts.app')

@section('title', 'LaporHAM — Portal Pengaduan HAM & Aspirasi Demokrasi')

@push('styles')
<style>
    .hero-grid-pattern {
        background-image:
            linear-gradient(to right, rgba(255, 255, 255, 0.06) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
        background-size: 32px 32px;
    }
</style>
@endpush

@section('content')
    <!-- DEEP NAVY HERO SECTION -->
    <section id="beranda" class="scroll-mt-24 relative w-full bg-navy text-white overflow-hidden pt-12 pb-24 lg:pt-16 lg:pb-28 hero-grid-pattern">
        <!-- Ambient Institutional Glow -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-crimson/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Copy -->
                <div class="lg:col-span-7 flex flex-col items-start gap-5" data-reveal>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-navy-light border border-slate-700/80 text-xs font-semibold uppercase tracking-wider text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-crimson animate-pulse"></span>
                        <span>Implementasi Asta Cipta — Pancasila, Demokrasi &amp; HAM</span>
                    </div>

                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl tracking-tight leading-[1.15] text-white">
                        Suarakan Kebenaran, <br />
                        <span class="text-red-400">Lindungi Hak Asasi</span> Manusia.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                        Saluran pengaduan dugaan pelanggaran HAM dan aspirasi demokrasi yang akuntabel, independen, dan transparan bagi seluruh warga negara Indonesia.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="{{ route('reports.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-md hover:shadow-lg active:scale-[0.98] transition-all duration-200">
                            <span class="material-symbols-outlined text-[20px]">campaign</span>
                            <span>Buat Pengaduan Sekarang</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </a>
                        <a href="#alur-pengaduan" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-navy-light hover:bg-slate-800 text-slate-100 border border-slate-700 text-sm font-semibold transition-all duration-200">
                            <span class="material-symbols-outlined text-[20px] text-red-400">play_circle</span>
                            <span>Pelajari Alur</span>
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-4 text-xs font-medium text-slate-300">
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] text-red-400">verified_user</span>
                            Perlindungan Identitas Pelapor
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] text-blue-400">gavel</span>
                            Verifikasi Tim Independen
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] text-emerald-400">monitoring</span>
                            Pelacakan Tiket Real-Time
                        </span>
                    </div>
                </div>

                <!-- Right Live Ticket Preview Card with Ambient Float -->
                <div class="lg:col-span-5 w-full" data-reveal data-delay="100">
                    <div class="animate-float-slow bg-white text-slate-900 rounded-2xl border border-border-subtle shadow-2xl overflow-hidden">
                        <div class="px-6 py-4 bg-slate-50 border-b border-border-subtle flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-navy text-white flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[18px]">assignment_turned_in</span>
                                </div>
                                <div>
                                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Contoh Tiket Aktif</span>
                                    <span class="font-mono text-sm font-bold text-navy">LHM-2026-001</span>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                                Diproses
                            </span>
                        </div>

                        <div class="p-6 flex flex-col gap-4">
                            <div>
                                <h2 class="font-display font-bold text-base text-navy leading-snug">
                                    Pembubaran Paksa Forum Aspirasi Publik Mahasiswa
                                </h2>
                                <p class="text-xs text-slate-500 mt-1 flex items-center gap-2">
                                    <span>Kebebasan Berpendapat &amp; Berkumpul</span>
                                    <span>•</span>
                                    <span>14 Okt 2026</span>
                                </p>
                            </div>

                            <div class="space-y-3 pt-2 border-t border-border-subtle">
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                        <span class="material-symbols-outlined text-[14px]">check</span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-navy">Laporan Diterima Sistem</p>
                                        <p class="text-[11px] text-slate-500">Berkas pengaduan tercatat dan mendapatkan nomor tiket.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center shrink-0 mt-0.5">
                                        <span class="material-symbols-outlined text-[14px]">sync</span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-navy">Penelaahan Verifikator HAM</p>
                                        <p class="text-[11px] text-slate-500">Verifikasi awal selesai, sedang dalam proses pendalaman.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FLOATING QUICK TICKET TRACKING BAR -->
    <section class="relative z-20 max-w-4xl mx-auto px-4 sm:px-6 -mt-8 w-full" data-reveal>
        <div class="bg-white rounded-2xl border border-border-subtle p-4 sm:p-5 shadow-xl">
            <form action="{{ route('home') }}" method="GET" id="trackingForm" class="flex flex-col md:flex-row items-stretch gap-3">
                <div class="relative flex-1 flex items-center">
                    <span class="material-symbols-outlined text-slate-400 text-[20px] absolute left-3.5 pointer-events-none">search</span>
                    <input
                        name="q"
                        value="{{ $query ?? request('q') }}"
                        type="text"
                        placeholder="Masukkan kode tiket atau kata kunci laporan (contoh: LHM-2026-001)..."
                        class="w-full pl-11 pr-4 py-2.5 bg-surface border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all duration-200"
                    />
                </div>

                <div class="w-full md:w-56">
                    <select name="category" class="w-full h-full py-2.5 px-3 bg-surface border border-border-subtle rounded-lg text-sm font-medium text-navy focus:outline-none focus:ring-2 focus:ring-navy/20 focus:border-navy transition-all duration-200">
                        <option value="all" @selected(($selectedCategory ?? request('category')) === 'all' || !request('category'))>Semua Kategori Kasus</option>
                        <option value="Kebebasan Berpendapat & Berkumpul" @selected(($selectedCategory ?? request('category')) === 'Kebebasan Berpendapat & Berkumpul')>Kebebasan Berpendapat &amp; Berkumpul</option>
                        <option value="Hak atas Rasa Aman & Tempat Tinggal" @selected(($selectedCategory ?? request('category')) === 'Hak atas Rasa Aman & Tempat Tinggal')>Hak atas Rasa Aman &amp; Tempat Tinggal</option>
                        <option value="Diskriminasi & Intoleransi" @selected(($selectedCategory ?? request('category')) === 'Diskriminasi & Intoleransi')>Diskriminasi &amp; Intoleransi</option>
                        <option value="Penyalahgunaan Wewenang" @selected(($selectedCategory ?? request('category')) === 'Penyalahgunaan Wewenang')>Penyalahgunaan Wewenang</option>
                        <option value="Hak Sipil & Politik" @selected(($selectedCategory ?? request('category')) === 'Hak Sipil & Politik')>Hak Sipil &amp; Politik</option>
                    </select>
                </div>

                <button type="submit" class="px-5 py-2.5 rounded-lg bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold flex items-center justify-center gap-2 shadow-sm hover:shadow active:scale-[0.98] transition-all duration-200 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[18px]">travel_explore</span>
                    <span>Lacak Laporan</span>
                </button>
            </form>

            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between flex-wrap gap-2 text-xs text-slate-500">
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[15px] text-crimson">vpn_key</span>
                    Lacak status penanganan pengaduan menggunakan nomor tiket atau kata kunci judul.
                </span>
                @if(request()->filled('q') || (request()->filled('category') && request('category') !== 'all'))
                    <a href="{{ route('home') }}" class="text-crimson font-semibold hover:underline">Reset Pencarian</a>
                @endif
            </div>
        </div>

        <!-- SEARCH RESULTS -->
        @if(request()->filled('q') || (request()->filled('category') && request('category') !== 'all'))
            <div class="mt-4 bg-white rounded-2xl border border-border-subtle p-5 sm:p-6 shadow-md" data-reveal>
                <div class="flex items-center justify-between gap-4 pb-4 border-b border-border-subtle">
                    <div>
                        <h3 class="font-display font-bold text-base text-navy">Hasil Pelacakan Tiket Pengaduan</h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Ditemukan {{ $searchResults->count() }} laporan
                            @if(request()->filled('q'))
                                untuk kata kunci "<span class="font-semibold text-navy">{{ request('q') }}</span>"
                            @endif
                        </p>
                    </div>
                </div>

                @if($searchResults->isNotEmpty())
                    <div class="mt-4 flex flex-col gap-3">
                        @foreach($searchResults as $result)
                            @php
                                $statusMap = [
                                    'pending' => ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500 animate-pulse'],
                                    'diproses' => ['label' => 'Diproses', 'class' => 'bg-blue-50 text-blue-700 border-blue-200', 'dot' => 'bg-blue-600 animate-pulse'],
                                    'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-600'],
                                    'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-700 border-rose-200', 'dot' => 'bg-rose-600'],
                                ];
                                $badge = $statusMap[$result->status] ?? ['label' => ucfirst($result->status), 'class' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'];
                            @endphp
                            <div class="p-4 rounded-xl bg-surface border border-border-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all duration-300 ease-out hover:-translate-y-0.5 hover:shadow-md">
                                <div class="flex flex-col gap-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-mono font-bold text-xs text-navy bg-white border border-border-subtle px-2.5 py-0.5 rounded">
                                            {{ $result->ticket_code }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                            <span>{{ $badge['label'] }}</span>
                                        </span>
                                        <span class="text-xs text-slate-500">
                                            {{ \Illuminate\Support\Carbon::parse($result->created_at)->translatedFormat('d M Y, H:i') }} WIB
                                        </span>
                                    </div>
                                    <h4 class="font-display font-semibold text-sm sm:text-base text-navy mt-1">
                                        {{ $result->title }}
                                    </h4>
                                    <p class="text-xs text-slate-500">Kategori: {{ $result->category }}</p>
                                </div>

                                @auth
                                    <a href="{{ route('reports.show', $result->id) }}" class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-navy text-white text-xs font-semibold hover:bg-navy-light transition-colors">
                                        <span>Lihat Detail</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                @endauth
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="mt-4 p-6 rounded-xl bg-surface border border-border-subtle flex items-center gap-3 text-slate-600">
                        <span class="material-symbols-outlined text-crimson text-[24px]">search_off</span>
                        <div>
                            <p class="text-sm font-semibold text-navy">Tiket tidak ditemukan</p>
                            <p class="text-xs text-slate-500">Tidak ada laporan yang cocok dengan kode tiket atau kata kunci yang Anda masukkan.</p>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </section>

    <!-- HOW IT WORKS SECTION (id="alur-pengaduan") -->
    <section id="alur-pengaduan" class="scroll-mt-24 w-full py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="max-w-2xl mb-10" data-reveal>
                <span class="text-xs font-semibold uppercase tracking-wider text-crimson">Alur Pengaduan Resmi</span>
                <h2 class="font-display font-bold text-2xl sm:text-3xl text-navy mt-1">
                    Alur Mudah &amp; Transparan Melaporkan Pelanggaran
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2">
                    Setiap laporan melalui tahapan verifikasi terstruktur dan dapat dipantau secara berkala melalui kode tiket unik.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div data-reveal data-delay="100" class="p-6 rounded-2xl bg-white border border-border-subtle shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-display font-extrabold text-2xl text-crimson">01</span>
                        <span class="material-symbols-outlined text-navy text-[24px]">edit_document</span>
                    </div>
                    <h3 class="font-display font-bold text-base text-navy mb-2">Tulis Laporan &amp; Unggah Bukti</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Isi formulir pengaduan dengan rincian kronologi, lokasi, tanggal peristiwa, serta lampiran dokumen pendukung.
                    </p>
                </div>

                <div data-reveal data-delay="200" class="p-6 rounded-2xl bg-white border border-border-subtle shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-display font-extrabold text-2xl text-navy">02</span>
                        <span class="material-symbols-outlined text-navy text-[24px]">policy</span>
                    </div>
                    <h3 class="font-display font-bold text-base text-navy mb-2">Verifikasi Independen</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Tim Verifikator HAM menelaah kelengkapan berkas, kategori pelanggaran, dan mencatat tindak lanjut resmi.
                    </p>
                </div>

                <div data-reveal data-delay="300" class="p-6 rounded-2xl bg-white border border-border-subtle shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-display font-extrabold text-2xl text-crimson">03</span>
                        <span class="material-symbols-outlined text-navy text-[24px]">monitoring</span>
                    </div>
                    <h3 class="font-display font-bold text-base text-navy mb-2">Pantau Tindak Lanjut</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Pantau perkembangan status laporan dan catatan verifikator kapan pun menggunakan kode tiket Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 CORE PILLARS SECTION (id="pilar-asta-cipta") -->
    <section id="pilar-asta-cipta" class="scroll-mt-24 w-full py-20 bg-white border-y border-border-subtle">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-12" data-reveal>
                <span class="inline-block px-3 py-1 rounded-full bg-slate-100 border border-border-subtle text-navy text-xs font-semibold uppercase tracking-wider">
                    Pilar Fondasi Asta Cipta
                </span>
                <h2 class="font-display font-bold text-2xl sm:text-3xl text-navy mt-3">
                    Tiga Pilar Tegaknya Keadilan &amp; Martabat Warga
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2 leading-relaxed">
                    Mengokohkan amanat konstitusi Republik Indonesia melalui pengawasan berkeadilan, keterbukaan informasi, dan penegakan hak asasi manusia.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div data-reveal data-delay="100" class="bg-surface rounded-2xl border border-border-subtle p-7 flex flex-col justify-between shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-white border border-border-subtle text-navy flex items-center justify-center mb-5 shadow-sm">
                            <span class="material-symbols-outlined text-[26px]">shield</span>
                        </div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-crimson">Pilar 01</span>
                        <h3 class="font-display font-bold text-lg text-navy mt-1 mb-2">Ideologi Pancasila</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Menjamin keadilan sosial bagi seluruh rakyat Indonesia tanpa diskriminasi sesuai amanat konstitusi dan UUD 1945.
                        </p>
                    </div>
                    <div class="pt-5 mt-6 border-t border-border-subtle flex flex-wrap gap-1.5">
                        <span class="px-2.5 py-1 rounded bg-white border border-border-subtle text-xs font-medium text-slate-700">Toleransi</span>
                        <span class="px-2.5 py-1 rounded bg-white border border-border-subtle text-xs font-medium text-slate-700">Kesetaraan Warga</span>
                    </div>
                </div>

                <div data-reveal data-delay="200" class="bg-surface rounded-2xl border border-border-subtle p-7 flex flex-col justify-between shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-red-50 border border-red-200 text-crimson flex items-center justify-center mb-5 shadow-sm">
                            <span class="material-symbols-outlined text-[26px]">record_voice_over</span>
                        </div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-crimson">Pilar 02</span>
                        <h3 class="font-display font-bold text-lg text-navy mt-1 mb-2">Demokrasi Partisipatif</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Membuka ruang publik yang aman dan terlindungi untuk kebebasan berpendapat dan partisipasi aktif masyarakat sipil.
                        </p>
                    </div>
                    <div class="pt-5 mt-6 border-t border-border-subtle flex flex-wrap gap-1.5">
                        <span class="px-2.5 py-1 rounded bg-white border border-border-subtle text-xs font-medium text-slate-700">Kebebasan Berekspresi</span>
                        <span class="px-2.5 py-1 rounded bg-white border border-border-subtle text-xs font-medium text-slate-700">Aspirasi Publik</span>
                    </div>
                </div>

                <div data-reveal data-delay="300" class="bg-surface rounded-2xl border border-border-subtle p-7 flex flex-col justify-between shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center mb-5 shadow-sm">
                            <span class="material-symbols-outlined text-[26px]">balance</span>
                        </div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-crimson">Pilar 03</span>
                        <h3 class="font-display font-bold text-lg text-navy mt-1 mb-2">Perlindungan HAM</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Mekanisme respons cepat terhadap dugaan pelanggaran hak asasi, perlindungan saksi dan korban, serta keadilan restoratif.
                        </p>
                    </div>
                    <div class="pt-5 mt-6 border-t border-border-subtle flex flex-wrap gap-1.5">
                        <span class="px-2.5 py-1 rounded bg-white border border-border-subtle text-xs font-medium text-slate-700">Perlindungan Saksi</span>
                        <span class="px-2.5 py-1 rounded bg-white border border-border-subtle text-xs font-medium text-slate-700">Investigasi Terbuka</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PUBLIC STATS & CTA BAND -->
    <section class="w-full py-16 bg-navy text-white">
        <div class="max-w-7xl mx-auto px-6 flex flex-col gap-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6" data-reveal>
                <div class="max-w-2xl">
                    <span class="text-xs font-semibold uppercase tracking-wider text-red-400">Solidaritas &amp; Perlindungan Demokrasi</span>
                    <h2 class="font-display font-bold text-2xl sm:text-3xl text-white mt-1">
                        Setiap Suara Berharga, Setiap Hak Wajib Dilindungi.
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 mt-2">
                        Laporkan dugaan pelanggaran hak asasi manusia secara resmi untuk mendapatkan pendampingan dan tindak lanjut yang adil.
                    </p>
                </div>
                <a href="{{ route('reports.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-md hover:shadow-lg active:scale-[0.98] transition-all duration-200 shrink-0">
                    <span class="material-symbols-outlined text-[20px]">add_circle</span>
                    <span>Mulai Buat Pengaduan</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-8 border-t border-slate-800">
                <div data-reveal data-delay="100" class="p-5 rounded-xl bg-navy-light border border-slate-700/70 flex items-center gap-4 transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div class="w-11 h-11 rounded-lg bg-white/10 text-red-400 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">folder_open</span>
                    </div>
                    <div>
                        <div class="font-display font-bold text-2xl text-white tabular-nums">{{ $stats['total'] ?? 0 }}</div>
                        <div class="text-xs text-slate-300">Total Laporan Terdaftar</div>
                    </div>
                </div>

                <div data-reveal data-delay="200" class="p-5 rounded-xl bg-navy-light border border-slate-700/70 flex items-center gap-4 transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div class="w-11 h-11 rounded-lg bg-white/10 text-blue-400 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">sync</span>
                    </div>
                    <div>
                        <div class="font-display font-bold text-2xl text-white tabular-nums">{{ $stats['diproses'] ?? 0 }}</div>
                        <div class="text-xs text-slate-300">Laporan Sedang Diproses</div>
                    </div>
                </div>

                <div data-reveal data-delay="300" class="p-5 rounded-xl bg-navy-light border border-slate-700/70 flex items-center gap-4 transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div class="w-11 h-11 rounded-lg bg-white/10 text-emerald-400 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">task_alt</span>
                    </div>
                    <div>
                        <div class="font-display font-bold text-2xl text-white tabular-nums">{{ $stats['selesai'] ?? 0 }}</div>
                        <div class="text-xs text-slate-300">Kasus Selesai Ditangani</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection