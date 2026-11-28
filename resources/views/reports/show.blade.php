@extends('layouts.app')

@section('title', 'Detail Tiket #' . $report->ticket_code . ' — LaporHAM')

@push('styles')
<style>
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
        $statusBadges = [
            'pending' => [
                'label' => 'Menunggu Verifikasi',
                'class' => 'bg-amber-50 text-amber-800 border-amber-200',
                'dot' => 'bg-amber-500 animate-pulse',
            ],
            'diproses' => [
                'label' => 'Sedang Diproses',
                'class' => 'bg-blue-50 text-blue-800 border-blue-200',
                'dot' => 'bg-blue-600 animate-pulse',
            ],
            'selesai' => [
                'label' => 'Selesai Ditangani',
                'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'dot' => 'bg-emerald-600',
            ],
            'ditolak' => [
                'label' => 'Ditolak',
                'class' => 'bg-rose-50 text-rose-800 border-rose-200',
                'dot' => 'bg-rose-600',
            ],
        ];
        $currentBadge = $statusBadges[$report->status] ?? [
            'label' => ucfirst($report->status),
            'class' => 'bg-slate-100 text-slate-700 border-slate-200',
            'dot' => 'bg-slate-500',
        ];
    @endphp

    <!-- Enterprise Ticket Header -->
    <section aria-labelledby="ticket-detail-title" class="w-full bg-white border-b border-[#e2e8f0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-7 flex flex-col gap-4" data-reveal>
            <!-- Top Action Bar -->
            <div class="flex items-center gap-3">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                    class="min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#131b2e] bg-white border border-slate-300 hover:border-[#131b2e] hover:bg-slate-50 shadow-2xs active:scale-[0.98] transition-all duration-200">
                        Kembali ke Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('reports.index') }}"
                    class="min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-[#131b2e] bg-white border border-slate-300 hover:border-[#131b2e] hover:bg-slate-50 shadow-2xs active:scale-[0.98] transition-all duration-200">
                        Kembali ke Laporan Saya
                    </a>
                @endif
                <span class="text-slate-300">/</span>
                <span class="font-mono text-xs sm:text-sm font-semibold text-slate-600">Tiket #{{ $report->ticket_code }}</span>
            </div>

            <!-- Ticket Code, Large Status Badge, Date & Report Title -->
            <div class="flex flex-col gap-3 pt-1">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] font-mono text-sm font-bold text-[#131b2e]">
                        <span class="text-[#bb0112]" aria-hidden="true">#</span>
                        <span>{{ $report->ticket_code }}</span>
                    </span>

                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border text-xs sm:text-sm font-semibold {{ $currentBadge['class'] }}">
                        <span class="w-2 h-2 rounded-full {{ $currentBadge['dot'] }}" aria-hidden="true"></span>
                        <span>{{ $currentBadge['label'] }}</span>
                    </span>

                    <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-slate-600">
                        <span class="material-symbols-outlined text-[16px] text-slate-500" aria-hidden="true">calendar_clock</span>
                        <span>Diajukan {{ $report->created_at?->translatedFormat('d M Y, H:i') }} WIB</span>
                    </span>
                </div>

                <h1 id="ticket-detail-title" class="font-display font-extrabold text-2xl sm:text-3xl text-[#131b2e] leading-snug tracking-tight">
                    {{ $report->title }}
                </h1>
            </div>
        </div>
    </section>

    <!-- 2-Column Content Layout -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-start">

            <!-- Main Column (8 cols): Event Detail + Chronology + Evidence -->
            <div class="lg:col-span-8 flex flex-col gap-6" data-reveal data-delay="100">

                <!-- Card 1: Detail & Kronologi Peristiwa -->
                <section aria-labelledby="detail-chronology-heading" class="bg-white rounded-2xl border border-[#e2e8f0] p-6 sm:p-8 shadow-sm flex flex-col gap-6">
                    <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-100 flex-wrap">
                        <div class="flex items-center gap-2.5">
                            <span class="w-10 h-10 rounded-xl bg-[#131b2e]/5 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">description</span>
                            </span>
                            <div>
                                <h2 id="detail-chronology-heading" class="font-display font-bold text-lg text-[#131b2e]">
                                    Detail &amp; Kronologi Peristiwa
                                </h2>
                                <p class="text-xs text-slate-600">Ringkasan klasifikasi kasus dan uraian peristiwa yang dilaporkan.</p>
                            </div>
                        </div>

                        <span class="font-mono text-xs font-semibold text-slate-600 bg-[#f8fafc] border border-[#e2e8f0] px-2.5 py-1 rounded-md">
                            ID #{{ $report->id }}
                        </span>
                    </div>

                    <!-- Event Metadata Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0]">
                            <span class="flex items-center gap-1.5 text-xs font-medium text-slate-600">
                                <span class="material-symbols-outlined text-[16px] text-[#bb0112]" aria-hidden="true">gavel</span>
                                <span>Kategori Kasus</span>
                            </span>
                            <p class="text-sm font-semibold text-[#131b2e] mt-1.5 leading-snug">
                                {{ $report->category }}
                            </p>
                        </div>

                        <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0]">
                            <span class="flex items-center gap-1.5 text-xs font-medium text-slate-600">
                                <span class="material-symbols-outlined text-[16px] text-slate-500" aria-hidden="true">calendar_today</span>
                                <span>Tanggal Kejadian</span>
                            </span>
                            <p class="text-sm font-semibold text-[#131b2e] mt-1.5">
                                {{ $report->incident_date?->translatedFormat('d M Y') ?? $report->incident_date }}
                            </p>
                        </div>

                        <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0]">
                            <span class="flex items-center gap-1.5 text-xs font-medium text-slate-600">
                                <span class="material-symbols-outlined text-[16px] text-slate-500" aria-hidden="true">location_on</span>
                                <span>Lokasi Kejadian</span>
                            </span>
                            <p class="text-sm font-semibold text-[#131b2e] mt-1.5 leading-snug">
                                {{ $report->incident_location }}
                            </p>
                        </div>
                    </div>

                    <!-- Auto-escaped Chronology Narrative (Patched A05:2025 Stored XSS) -->
                    <div class="flex flex-col gap-3">
                        <h3 class="font-display font-bold text-sm uppercase tracking-wider text-slate-600">
                            Narasi Kronologi Kejadian
                        </h3>
                        <div class="p-5 sm:p-6 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-sm sm:text-[15px] text-slate-700 leading-relaxed whitespace-pre-line">{{ $report->description }}</div>
                    </div>
                </section>

                <!-- Card 2: Lampiran Bukti Pendukung -->
                @if($report->evidence_path)
                    <section aria-labelledby="evidence-heading" class="bg-white rounded-2xl border border-[#e2e8f0] p-6 sm:p-8 shadow-sm flex flex-col gap-4">
                        <div class="flex items-center justify-between gap-3 flex-wrap">
                            <div class="flex items-center gap-2.5">
                                <span class="w-10 h-10 rounded-xl bg-red-50 border border-red-200 text-[#bb0112] flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">folder_special</span>
                                </span>
                                <div>
                                    <h2 id="evidence-heading" class="font-display font-bold text-lg text-[#131b2e]">
                                        Lampiran Bukti Pendukung
                                    </h2>
                                    <p class="text-xs text-slate-600">Tersimpan pada disk privat terisolasi dengan kontrol otorisasi ketat.</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800">
                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">verified</span>
                                <span>Penyimpanan Privat</span>
                            </span>
                        </div>

                        <div class="p-4 sm:p-5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-slate-300 hover:shadow-sm transition-all duration-200">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-12 h-12 rounded-xl bg-[#131b2e] text-white flex items-center justify-center shrink-0 shadow-sm">
                                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">description</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-[#131b2e] truncate">{{ basename($report->evidence_path) }}</p>
                                    <p class="text-xs text-slate-600 mt-0.5 flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[14px] text-emerald-700" aria-hidden="true">lock</span>
                                        <span>Berkas terverifikasi pada penyimpanan privat (khusus pemilik &amp; verifikator)</span>
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('reports.evidence', $report->id) }}"
                               class="shrink-0 min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#bb0112] border border-[#99010f] hover:bg-[#99000e] text-white text-xs sm:text-sm font-semibold tracking-tight shadow-sm shadow-[#bb0112]/25 hover:shadow-md hover:shadow-[#bb0112]/30 active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                                Unduh Bukti Aman
                            </a>
                        </div>
                    </section>
                @else
                    <section aria-labelledby="evidence-empty-heading" class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm flex items-center gap-3.5">
                        <span class="w-10 h-10 rounded-xl bg-slate-100 border border-[#e2e8f0] text-slate-500 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">folder_off</span>
                        </span>
                        <div>
                            <h2 id="evidence-empty-heading" class="font-display font-bold text-sm text-[#131b2e]">Lampiran Bukti Pendukung</h2>
                            <p class="text-xs text-slate-600 mt-0.5">Tidak ada berkas bukti pendukung yang dilampirkan pada pengaduan ini.</p>
                        </div>
                    </section>
                @endif
            </div>

            <!-- Sidebar Column (4 cols): AES-256 Identity Protection + Vertical Stepper Timeline -->
            <aside class="lg:col-span-4 flex flex-col gap-6" data-reveal data-delay="200">

                <!-- Card 3: Perlindungan Identitas Pelapor (Enkripsi AES-256) -->
                <section aria-labelledby="identity-protection-heading" class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm flex flex-col gap-4">
                    <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified_user</span>
                            </span>
                            <div>
                                <h2 id="identity-protection-heading" class="font-display font-bold text-base text-[#131b2e] leading-tight">
                                    Perlindungan Identitas
                                </h2>
                                <p class="text-[11px] text-slate-600 mt-0.5">Data Pelapor Terlindungi</p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[11px] font-semibold text-emerald-800 shrink-0">
                            <span class="material-symbols-outlined text-[13px]" aria-hidden="true">enhanced_encryption</span>
                            <span>AES-256</span>
                        </span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-xs text-slate-600 leading-relaxed flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[17px] text-[#131b2e] shrink-0 mt-0.5" aria-hidden="true">shield_lock</span>
                        <span>NIK dan nomor telepon pelapor disimpan dalam kondisi terenkripsi AES-256 di database dan dibatasi oleh kebijakan otorisasi.</span>
                    </div>

                    <dl class="flex flex-col divide-y divide-slate-100 text-sm">
                        <div class="py-3 first:pt-0">
                            <dt class="text-xs font-medium text-slate-600">Nama Pelapor</dt>
                            <dd class="font-semibold text-[#131b2e] mt-0.5">{{ $report->user->name ?? 'Warga Pelapor' }}</dd>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs font-medium text-slate-600">Nomor Induk Kependudukan (NIK)</dt>
                            <dd class="font-mono font-semibold text-[#131b2e] mt-0.5 break-all">{{ $report->reporter_nik }}</dd>
                        </div>
                        <div class="py-3 last:pb-0">
                            <dt class="text-xs font-medium text-slate-600">Nomor Telepon / WhatsApp</dt>
                            <dd class="font-mono font-semibold text-[#131b2e] mt-0.5 break-all">{{ $report->reporter_phone }}</dd>
                        </div>
                    </dl>
                </section>

                <!-- Card 4: Linimasa Tindak Lanjut Verifikator (Vertical Stepper Timeline) -->
                <section aria-labelledby="history-timeline-heading" class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                        <h2 id="history-timeline-heading" class="font-display font-bold text-base text-[#131b2e] flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#bb0112] text-[20px]" aria-hidden="true">timeline</span>
                            <span>Linimasa Tindak Lanjut</span>
                        </h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#f8fafc] border border-[#e2e8f0] text-xs text-slate-600 font-semibold tabular-nums">
                            {{ $report->histories->count() }} Entri
                        </span>
                    </div>

                    <div class="relative pl-7 space-y-6 before:content-[''] before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-0.5 before:bg-[#e2e8f0]">
                        @forelse($report->histories->sortByDesc('created_at') as $history)
                            @php
                                $stepColors = [
                                    'pending' => ['ring' => 'border-amber-500', 'dot' => 'bg-amber-500', 'text' => 'text-amber-800', 'badge' => 'bg-amber-50 border-amber-200 text-amber-800'],
                                    'diproses' => ['ring' => 'border-blue-600', 'dot' => 'bg-blue-600', 'text' => 'text-blue-800', 'badge' => 'bg-blue-50 border-blue-200 text-blue-800'],
                                    'selesai' => ['ring' => 'border-emerald-600', 'dot' => 'bg-emerald-600', 'text' => 'text-emerald-800', 'badge' => 'bg-emerald-50 border-emerald-200 text-emerald-800'],
                                    'ditolak' => ['ring' => 'border-rose-600', 'dot' => 'bg-rose-600', 'text' => 'text-rose-800', 'badge' => 'bg-rose-50 border-rose-200 text-rose-800'],
                                ];
                                $sc = $stepColors[$history->status] ?? ['ring' => 'border-[#131b2e]', 'dot' => 'bg-[#131b2e]', 'text' => 'text-[#131b2e]', 'badge' => 'bg-slate-100 border-slate-200 text-slate-700'];
                            @endphp
                            <div class="relative flex flex-col gap-2">
                                <div class="absolute -left-7 top-0.5 w-6 h-6 rounded-full bg-white border-2 {{ $sc['ring'] }} flex items-center justify-center shadow-sm" aria-hidden="true">
                                    <span class="w-2.5 h-2.5 rounded-full {{ $sc['dot'] }} {{ $loop->first && in_array($history->status, ['pending', 'diproses'], true) ? 'animate-pulse' : '' }}"></span>
                                </div>

                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md border text-xs font-bold {{ $sc['badge'] }}">
                                        {{ ucfirst($history->status) }}
                                    </span>
                                    <time class="font-mono text-[11px] font-medium text-slate-600">
                                        {{ $history->created_at?->translatedFormat('d M Y, H:i') }} WIB
                                    </time>
                                </div>

                                <div class="p-3.5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-xs sm:text-sm text-slate-700 leading-relaxed">
                                    {{ $history->admin_note }}
                                </div>

                                @if($history->admin)
                                    <span class="text-[11px] font-medium text-slate-600 flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[14px] text-[#131b2e]" aria-hidden="true">account_circle</span>
                                        <span>Verifikator: {{ $history->admin->name }}</span>
                                    </span>
                                @endif
                            </div>
                        @empty
                            <div class="relative flex flex-col gap-1.5 py-1">
                                <div class="absolute -left-7 top-1 w-6 h-6 rounded-full bg-white border-2 border-amber-500 flex items-center justify-center" aria-hidden="true">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Menunggu Penelaahan Awal</span>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    Laporan Anda sudah masuk ke antrean sistem dan menunggu verifikasi awal oleh tim Verifikator HAM.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </aside>
        </div>
    </div>
@endsection