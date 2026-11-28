@extends('layouts.app')

@section('title', 'Laporan Saya — LaporHAM')

@section('content')
    @php
        $miniStats = [
            'total' => $reports->count(),
            'pending' => $reports->where('status', 'pending')->count(),
            'diproses' => $reports->where('status', 'diproses')->count(),
            'selesai' => $reports->where('status', 'selesai')->count(),
        ];
    @endphp

    <!-- Dashboard Sub-Header -->
    <section class="w-full bg-white border-b border-border-subtle">
        <div class="max-w-7xl mx-auto px-6 py-7 flex flex-col md:flex-row md:items-center justify-between gap-4" data-reveal>
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-crimson mb-1">
                    <span class="material-symbols-outlined text-[16px]">folder_shared</span>
                    <span>Portal Warga Pelapor</span>
                </div>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-navy tracking-tight">Laporan Pengaduan Saya</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Pantau status verifikasi, catatan tim pemeriksa, dan riwayat penanganan laporan yang Anda ajukan.
                </p>
            </div>
            <a href="{{ route('reports.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-sm hover:shadow active:scale-[0.98] transition-all duration-200 shrink-0">
                <span class="material-symbols-outlined text-[20px]">add_circle</span>
                <span>Buat Pengaduan Baru</span>
            </a>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col gap-6">
        <!-- Mini Stats Row -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div data-reveal data-delay="100" class="bg-white rounded-xl border border-border-subtle p-5 flex items-center justify-between transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Laporan</span>
                    <div class="font-display font-bold text-2xl text-navy mt-1 tabular-nums">{{ $miniStats['total'] }}</div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-slate-100 text-navy flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">folder_open</span>
                </div>
            </div>

            <div data-reveal data-delay="200" class="bg-white rounded-xl border border-border-subtle p-5 flex items-center justify-between transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Menunggu</span>
                    <div class="font-display font-bold text-2xl text-amber-700 mt-1 tabular-nums">{{ $miniStats['pending'] }}</div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">schedule</span>
                </div>
            </div>

            <div data-reveal data-delay="300" class="bg-white rounded-xl border border-border-subtle p-5 flex items-center justify-between transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Diproses</span>
                    <div class="font-display font-bold text-2xl text-blue-700 mt-1 tabular-nums">{{ $miniStats['diproses'] }}</div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">sync</span>
                </div>
            </div>

            <div data-reveal data-delay="300" class="bg-white rounded-xl border border-border-subtle p-5 flex items-center justify-between transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Selesai</span>
                    <div class="font-display font-bold text-2xl text-emerald-700 mt-1 tabular-nums">{{ $miniStats['selesai'] }}</div>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">verified</span>
                </div>
            </div>
        </section>

        <!-- Reports List / Empty State -->
        @if($reports->isEmpty())
            <div data-reveal class="bg-white rounded-2xl border border-border-subtle p-12 text-center flex flex-col items-center gap-4 shadow-sm">
                <div class="w-16 h-16 rounded-full bg-red-50 border border-red-200 text-crimson flex items-center justify-center">
                    <span class="material-symbols-outlined text-[32px]">inbox</span>
                </div>
                <div class="max-w-md">
                    <h2 class="font-display font-bold text-lg text-navy">Belum Ada Pengaduan</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Anda belum mengirimkan laporan pelanggaran HAM atau aspirasi demokrasi. Mulai laporkan sekarang dengan saluran resmi yang aman.
                    </p>
                </div>
                <a href="{{ route('reports.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-crimson hover:bg-crimson-dark text-white text-sm font-semibold shadow-sm hover:shadow active:scale-[0.98] transition-all">
                    <span class="material-symbols-outlined text-[18px]">campaign</span>
                    <span>Buat Pengaduan Pertama</span>
                </a>
            </div>
        @else
            <div data-reveal class="grid grid-cols-1 gap-4">
                @foreach($reports as $report)
                    @php
                        $badgeMap = [
                            'pending' => ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500 animate-pulse'],
                            'diproses' => ['label' => 'Diproses', 'class' => 'bg-blue-50 text-blue-700 border-blue-200', 'dot' => 'bg-blue-600 animate-pulse'],
                            'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-600'],
                            'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-700 border-rose-200', 'dot' => 'bg-rose-600'],
                        ];
                        $badge = $badgeMap[$report->status] ?? ['label' => ucfirst($report->status), 'class' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'];
                    @endphp
                    <div class="bg-white rounded-xl border border-border-subtle p-5 sm:p-6 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex flex-col gap-2 min-w-0">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="font-mono font-bold text-xs text-navy bg-surface border border-border-subtle px-2.5 py-0.5 rounded">
                                    #{{ $report->ticket_code }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                    <span>{{ $badge['label'] }}</span>
                                </span>
                                <span class="text-xs text-slate-500">
                                    {{ $report->incident_date?->translatedFormat('d M Y') ?? $report->created_at?->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            <h2 class="font-display font-bold text-base sm:text-lg text-navy leading-snug">
                                {{ $report->title }}
                            </h2>

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[15px] text-crimson">category</span>
                                    {{ $report->category }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[15px]">location_on</span>
                                    {{ $report->incident_location }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <a href="{{ route('reports.show', $report->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-navy hover:bg-navy-light text-white text-xs font-semibold shadow-sm transition-all duration-200">
                                <span>Detail Tiket</span>
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection