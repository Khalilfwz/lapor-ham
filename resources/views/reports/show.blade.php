@extends('layouts.app')

@section('title', 'Detail Tiket #' . $report->ticket_code . ' — LaporHAM')

@section('content')
    @php
        $statusBadges = [
            'pending' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500 animate-pulse'],
            'diproses' => ['label' => 'Sedang Diproses', 'class' => 'bg-blue-50 text-blue-700 border-blue-200', 'dot' => 'bg-blue-600 animate-pulse'],
            'selesai' => ['label' => 'Selesai Ditangani', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-600'],
            'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-700 border-rose-200', 'dot' => 'bg-rose-600'],
        ];
        $currentBadge = $statusBadges[$report->status] ?? ['label' => ucfirst($report->status), 'class' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'];
    @endphp

    <!-- Top Dossier Action Bar -->
    <section class="w-full bg-white border-b border-border-subtle">
        <div class="max-w-7xl mx-auto px-6 py-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4" data-reveal>
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-1.5 text-xs text-slate-500 flex-wrap">
                    <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1 font-semibold text-navy hover:text-crimson transition-colors">
                        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                        <span>Kembali ke Laporan Saya</span>
                    </a>
                    <span>/</span>
                    <span class="font-medium text-slate-700">Detail Tiket #{{ $report->ticket_code }}</span>
                </div>

                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="font-display font-bold text-xl sm:text-2xl text-navy">Tiket Pengaduan Warga</h1>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-surface border border-border-subtle font-mono text-sm font-bold text-navy">
                        <span class="text-crimson">#</span>
                        <span>{{ $report->ticket_code }}</span>
                        <button type="button" onclick="navigator.clipboard.writeText('{{ $report->ticket_code }}')" title="Salin Nomor Tiket" class="ml-1 text-slate-400 hover:text-navy transition-colors">
                            <span class="material-symbols-outlined text-[16px]">content_copy</span>
                        </button>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-semibold {{ $currentBadge['class'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $currentBadge['dot'] }}"></span>
                        <span>{{ $currentBadge['label'] }}</span>
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white border border-border-subtle hover:bg-slate-50 text-sm font-semibold text-navy transition-colors">
                    <span class="material-symbols-outlined text-[18px]">print</span>
                    <span>Cetak Salinan</span>
                </button>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-navy hover:bg-navy-light text-white text-sm font-semibold transition-colors">
                        <span class="material-symbols-outlined text-[18px]">fact_check</span>
                        <span>Panel Verifikator</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- Balanced 12-Column Dossier Grid -->
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left 8 Columns: Dossier, Chronology & Evidence -->
            <div class="lg:col-span-8 flex flex-col gap-6" data-reveal data-delay="100">
                <div class="bg-white rounded-2xl border border-border-subtle p-6 sm:p-8 shadow-sm flex flex-col gap-6">
                    <!-- Category & Title -->
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-slate-100 border border-border-subtle text-navy text-xs font-semibold uppercase tracking-wider">
                                <span class="material-symbols-outlined text-[15px] text-crimson">gavel</span>
                                {{ $report->category }}
                            </span>
                            <span class="text-xs text-slate-500 font-mono">ID #{{ $report->id }}</span>
                        </div>
                        <h2 class="font-display font-bold text-xl sm:text-2xl text-navy leading-snug">
                            {{ $report->title }}
                        </h2>
                    </div>

                    <!-- Incident Metadata Strip -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="p-3.5 rounded-xl bg-surface border border-border-subtle">
                            <span class="flex items-center gap-1 text-xs text-slate-500">
                                <span class="material-symbols-outlined text-[15px]">calendar_today</span>
                                Tanggal Peristiwa
                            </span>
                            <p class="text-sm font-semibold text-navy mt-1">
                                {{ $report->incident_date?->translatedFormat('d M Y') ?? $report->incident_date }}
                            </p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-surface border border-border-subtle">
                            <span class="flex items-center gap-1 text-xs text-slate-500">
                                <span class="material-symbols-outlined text-[15px]">pin_drop</span>
                                Lokasi Insiden
                            </span>
                            <p class="text-sm font-semibold text-navy mt-1">
                                {{ $report->incident_location }}
                            </p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-surface border border-border-subtle">
                            <span class="flex items-center gap-1 text-xs text-slate-500">
                                <span class="material-symbols-outlined text-[15px]">schedule</span>
                                Waktu Pelaporan
                            </span>
                            <p class="text-sm font-semibold text-navy mt-1">
                                {{ $report->created_at?->translatedFormat('d M Y, H:i') }} WIB
                            </p>
                        </div>
                    </div>

                    <!-- Chronology (Intentionally unescaped in v1 for Stored XSS testing) -->
                    <div class="pt-4 border-t border-border-subtle flex flex-col gap-3">
                        <h3 class="font-display font-bold text-base text-navy flex items-center gap-2">
                            <span class="material-symbols-outlined text-crimson text-[20px]">description</span>
                            <span>Kronologi Lengkap Kejadian</span>
                        </h3>
                        <div class="p-5 rounded-xl bg-surface border border-border-subtle text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                            {!! $report->description !!}
                        </div>
                    </div>

                    <!-- Evidence Preview / Download Card -->
                    <div class="pt-4 border-t border-border-subtle flex flex-col gap-3">
                        <h3 class="font-display font-bold text-base text-navy flex items-center gap-2">
                            <span class="material-symbols-outlined text-crimson text-[20px]">folder_special</span>
                            <span>Lampiran Bukti Pendukung</span>
                        </h3>

                        @if($report->evidence_path)
                            <div class="p-4 rounded-xl bg-surface border border-border-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all duration-300 ease-out hover:-translate-y-0.5 hover:shadow-md">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-11 h-11 rounded-lg bg-crimson text-white flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[22px]">attach_file</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-navy truncate">{{ basename($report->evidence_path) }}</p>
                                        <p class="text-xs text-slate-500 font-mono truncate">{{ $report->evidence_path }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <a href="{{ route('reports.evidence', $report->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-navy hover:bg-navy-light text-white text-xs font-semibold transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">download</span>
                                        <span>Unduh Bukti</span>
                                    </a>
                                    <a href="{{ asset($report->evidence_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-border-subtle hover:bg-slate-50 text-navy text-xs font-semibold transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                        <span>Buka</span>
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="p-4 rounded-xl bg-surface border border-border-subtle flex items-center gap-2.5 text-sm text-slate-500">
                                <span class="material-symbols-outlined text-[20px]">folder_off</span>
                                <span>Tidak ada berkas bukti yang dilampirkan pada pengaduan ini.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right 4 Columns: Reporter Metadata & Vertical Status Timeline -->
            <div class="lg:col-span-4 flex flex-col gap-6" data-reveal data-delay="200">
                <!-- Reporter Metadata Card -->
                <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between pb-3 border-b border-border-subtle">
                        <h3 class="font-display font-bold text-base text-navy flex items-center gap-2">
                            <span class="material-symbols-outlined text-crimson text-[20px]">verified_user</span>
                            <span>Identitas Pelapor</span>
                        </h3>
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-xs font-semibold text-slate-600">Tercatat</span>
                    </div>

                    <div class="flex flex-col gap-3 text-sm divide-y divide-border-subtle">
                        <div class="pt-1 first:pt-0">
                            <span class="text-xs text-slate-500 block">Nama Pelapor</span>
                            <span class="font-semibold text-navy">{{ $report->user->name ?? 'Warga Pelapor' }}</span>
                        </div>
                        <div class="pt-3">
                            <span class="text-xs text-slate-500 block">Nomor Induk Kependudukan (NIK)</span>
                            <span class="font-mono font-semibold text-navy">{{ $report->reporter_nik }}</span>
                        </div>
                        <div class="pt-3">
                            <span class="text-xs text-slate-500 block">Nomor Telepon / WhatsApp</span>
                            <span class="font-mono font-semibold text-navy">{{ $report->reporter_phone }}</span>
                        </div>
                    </div>
                </div>

                <!-- Vertical Status Timeline -->
                <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between pb-3 border-b border-border-subtle">
                        <h3 class="font-display font-bold text-base text-navy flex items-center gap-2">
                            <span class="material-symbols-outlined text-crimson text-[20px]">timeline</span>
                            <span>Riwayat Penanganan</span>
                        </h3>
                        <span class="text-xs text-slate-500 font-medium">{{ $report->histories->count() }} Entri</span>
                    </div>

                    <div class="relative pl-6 space-y-5 before:absolute before:left-[9px] before:top-2 before:bottom-2 before:w-0.5 before:bg-border-subtle">
                        @forelse($report->histories->sortByDesc('created_at') as $history)
                            <div class="relative flex flex-col gap-1">
                                <div class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-white border-2 {{ $loop->first ? 'border-crimson' : 'border-navy' }} flex items-center justify-center">
                                    <span class="w-2 h-2 rounded-full {{ $loop->first ? 'bg-crimson animate-pulse' : 'bg-navy' }}"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-bold {{ $loop->first ? 'text-crimson' : 'text-navy' }}">
                                        {{ ucfirst($history->status) }}
                                    </span>
                                    <span class="font-mono text-[11px] text-slate-500">
                                        {{ $history->created_at?->translatedFormat('d M Y, H:i') }}
                                    </span>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $history->admin_note }}</p>
                                @if($history->admin)
                                    <span class="text-[11px] text-slate-500 flex items-center gap-1 mt-0.5">
                                        <span class="material-symbols-outlined text-[13px]">account_circle</span>
                                        <span>Verifikator: {{ $history->admin->name }}</span>
                                    </span>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada riwayat pembaruan status.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection