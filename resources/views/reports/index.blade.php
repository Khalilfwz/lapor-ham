@extends('layouts.app')

@section('title', 'Laporan Saya — LaporHAM')

@push('styles')
<style>
    /* Instant Status Filter (100% Pure CSS, CSP-Safe) */
    #filter-pending:checked ~ .ticket-list .ticket-card:not([data-status="pending"]),
    #filter-diproses:checked ~ .ticket-list .ticket-card:not([data-status="diproses"]),
    #filter-selesai:checked ~ .ticket-list .ticket-card:not([data-status="selesai"]),
    #filter-ditolak:checked ~ .ticket-list .ticket-card:not([data-status="ditolak"]) {
        display: none;
    }

    #filter-all:checked ~ .filter-tabs label[for="filter-all"],
    #filter-pending:checked ~ .filter-tabs label[for="filter-pending"],
    #filter-diproses:checked ~ .filter-tabs label[for="filter-diproses"],
    #filter-selesai:checked ~ .filter-tabs label[for="filter-selesai"],
    #filter-ditolak:checked ~ .filter-tabs label[for="filter-ditolak"] {
        background-color: #131b2e;
        color: #ffffff;
        border-color: #131b2e;
        box-shadow: 0 1px 3px rgba(19, 27, 46, 0.16);
    }

    #filter-all:checked ~ .filter-tabs label[for="filter-all"] .filter-count,
    #filter-pending:checked ~ .filter-tabs label[for="filter-pending"] .filter-count,
    #filter-diproses:checked ~ .filter-tabs label[for="filter-diproses"] .filter-count,
    #filter-selesai:checked ~ .filter-tabs label[for="filter-selesai"] .filter-count,
    #filter-ditolak:checked ~ .filter-tabs label[for="filter-ditolak"] .filter-count {
        background-color: rgba(255, 255, 255, 0.18);
        color: #ffffff;
    }

    #filter-all:focus-visible ~ .filter-tabs label[for="filter-all"],
    #filter-pending:focus-visible ~ .filter-tabs label[for="filter-pending"],
    #filter-diproses:focus-visible ~ .filter-tabs label[for="filter-diproses"],
    #filter-selesai:focus-visible ~ .filter-tabs label[for="filter-selesai"],
    #filter-ditolak:focus-visible ~ .filter-tabs label[for="filter-ditolak"] {
        outline: 2px solid #bb0112;
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {
        .animate-pulse {
            animation: none !important;
        }
        [data-reveal] {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')
    @php
        $miniStats = [
            'total' => $reports->count(),
            'pending' => $reports->where('status', 'pending')->count(),
            'diproses' => $reports->where('status', 'diproses')->count(),
            'selesai' => $reports->where('status', 'selesai')->count(),
            'ditolak' => $reports->where('status', 'ditolak')->count(),
        ];
    @endphp

    <!-- Dashboard Sub-Header -->
    <section aria-labelledby="reports-page-title" class="w-full bg-white border-b border-[#e2e8f0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-7 flex flex-col md:flex-row md:items-center justify-between gap-4" data-reveal>
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#bb0112] mb-1.5">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">folder_shared</span>
                    <span>Portal Warga Pelapor</span>
                </div>
                <h1 id="reports-page-title" class="font-display font-bold text-2xl sm:text-3xl text-[#131b2e] tracking-tight">
                    Laporan Pengaduan Saya
                </h1>
                <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                    Pantau status verifikasi, catatan tim pemeriksa, dan riwayat penanganan laporan yang Anda ajukan.
                </p>
            </div>
            <a href="{{ route('reports.create') }}"
               class="min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#bb0112] border border-[#99010f] hover:bg-[#99000e] text-white text-sm font-semibold tracking-tight shadow-sm shadow-[#bb0112]/25 hover:shadow-md hover:shadow-[#bb0112]/30 active:scale-[0.98] transition-all duration-200 shrink-0 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                <span class="material-symbols-outlined text-[18px] mr-1.5" aria-hidden="true">add_circle</span>Buat Pengaduan Baru
            </a>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 flex flex-col gap-7">
        <!-- 4 KPI Summary Cards (Deep Visual Icons) -->
        <section aria-label="Ringkasan Status Laporan" class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <!-- Card 1: Total Laporan -->
            <div data-reveal data-delay="100"
                 class="bg-white rounded-xl border border-[#e2e8f0] p-5 flex items-center justify-between gap-3 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200">
                <div class="min-w-0">
                    <span class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">Total Laporan</span>
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-[#131b2e] mt-1.5 tabular-nums">{{ $miniStats['total'] }}</div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-[#f1f5f9] border border-[#e2e8f0] text-[#131b2e] shadow-sm ring-1 ring-inset ring-white/70 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px] text-[#131b2e]" aria-hidden="true">folder_managed</span>
                </div>
            </div>

            <!-- Card 2: Menunggu Verifikasi -->
            <div data-reveal data-delay="200"
                 class="bg-white rounded-xl border border-[#e2e8f0] p-5 flex items-center justify-between gap-3 shadow-sm hover:border-amber-300/80 hover:shadow-md transition-all duration-200">
                <div class="min-w-0">
                    <span class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">Menunggu Verifikasi</span>
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-amber-700 mt-1.5 tabular-nums">{{ $miniStats['pending'] }}</div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-[#fffbeb] border border-amber-200 text-amber-700 shadow-sm ring-1 ring-inset ring-white/80 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px] text-amber-700" aria-hidden="true">pending_actions</span>
                </div>
            </div>

            <!-- Card 3: Sedang Diproses -->
            <div data-reveal data-delay="300"
                 class="bg-white rounded-xl border border-[#e2e8f0] p-5 flex items-center justify-between gap-3 shadow-sm hover:border-blue-300/80 hover:shadow-md transition-all duration-200">
                <div class="min-w-0">
                    <span class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">Sedang Diproses</span>
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-blue-700 mt-1.5 tabular-nums">{{ $miniStats['diproses'] }}</div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-[#eff6ff] border border-blue-200 text-blue-700 shadow-sm ring-1 ring-inset ring-white/80 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px] text-blue-700" aria-hidden="true">sync</span>
                </div>
            </div>

            <!-- Card 4: Selesai -->
            <div data-reveal data-delay="300"
                 class="bg-white rounded-xl border border-[#e2e8f0] p-5 flex items-center justify-between gap-3 shadow-sm hover:border-emerald-300/80 hover:shadow-md transition-all duration-200">
                <div class="min-w-0">
                    <span class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">Selesai</span>
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-emerald-700 mt-1.5 tabular-nums">{{ $miniStats['selesai'] }}</div>
                </div>
                <div class="w-9 h-9 rounded-lg bg-[#ecfdf5] border border-emerald-200 text-emerald-700 shadow-sm ring-1 ring-inset ring-white/80 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px] text-emerald-700" aria-hidden="true">verified</span>
                </div>
            </div>
        </section>

        <!-- Instant Status Filter + Ticket List -->
        <section aria-label="Daftar Tiket Pengaduan" class="flex flex-col gap-5" data-reveal>
            @if($reports->isNotEmpty())
                <input type="radio" name="status_filter" id="filter-all" class="sr-only" checked>
                <input type="radio" name="status_filter" id="filter-pending" class="sr-only">
                <input type="radio" name="status_filter" id="filter-diproses" class="sr-only">
                <input type="radio" name="status_filter" id="filter-selesai" class="sr-only">
                <input type="radio" name="status_filter" id="filter-ditolak" class="sr-only">

                <div class="filter-tabs bg-white rounded-xl border border-[#e2e8f0] p-2 flex items-center gap-2 overflow-x-auto shadow-sm" role="tablist" aria-label="Filter Status Laporan">
                    <label for="filter-all"
                           class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-transparent text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#131b2e] hover:bg-slate-100 transition-all duration-200 cursor-pointer whitespace-nowrap select-none">
                        <span>Semua</span>
                        <span class="filter-count px-2 py-0.5 rounded-full bg-slate-100 text-[#131b2e] text-[11px] font-bold tabular-nums">{{ $miniStats['total'] }}</span>
                    </label>

                    <label for="filter-pending"
                           class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-transparent text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#131b2e] hover:bg-slate-100 transition-all duration-200 cursor-pointer whitespace-nowrap select-none">
                        <span>Menunggu</span>
                        <span class="filter-count px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[11px] font-bold tabular-nums">{{ $miniStats['pending'] }}</span>
                    </label>

                    <label for="filter-diproses"
                           class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-transparent text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#131b2e] hover:bg-slate-100 transition-all duration-200 cursor-pointer whitespace-nowrap select-none">
                        <span>Diproses</span>
                        <span class="filter-count px-2 py-0.5 rounded-full bg-blue-50 text-blue-800 text-[11px] font-bold tabular-nums">{{ $miniStats['diproses'] }}</span>
                    </label>

                    <label for="filter-selesai"
                           class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-transparent text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#131b2e] hover:bg-slate-100 transition-all duration-200 cursor-pointer whitespace-nowrap select-none">
                        <span>Selesai</span>
                        <span class="filter-count px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-bold tabular-nums">{{ $miniStats['selesai'] }}</span>
                    </label>

                    <label for="filter-ditolak"
                           class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-transparent text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#131b2e] hover:bg-slate-100 transition-all duration-200 cursor-pointer whitespace-nowrap select-none">
                        <span>Ditolak</span>
                        <span class="filter-count px-2 py-0.5 rounded-full bg-rose-50 text-rose-800 text-[11px] font-bold tabular-nums">{{ $miniStats['ditolak'] }}</span>
                    </label>
                </div>
            @endif

            <div class="ticket-list grid grid-cols-1 gap-4">
                @forelse($reports as $report)
                    @php
                        $badgeMap = [
                            'pending' => [
                                'label' => 'Menunggu',
                                'class' => 'bg-amber-50 text-amber-800 border-amber-200',
                                'dot' => 'bg-amber-500 animate-pulse',
                                'accent' => 'border-l-amber-500',
                            ],
                            'diproses' => [
                                'label' => 'Diproses',
                                'class' => 'bg-blue-50 text-blue-800 border-blue-200',
                                'dot' => 'bg-blue-600 animate-pulse',
                                'accent' => 'border-l-blue-600',
                            ],
                            'selesai' => [
                                'label' => 'Selesai',
                                'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                'dot' => 'bg-emerald-600',
                                'accent' => 'border-l-emerald-600',
                            ],
                            'ditolak' => [
                                'label' => 'Ditolak',
                                'class' => 'bg-rose-50 text-rose-800 border-rose-200',
                                'dot' => 'bg-rose-600',
                                'accent' => 'border-l-rose-600',
                            ],
                        ];
                        $badge = $badgeMap[$report->status] ?? [
                            'label' => ucfirst($report->status),
                            'class' => 'bg-slate-100 text-slate-700 border-slate-200',
                            'dot' => 'bg-slate-500',
                            'accent' => 'border-l-slate-400',
                        ];

                        $step1Active = in_array($report->status, ['pending', 'diproses', 'selesai', 'ditolak'], true);
                        $step2Active = in_array($report->status, ['diproses', 'selesai', 'ditolak'], true);
                        $step3Done = $report->status === 'selesai';
                        $step3Rejected = $report->status === 'ditolak';
                    @endphp

                    <article data-status="{{ $report->status }}"
                             class="ticket-card bg-white rounded-xl border border-[#e2e8f0] border-l-4 {{ $badge['accent'] }} p-5 sm:p-6 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        <div class="flex flex-col gap-2.5 min-w-0 flex-1">
                            <!-- Ticket Code, Status Badge & Date -->
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="font-mono font-bold text-xs text-[#131b2e] bg-[#f8fafc] border border-[#e2e8f0] px-2.5 py-1 rounded-md">
                                    #{{ $report->ticket_code }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}" aria-hidden="true"></span>
                                    <span>{{ $badge['label'] }}</span>
                                </span>
                                <span class="text-xs font-medium text-slate-600">
                                    {{ $report->incident_date?->translatedFormat('d M Y') ?? $report->created_at?->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            <!-- Title & Context Snippet -->
                            <div>
                                <h2 class="font-display font-bold text-base sm:text-lg text-[#131b2e] leading-snug">
                                    {{ $report->title }}
                                </h2>
                                <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                                    {{ \Illuminate\Support\Str::limit($report->description, 110) }}
                                </p>
                            </div>

                            <!-- Metadata -->
                            <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs text-slate-600">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-[#bb0112]" aria-hidden="true">category</span>
                                    <span>{{ $report->category }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-slate-500" aria-hidden="true">location_on</span>
                                    <span>{{ $report->incident_location }}</span>
                                </span>
                            </div>

                            <!-- 3-Stage Mini Progress Indicator -->
                            <div class="pt-2.5 mt-1 border-t border-slate-100 flex flex-wrap items-center gap-2 sm:gap-3 text-xs" aria-label="Progres Penanganan Tiket">
                                <span class="inline-flex items-center gap-1.5 font-semibold {{ $step1Active ? 'text-emerald-700' : 'text-slate-400' }}">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">{{ $step1Active ? 'check_circle' : 'radio_button_unchecked' }}</span>
                                    <span>1. Terkirim</span>
                                </span>

                                <span class="material-symbols-outlined text-[14px] text-slate-400" aria-hidden="true">arrow_forward</span>

                                <span class="inline-flex items-center gap-1.5 {{ $report->status === 'diproses' ? 'font-semibold text-blue-700' : ($step2Active ? 'font-semibold text-emerald-700' : 'font-medium text-slate-500') }}">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">
                                        @if($report->status === 'diproses')
                                            sync
                                        @elseif($step2Active)
                                            check_circle
                                        @else
                                            radio_button_unchecked
                                        @endif
                                    </span>
                                    <span>2. Verifikasi</span>
                                </span>

                                <span class="material-symbols-outlined text-[14px] text-slate-400" aria-hidden="true">arrow_forward</span>

                                <span class="inline-flex items-center gap-1.5 {{ $step3Done ? 'font-semibold text-emerald-700' : ($step3Rejected ? 'font-semibold text-rose-700' : 'font-medium text-slate-500') }}">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">
                                        @if($step3Done)
                                            task_alt
                                        @elseif($step3Rejected)
                                            cancel
                                        @else
                                            radio_button_unchecked
                                        @endif
                                    </span>
                                    <span>3. Selesai</span>
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 shrink-0 pt-2 lg:pt-0">
                            <a href="{{ route('reports.show', $report->id) }}"
                               class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#131b2e] border border-[#131b2e] hover:bg-[#bb0112] hover:border-[#99010f] text-white text-xs sm:text-sm font-semibold shadow-sm hover:shadow-md active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                                Detail Tiket
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="bg-white rounded-2xl border border-[#e2e8f0] p-12 text-center flex flex-col items-center gap-4 shadow-sm">
                        <div class="w-16 h-16 rounded-2xl bg-red-50 border border-red-200 text-[#bb0112] flex items-center justify-center">
                            <span class="material-symbols-outlined text-[34px]" aria-hidden="true">policy</span>
                        </div>
                        <div class="max-w-md">
                            <h2 class="font-display font-bold text-lg text-[#131b2e]">Belum Ada Pengaduan</h2>
                            <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                                Anda belum mengirimkan laporan pelanggaran HAM atau aspirasi demokrasi. Mulai laporkan sekarang melalui saluran resmi yang aman dan terlindungi.
                            </p>
                        </div>
                        <a href="{{ route('reports.create') }}"
                           class="min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#bb0112] border border-[#99010f] hover:bg-[#99000e] text-white text-sm font-semibold tracking-tight shadow-sm shadow-[#bb0112]/25 hover:shadow-md hover:shadow-[#bb0112]/30 active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                            Buat Pengaduan Pertama
                        </a>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection