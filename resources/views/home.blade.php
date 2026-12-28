@extends('layouts.app')

@section('title', 'LaporHAM — Portal Pengaduan HAM & Aspirasi Demokrasi')

@section('content')
    @php
        $portfolioLocked = \App\Support\PortfolioLock::isEnabled();
    @endphp

    <!-- DEEP NAVY HERO SECTION -->
    <section id="beranda" aria-labelledby="hero-heading" class="scroll-mt-24 relative w-full bg-[#131b2e] text-white overflow-hidden pt-10 pb-20 sm:pt-14 sm:pb-24 lg:pt-16 lg:pb-28 hero-grid-pattern">
        <!-- Ambient Institutional Glow -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#bb0112]/15 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Value Proposition -->
                <div class="lg:col-span-7 flex flex-col items-start gap-5" data-reveal>
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#1e293b] border border-slate-700 text-xs font-semibold uppercase tracking-wider text-slate-100">
                        <span class="w-2 h-2 rounded-full bg-[#bb0112] animate-pulse" aria-hidden="true"></span>
                        <span>Implementasi Asta Cipta — Pancasila, Demokrasi &amp; HAM</span>
                    </div>

                    <h1 id="hero-heading" class="font-display font-extrabold text-3xl sm:text-4xl lg:text-[2.85rem] xl:text-5xl tracking-tight leading-[1.12] text-white">
                        Suarakan Kebenaran, <br class="hidden sm:inline" />
                        <span class="text-red-300">Lindungi Hak Asasi</span> Manusia.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-200 max-w-2xl leading-relaxed">
                        Saluran pengaduan dugaan pelanggaran HAM dan aspirasi demokrasi yang akuntabel, independen, serta menjamin kerahasiaan identitas pelapor di seluruh Indonesia.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-2 w-full sm:w-auto">
                        @if($portfolioLocked)
                            <a href="#alur-pengaduan"
                               class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-[#bb0112] hover:bg-[#99000e] text-white text-sm font-semibold shadow-lg hover:shadow-xl active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 focus-visible:ring-offset-[#131b2e]">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">route</span>
                                <span>Lihat Alur Pengaduan</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        @else
                            <a href="{{ route('reports.create') }}"
                               class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-xl bg-[#bb0112] hover:bg-[#99000e] text-white text-sm font-semibold shadow-lg hover:shadow-xl active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 focus-visible:ring-offset-[#131b2e]">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">campaign</span>
                                <span>Buat Pengaduan Sekarang</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        @endif

                        <a href="#pilar-asta-cipta"
                           class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#1e293b] hover:bg-slate-800 text-white border border-slate-600 hover:border-slate-500 text-sm font-semibold active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 focus-visible:ring-offset-[#131b2e]">
                            <span class="material-symbols-outlined text-[20px] text-red-300" aria-hidden="true">shield</span>
                            <span>Pilar Asta Cipta</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-5 pt-4 w-full text-xs font-medium text-slate-200">
                        <span class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-red-300 shrink-0" aria-hidden="true">verified_user</span>
                            <span>Perlindungan Identitas Pelapor</span>
                        </span>
                        <span class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-sky-300 shrink-0" aria-hidden="true">gavel</span>
                            <span>Verifikasi Tim Independen</span>
                        </span>
                        <span class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-emerald-300 shrink-0" aria-hidden="true">monitoring</span>
                            <span>Pelacakan Tiket Real-Time</span>
                        </span>
                    </div>
                </div>

                <!-- Right Live Ticket Preview Card -->
                <div class="lg:col-span-5 w-full" data-reveal data-delay="100">
                    <div class="animate-float-slow bg-white text-[#131b2e] rounded-2xl border border-[#e2e8f0] shadow-2xl overflow-hidden">
                        <div class="px-6 py-4 bg-[#f8fafc] border-b border-[#e2e8f0] flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-[#131b2e] text-white flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">assignment_turned_in</span>
                                </div>
                                <div class="min-w-0">
                                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600">Contoh Tiket Aktif</span>
                                    <span class="font-mono text-sm font-bold text-[#131b2e]">LHM-2026-001</span>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-800 border border-blue-200 text-xs font-semibold shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse" aria-hidden="true"></span>
                                <span>Diproses</span>
                            </span>
                        </div>

                        <div class="p-6 flex flex-col gap-4">
                            <div>
                                <h2 class="font-display font-bold text-base text-[#131b2e] leading-snug">
                                    Pembubaran Paksa Forum Aspirasi Publik Mahasiswa
                                </h2>
                                <p class="text-xs text-slate-600 mt-1.5 flex items-center gap-2 flex-wrap">
                                    <span>Kebebasan Berpendapat &amp; Berkumpul</span>
                                    <span aria-hidden="true">&bull;</span>
                                    <span>14 Okt 2026</span>
                                </p>
                            </div>

                            <div class="space-y-3.5 pt-3.5 border-t border-[#e2e8f0]">
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check</span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-[#131b2e]">Laporan Diterima Sistem</p>
                                        <p class="text-xs text-slate-600 mt-0.5">Berkas pengaduan tercatat dan mendapatkan nomor tiket.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center shrink-0 mt-0.5">
                                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">sync</span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-[#131b2e]">Penelaahan Verifikator HAM</p>
                                        <p class="text-xs text-slate-600 mt-0.5">Verifikasi awal selesai, sedang dalam proses pendalaman.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FLOATING ENTERPRISE TICKET TRACKING GATEWAY -->
    <section aria-labelledby="tracking-gateway-heading" class="relative z-20 max-w-5xl mx-auto px-4 sm:px-6 -mt-10 w-full" data-reveal>
        <div class="bg-white rounded-2xl border border-[#e2e8f0] p-5 sm:p-6 shadow-2xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-[#bb0112]/10 text-[#bb0112] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">travel_explore</span>
                    </span>
                    <div>
                        <h2 id="tracking-gateway-heading" class="font-display font-bold text-sm sm:text-base text-[#131b2e]">
                            Gerbang Pelacakan Tiket Pengaduan
                        </h2>
                        <p class="text-xs text-slate-600">Pantau status penelaahan laporan secara transparan menggunakan kode tiket atau kata kunci.</p>
                    </div>
                </div>
                @if(! $portfolioLocked && (($hasSearch ?? false) || ($searchInvalid ?? false)))
                    <a href="{{ route('home') }}"
                       class="min-h-[44px] px-3 inline-flex items-center gap-1.5 text-xs font-semibold text-[#bb0112] hover:text-[#99000e] hover:bg-red-50 rounded-lg transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 shrink-0">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                        <span>Reset Pencarian</span>
                    </a>
                @endif
            </div>

            @if($portfolioLocked)
                <div class="p-4 sm:p-5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] flex items-start gap-3.5 text-slate-700">
                    <span class="w-9 h-9 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 flex items-center justify-center shrink-0" aria-hidden="true">
                        <span class="material-symbols-outlined text-[20px]">lock</span>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-[#131b2e]">Pencarian Tiket &amp; Pengajuan Aduan Dinonaktifkan</p>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                            Untuk menjaga keamanan dan privasi pada pratinjau publik mode demo portofolio, formulir pencarian tiket, detail laporan, dan pengajuan aduan baru dinonaktifkan sementara.
                        </p>
                    </div>
                </div>
            @else
                <form action="{{ route('home') }}" method="GET" id="trackingForm" class="flex flex-col md:flex-row items-stretch gap-3">
                    <div class="relative flex-1 flex items-center">
                        <label for="ticket-search-input" class="sr-only">Kode tiket atau kata kunci laporan</label>
                        <span class="material-symbols-outlined text-slate-500 text-[20px] absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                        <input
                            id="ticket-search-input"
                            name="q"
                            value="{{ $query ?? '' }}"
                            maxlength="100"
                            type="text"
                            placeholder="Masukkan kode tiket atau kata kunci (contoh: LHM-2026-001)..."
                            class="w-full min-h-[44px] h-11 pl-11 pr-4 bg-[#f8fafc] border border-[#e2e8f0] rounded-xl text-sm text-[#131b2e] placeholder:text-slate-500 focus:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 focus:border-[#131b2e] transition-all duration-200"
                        />
                    </div>

                    <div class="w-full md:w-64 relative">
                        <label for="ticket-category-select" class="sr-only">Kategori Kasus</label>
                        <select
                            id="ticket-category-select"
                            name="category"
                            class="w-full min-h-[44px] h-11 pl-3.5 pr-9 bg-[#f8fafc] border border-[#e2e8f0] rounded-xl text-sm font-medium text-[#131b2e] appearance-none cursor-pointer focus:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 focus:border-[#131b2e] transition-all duration-200"
                        >
                            <option value="all" @selected(($selectedCategory ?? 'all') === 'all')>Semua Kategori Kasus</option>
                            <option value="Kebebasan Berpendapat & Berkumpul" @selected(($selectedCategory ?? 'all') === 'Kebebasan Berpendapat & Berkumpul')>Kebebasan Berpendapat &amp; Berkumpul</option>
                            <option value="Hak atas Rasa Aman & Tempat Tinggal" @selected(($selectedCategory ?? 'all') === 'Hak atas Rasa Aman & Tempat Tinggal')>Hak atas Rasa Aman &amp; Tempat Tinggal</option>
                            <option value="Diskriminasi & Intoleransi" @selected(($selectedCategory ?? 'all') === 'Diskriminasi & Intoleransi')>Diskriminasi &amp; Intoleransi</option>
                            <option value="Penyalahgunaan Wewenang" @selected(($selectedCategory ?? 'all') === 'Penyalahgunaan Wewenang')>Penyalahgunaan Wewenang</option>
                            <option value="Hak Sipil & Politik" @selected(($selectedCategory ?? 'all') === 'Hak Sipil & Politik')>Hak Sipil &amp; Politik</option>
                        </select>
                        <span class="material-symbols-outlined text-slate-500 text-[20px] absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">expand_more</span>
                    </div>

                    <button type="submit"
                            class="min-h-[44px] h-11 px-6 rounded-xl bg-[#bb0112] hover:bg-[#99000e] text-white text-sm font-semibold inline-flex items-center justify-center gap-2 shadow-sm hover:shadow-md active:scale-[0.98] transition-all duration-200 whitespace-nowrap cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                        <span>Lacak Laporan</span>
                    </button>
                </form>

                @if($searchInvalid ?? false)
                    <div role="alert" class="mt-3 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs font-medium text-amber-900 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-amber-700 shrink-0" aria-hidden="true">info</span>
                        <span>Parameter pencarian tidak valid. Gunakan huruf, angka, spasi, atau tanda baca standar (maksimal 100 karakter).</span>
                    </div>
                @endif

                <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between flex-wrap gap-2 text-xs text-slate-600">
                    <span class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-[#bb0112]" aria-hidden="true">vpn_key</span>
                        <span>Data pribadi pelapor (NIK &amp; telepon) disamarkan dari hasil pencarian publik.</span>
                    </span>
                </div>
            @endif
        </div>

        <!-- SEARCH RESULTS -->
        @if(! $portfolioLocked && ($hasSearch ?? false))
            <div class="mt-5 bg-white rounded-2xl border border-[#e2e8f0] p-5 sm:p-6 shadow-md" data-reveal>
                <div class="flex items-center justify-between gap-4 pb-4 border-b border-[#e2e8f0]">
                    <div>
                        <h3 class="font-display font-bold text-base text-[#131b2e]">Hasil Pelacakan Tiket Pengaduan</h3>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Ditemukan {{ $searchResults->count() }} laporan
                            @if(filled($query ?? null))
                                untuk kata kunci "<span class="font-semibold text-[#131b2e]">{{ $query }}</span>"
                            @endif
                        </p>
                    </div>
                </div>

                @if($searchResults->isNotEmpty())
                    <div class="mt-4 flex flex-col gap-3">
                        @foreach($searchResults as $result)
                            @php
                                $statusMap = [
                                    'pending' => ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot' => 'bg-amber-500 animate-pulse'],
                                    'diproses' => ['label' => 'Diproses', 'class' => 'bg-blue-50 text-blue-800 border-blue-200', 'dot' => 'bg-blue-600 animate-pulse'],
                                    'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200', 'dot' => 'bg-emerald-600'],
                                    'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-800 border-rose-200', 'dot' => 'bg-rose-600'],
                                ];
                                $badge = $statusMap[$result->status] ?? ['label' => ucfirst($result->status), 'class' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'];
                            @endphp
                            <article class="p-4 sm:p-5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300">
                                <div class="flex flex-col gap-1.5 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-mono font-bold text-xs text-[#131b2e] bg-white border border-[#e2e8f0] px-2.5 py-1 rounded-md">
                                            {{ $result->ticket_code }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}" aria-hidden="true"></span>
                                            <span>{{ $badge['label'] }}</span>
                                        </span>
                                        <span class="text-xs text-slate-600">
                                            {{ \Illuminate\Support\Carbon::parse($result->created_at)->translatedFormat('d M Y, H:i') }} WIB
                                        </span>
                                    </div>
                                    <h4 class="font-display font-semibold text-sm sm:text-base text-[#131b2e] mt-0.5">
                                        {{ $result->title }}
                                    </h4>
                                    <p class="text-xs text-slate-600">Kategori: {{ $result->category }}</p>
                                </div>

                                @auth
                                    <a href="{{ route('reports.show', $result->id) }}"
                                       class="shrink-0 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#131b2e] text-white text-xs font-semibold hover:bg-[#1e293b] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                                        <span>Lihat Detail</span>
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                    </a>
                                @endauth
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="mt-4 p-6 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] flex items-center gap-3.5 text-slate-700">
                        <span class="material-symbols-outlined text-[#bb0112] text-[24px] shrink-0" aria-hidden="true">search_off</span>
                        <div>
                            <p class="text-sm font-semibold text-[#131b2e]">Tiket tidak ditemukan</p>
                            <p class="text-xs text-slate-600 mt-0.5">Tidak ada laporan yang cocok dengan kode tiket atau kata kunci yang Anda masukkan.</p>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </section>

    <!-- 4-STEP HOW IT WORKS SECTION (id="alur-pengaduan") -->
    <section id="alur-pengaduan" aria-labelledby="alur-heading" class="scroll-mt-24 w-full py-20 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="max-w-2xl mb-12" data-reveal>
                <span class="text-xs font-semibold uppercase tracking-wider text-[#bb0112]">Alur Pengaduan Resmi</span>
                <h2 id="alur-heading" class="font-display font-bold text-2xl sm:text-3xl text-[#131b2e] mt-1.5">
                    4 Langkah Mudah &amp; Transparan Melaporkan Pelanggaran
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5 leading-relaxed">
                    Setiap pengaduan diproses melalui tahapan verifikasi berstandar institusional dan dapat dipantau secara berkala melalui kode tiket unik.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7">
                <article tabindex="0" data-reveal data-delay="100"
                         class="group p-6 sm:p-7 rounded-2xl bg-white border border-[#e2e8f0] shadow-sm transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <div class="flex items-center justify-between mb-5">
                        <span class="font-display font-extrabold text-2xl text-[#bb0112]">01</span>
                        <span class="w-10 h-10 rounded-xl bg-red-50 border border-red-100 text-[#bb0112] flex items-center justify-center transition-colors duration-200 group-hover:bg-[#bb0112] group-hover:text-white">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">edit_document</span>
                        </span>
                    </div>
                    <h3 class="font-display font-bold text-base text-[#131b2e] mb-2">Tulis Laporan &amp; Bukti</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Isi formulir pengaduan dengan kronologi lengkap, lokasi, tanggal peristiwa, serta unggah dokumen bukti secara aman.
                    </p>
                </article>

                <article tabindex="0" data-reveal data-delay="200"
                         class="group p-6 sm:p-7 rounded-2xl bg-white border border-[#e2e8f0] shadow-sm transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <div class="flex items-center justify-between mb-5">
                        <span class="font-display font-extrabold text-2xl text-[#131b2e]">02</span>
                        <span class="w-10 h-10 rounded-xl bg-slate-100 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center transition-colors duration-200 group-hover:bg-[#131b2e] group-hover:text-white">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">policy</span>
                        </span>
                    </div>
                    <h3 class="font-display font-bold text-base text-[#131b2e] mb-2">Verifikasi Independen</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Tim Verifikator HAM menelaah validitas berkas, klasifikasi pelanggaran, dan menerbitkan nomor tiket pelacakan resmi.
                    </p>
                </article>

                <article tabindex="0" data-reveal data-delay="300"
                         class="group p-6 sm:p-7 rounded-2xl bg-white border border-[#e2e8f0] shadow-sm transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <div class="flex items-center justify-between mb-5">
                        <span class="font-display font-extrabold text-2xl text-[#bb0112]">03</span>
                        <span class="w-10 h-10 rounded-xl bg-red-50 border border-red-100 text-[#bb0112] flex items-center justify-center transition-colors duration-200 group-hover:bg-[#bb0112] group-hover:text-white">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">gavel</span>
                        </span>
                    </div>
                    <h3 class="font-display font-bold text-base text-[#131b2e] mb-2">Investigasi &amp; Mediasi</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Pendalaman fakta lapangan, koordinasi perlindungan saksi/korban, serta rekomendasi penyelesaian yang adil dan akuntabel.
                    </p>
                </article>

                <article tabindex="0" data-reveal data-delay="400"
                         class="group p-6 sm:p-7 rounded-2xl bg-white border border-[#e2e8f0] shadow-sm transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <div class="flex items-center justify-between mb-5">
                        <span class="font-display font-extrabold text-2xl text-[#131b2e]">04</span>
                        <span class="w-10 h-10 rounded-xl bg-slate-100 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center transition-colors duration-200 group-hover:bg-[#131b2e] group-hover:text-white">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">monitoring</span>
                        </span>
                    </div>
                    <h3 class="font-display font-bold text-base text-[#131b2e] mb-2">Pantau Tindak Lanjut</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Lacak riwayat pembaruan status dan catatan resmi verifikator kapan pun melalui gerbang pelacakan tiket LaporHAM.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- 3 CORE PILLARS SECTION (id="pilar-asta-cipta") -->
    <section id="pilar-asta-cipta" aria-labelledby="pilar-heading" class="scroll-mt-24 w-full py-20 lg:py-24 bg-white border-y border-[#e2e8f0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-3xl mx-auto mb-14" data-reveal>
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#f8fafc] border border-[#e2e8f0] text-[#131b2e] text-xs font-semibold uppercase tracking-wider">
                    Pilar Fondasi Asta Cipta
                </span>
                <h2 id="pilar-heading" class="font-display font-bold text-2xl sm:text-3xl text-[#131b2e] mt-3">
                    Tiga Pilar Tegaknya Keadilan &amp; Martabat Warga
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5 leading-relaxed">
                    Mengokohkan amanat konstitusi Republik Indonesia melalui pengawasan berkeadilan, keterbukaan informasi, dan penegakan hak asasi manusia.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <article tabindex="0" data-reveal data-delay="100"
                         class="bg-[#f8fafc] rounded-2xl border border-[#e2e8f0] p-7 sm:p-8 flex flex-col justify-between shadow-sm transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-white border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center mb-5 shadow-sm">
                            <span class="material-symbols-outlined text-[26px]" aria-hidden="true">shield</span>
                        </div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#bb0112]">Pilar 01</span>
                        <h3 class="font-display font-bold text-lg text-[#131b2e] mt-1 mb-2.5">Ideologi Pancasila</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Menjamin keadilan sosial bagi seluruh rakyat Indonesia tanpa diskriminasi sesuai amanat konstitusi dan UUD 1945.
                        </p>
                    </div>
                    <div class="pt-5 mt-6 border-t border-[#e2e8f0] flex flex-wrap gap-2">
                        <span class="px-2.5 py-1 rounded-md bg-white border border-[#e2e8f0] text-xs font-medium text-[#131b2e]">Toleransi</span>
                        <span class="px-2.5 py-1 rounded-md bg-white border border-[#e2e8f0] text-xs font-medium text-[#131b2e]">Kesetaraan Warga</span>
                    </div>
                </article>

                <article tabindex="0" data-reveal data-delay="200"
                         class="bg-[#f8fafc] rounded-2xl border border-[#e2e8f0] p-7 sm:p-8 flex flex-col justify-between shadow-sm transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-red-50 border border-red-200 text-[#bb0112] flex items-center justify-center mb-5 shadow-sm">
                            <span class="material-symbols-outlined text-[26px]" aria-hidden="true">record_voice_over</span>
                        </div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#bb0112]">Pilar 02</span>
                        <h3 class="font-display font-bold text-lg text-[#131b2e] mt-1 mb-2.5">Demokrasi Partisipatif</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Membuka ruang publik yang aman dan terlindungi untuk kebebasan berpendapat dan partisipasi aktif masyarakat sipil.
                        </p>
                    </div>
                    <div class="pt-5 mt-6 border-t border-[#e2e8f0] flex flex-wrap gap-2">
                        <span class="px-2.5 py-1 rounded-md bg-white border border-[#e2e8f0] text-xs font-medium text-[#131b2e]">Kebebasan Berekspresi</span>
                        <span class="px-2.5 py-1 rounded-md bg-white border border-[#e2e8f0] text-xs font-medium text-[#131b2e]">Aspirasi Publik</span>
                    </div>
                </article>

                <article tabindex="0" data-reveal data-delay="300"
                         class="bg-[#f8fafc] rounded-2xl border border-[#e2e8f0] p-7 sm:p-8 flex flex-col justify-between shadow-sm transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 flex items-center justify-center mb-5 shadow-sm">
                            <span class="material-symbols-outlined text-[26px]" aria-hidden="true">balance</span>
                        </div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#bb0112]">Pilar 03</span>
                        <h3 class="font-display font-bold text-lg text-[#131b2e] mt-1 mb-2.5">Perlindungan HAM</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Mekanisme respons cepat terhadap dugaan pelanggaran hak asasi, perlindungan saksi dan korban, serta keadilan restoratif.
                        </p>
                    </div>
                    <div class="pt-5 mt-6 border-t border-[#e2e8f0] flex flex-wrap gap-2">
                        <span class="px-2.5 py-1 rounded-md bg-white border border-[#e2e8f0] text-xs font-medium text-[#131b2e]">Perlindungan Saksi</span>
                        <span class="px-2.5 py-1 rounded-md bg-white border border-[#e2e8f0] text-xs font-medium text-[#131b2e]">Investigasi Terbuka</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- PUBLIC STATS & CTA BAND -->
    <section aria-labelledby="stats-heading" class="w-full py-16 lg:py-20 bg-[#131b2e] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col gap-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6" data-reveal>
                <div class="max-w-2xl">
                    <span class="text-xs font-semibold uppercase tracking-wider text-red-300">Solidaritas &amp; Perlindungan Demokrasi</span>
                    <h2 id="stats-heading" class="font-display font-bold text-2xl sm:text-3xl text-white mt-1.5">
                        Setiap Suara Berharga, Setiap Hak Wajib Dilindungi.
                    </h2>
                    <p class="text-sm sm:text-base text-slate-200 mt-2 leading-relaxed">
                        Laporkan dugaan pelanggaran hak asasi manusia secara resmi untuk mendapatkan pendampingan dan tindak lanjut yang adil.
                    </p>
                </div>
                @if($portfolioLocked)
                    <a href="#alur-pengaduan"
                       class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#bb0112] hover:bg-[#99000e] text-white text-sm font-semibold shadow-md hover:shadow-lg active:scale-[0.98] transition-all duration-200 shrink-0 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 focus-visible:ring-offset-[#131b2e]">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">route</span>
                        <span>Lihat Alur Pengaduan</span>
                    </a>
                @else
                    <a href="{{ route('reports.create') }}"
                       class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#bb0112] hover:bg-[#99000e] text-white text-sm font-semibold shadow-md hover:shadow-lg active:scale-[0.98] transition-all duration-200 shrink-0 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 focus-visible:ring-offset-[#131b2e]">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_circle</span>
                        <span>Mulai Buat Pengaduan</span>
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6 pt-8 border-t border-slate-800">
                <div data-reveal data-delay="100" class="p-5 sm:p-6 rounded-xl bg-[#1e293b] border border-slate-700/80 flex items-center gap-4 transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div class="w-12 h-12 rounded-xl bg-white/10 text-red-300 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">folder_open</span>
                    </div>
                    <div>
                        <div class="font-display font-bold text-2xl text-white tabular-nums">{{ $stats['total'] ?? 0 }}</div>
                        <div class="text-xs text-slate-200 mt-0.5">Total Laporan Terdaftar</div>
                    </div>
                </div>

                <div data-reveal data-delay="200" class="p-5 sm:p-6 rounded-xl bg-[#1e293b] border border-slate-700/80 flex items-center gap-4 transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div class="w-12 h-12 rounded-xl bg-white/10 text-sky-300 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">sync</span>
                    </div>
                    <div>
                        <div class="font-display font-bold text-2xl text-white tabular-nums">{{ $stats['diproses'] ?? 0 }}</div>
                        <div class="text-xs text-slate-200 mt-0.5">Laporan Sedang Diproses</div>
                    </div>
                </div>

                <div data-reveal data-delay="300" class="p-5 sm:p-6 rounded-xl bg-[#1e293b] border border-slate-700/80 flex items-center gap-4 transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-lg">
                    <div class="w-12 h-12 rounded-xl bg-white/10 text-emerald-300 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">task_alt</span>
                    </div>
                    <div>
                        <div class="font-display font-bold text-2xl text-white tabular-nums">{{ $stats['selesai'] ?? 0 }}</div>
                        <div class="text-xs text-slate-200 mt-0.5">Kasus Selesai Ditangani</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection