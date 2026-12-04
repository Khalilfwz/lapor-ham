@extends('layouts.admin')

@section('title', 'Log Aktivitas Keamanan — LaporHAM Admin')
@section('page-title', 'Log Aktivitas & Audit Keamanan')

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
        $logItems = method_exists($logs, 'getCollection') ? $logs->getCollection() : $logs;
        $totalEvents = method_exists($logs, 'total') ? $logs->total() : $logs->count();
        $failedOrLockedCount = $logItems->whereIn('event_type', ['LOGIN_FAILED', 'LOGIN_LOCKOUT', 'ADMIN_MFA_FAILED'])->count();
        $blockedThreatCount = $logItems->whereIn('event_type', ['UNAUTHORIZED_ACCESS_403', 'MALICIOUS_UPLOAD_BLOCKED', 'RATE_LIMIT_EXCEEDED'])->count();
        $verifiedAuthCount = $logItems->whereIn('event_type', ['ADMIN_MFA_VERIFIED', 'LOGIN_SUCCESS'])->count();
        $hasActiveFilter = filled(request('q')) || (filled(request('event_type')) && request('event_type') !== 'all');
    @endphp

    <div class="flex flex-col gap-6">
        <!-- SIEM Header & Search/Filter Gateway -->
        <section aria-labelledby="siem-audit-heading" data-reveal
                 class="bg-white rounded-2xl border border-[#e2e8f0] p-5 sm:p-6 shadow-sm flex flex-col xl:flex-row xl:items-center justify-between gap-5">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-[#131b2e] text-white flex items-center justify-center shrink-0 shadow-sm">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">monitoring</span>
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-red-50 border border-red-200 text-[11px] font-semibold uppercase tracking-wider text-[#bb0112]">
                            OWASP A09:2025
                        </span>
                        <span class="text-xs font-medium text-slate-600">SIEM &amp; Security Monitoring</span>
                    </div>
                    <h2 id="siem-audit-heading" class="font-display font-bold text-lg text-[#131b2e] mt-1">
                        Audit Trail Keamanan Sistem
                    </h2>
                    <p class="text-sm text-slate-600 mt-0.5 leading-relaxed">
                        Rekaman terpusat pada tabel
                        <code class="font-mono text-xs bg-[#f8fafc] text-[#131b2e] px-1.5 py-0.5 rounded border border-[#e2e8f0]">security_logs</code>
                        dan berkas
                        <code class="font-mono text-xs bg-[#f8fafc] text-[#131b2e] px-1.5 py-0.5 rounded border border-[#e2e8f0]">storage/logs/security.log</code>.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.security-logs') }}" method="GET"
                  class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 shrink-0">
                <div class="relative flex-1 sm:flex-initial">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                    </span>
                    <input
                        name="q"
                        value="{{ request('q') }}"
                        type="text"
                        aria-label="Cari IP Address atau deskripsi log"
                        placeholder="Cari IP / deskripsi..."
                        class="w-full sm:w-56 min-h-[44px] h-11 pl-10 pr-3.5 bg-[#f8fafc] border border-slate-300 rounded-xl text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#131b2e]/15 focus:border-[#131b2e] transition-all duration-200"
                    />
                </div>

                <select name="event_type"
                        aria-label="Filter berdasarkan tipe event keamanan"
                        class="min-h-[44px] h-11 px-3.5 bg-[#f8fafc] border border-slate-300 rounded-xl text-sm font-medium text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#131b2e]/15 focus:border-[#131b2e] transition-all duration-200 cursor-pointer">
                    <option value="all">Semua Event</option>
                    @foreach($eventTypes as $type)
                        <option value="{{ $type }}" @selected(request('event_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>

                <button type="submit"
                        class="min-h-[44px] px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#131b2e] border border-[#131b2e] hover:bg-[#1e293b] shadow-sm hover:shadow active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    Filter
                </button>

                @if($hasActiveFilter)
                    <a href="{{ route('admin.security-logs') }}"
                       class="min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-[#131b2e] bg-white border border-slate-300 hover:border-[#131b2e] hover:bg-slate-50 shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        Reset
                    </a>
                @endif
            </form>
        </section>

        <!-- 4 Kartu Ringkasan Audit SIEM -->
        <section aria-label="Ringkasan Metrik Audit Keamanan" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
            <div data-reveal data-delay="100"
                 class="bg-white rounded-xl border border-[#e2e8f0] p-5 flex items-center justify-between gap-3 hover:border-slate-300 hover:shadow-sm transition-all duration-200">
                <div>
                    <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider">Total Kejadian Tercatat</span>
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-[#131b2e] mt-1.5 tabular-nums">{{ $totalEvents }}</div>
                    <p class="text-[11px] text-slate-600 mt-1">Seluruh entri audit sesuai filter</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-slate-100 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shield</span>
                </div>
            </div>

            <div data-reveal data-delay="200"
                 class="bg-white rounded-xl border border-[#e2e8f0] p-5 flex items-center justify-between gap-3 hover:border-slate-300 hover:shadow-sm transition-all duration-200">
                <div>
                    <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider">Login Gagal / Lockout</span>
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-amber-700 mt-1.5 tabular-nums">{{ $failedOrLockedCount }}</div>
                    <p class="text-[11px] text-slate-600 mt-1">Pada tampilan log aktif</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">gpp_maybe</span>
                </div>
            </div>

            <div data-reveal data-delay="300"
                 class="bg-white rounded-xl border border-[#e2e8f0] p-5 flex items-center justify-between gap-3 hover:border-slate-300 hover:shadow-sm transition-all duration-200">
                <div>
                    <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider">Akses &amp; Unggahan Diblokir</span>
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-[#bb0112] mt-1.5 tabular-nums">{{ $blockedThreatCount }}</div>
                    <p class="text-[11px] text-slate-600 mt-1">Pada tampilan log aktif</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-red-50 border border-red-200 text-[#bb0112] flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">block</span>
                </div>
            </div>

            <div data-reveal data-delay="300"
                 class="bg-white rounded-xl border border-[#e2e8f0] p-5 flex items-center justify-between gap-3 hover:border-slate-300 hover:shadow-sm transition-all duration-200">
                <div>
                    <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider">Verifikasi MFA &amp; Sesi</span>
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-emerald-700 mt-1.5 tabular-nums">{{ $verifiedAuthCount }}</div>
                    <p class="text-[11px] text-slate-600 mt-1">Pada tampilan log aktif</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">verified_user</span>
                </div>
            </div>
        </section>

        <!-- Audit Log Table -->
        <section aria-label="Tabel Audit Log Keamanan" data-reveal data-delay="100"
                 class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-[#e2e8f0] bg-[#f8fafc] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h3 class="font-display font-bold text-sm text-[#131b2e]">
                    Daftar Kejadian Keamanan
                </h3>
                <span class="text-xs font-medium text-slate-600 tabular-nums">
                    Menampilkan {{ $logs->count() }} dari {{ $totalEvents }} entri
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#f8fafc] border-b border-[#e2e8f0] text-slate-600">
                            <th scope="col" class="py-3.5 px-6 text-xs font-semibold uppercase tracking-wider whitespace-nowrap">Waktu</th>
                            <th scope="col" class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wider whitespace-nowrap">Tipe Event</th>
                            <th scope="col" class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wider whitespace-nowrap">User</th>
                            <th scope="col" class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wider whitespace-nowrap">IP Address</th>
                            <th scope="col" class="py-3.5 px-6 text-xs font-semibold uppercase tracking-wider">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e2e8f0]">
                        @forelse($logs as $log)
                            @php
                                $severityBadge = match (true) {
                                    in_array($log->event_type, ['LOGIN_LOCKOUT', 'UNAUTHORIZED_ACCESS_403', 'MALICIOUS_UPLOAD_BLOCKED', 'RATE_LIMIT_EXCEEDED', 'ADMIN_MFA_FAILED'], true) => [
                                        'class' => 'bg-rose-50 text-rose-800 border-rose-200',
                                        'dot' => 'bg-[#bb0112]',
                                    ],
                                    in_array($log->event_type, ['LOGIN_FAILED', 'PASSWORD_RESET_REQUESTED', 'ACCOUNT_DELETED'], true) => [
                                        'class' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'dot' => 'bg-amber-600',
                                    ],
                                    in_array($log->event_type, ['ADMIN_MFA_VERIFIED', 'LOGIN_SUCCESS', 'REPORT_STATUS_UPDATED'], true) => [
                                        'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'dot' => 'bg-emerald-600',
                                    ],
                                    default => [
                                        'class' => 'bg-blue-50 text-blue-800 border-blue-200',
                                        'dot' => 'bg-blue-600',
                                    ],
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/90 transition-colors duration-150">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#f8fafc] border border-[#e2e8f0] font-mono tabular-nums text-xs font-medium text-slate-700">
                                        {{ $log->created_at?->translatedFormat('d M Y H:i:s') }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $severityBadge['class'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $severityBadge['dot'] }}" aria-hidden="true"></span>
                                        <span>{{ $log->event_type }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-sm font-medium text-[#131b2e] whitespace-nowrap">
                                    @if($log->user)
                                        {{ $log->user->name }} ({{ $log->user->email }})
                                    @elseif($log->user_email ?? $log->email)
                                        {{ $log->user_email ?? $log->email }} <span class="text-xs font-normal text-slate-500">(Akun Terhapus)</span>
                                    @else
                                        Guest / Sistem
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 border border-[#e2e8f0] font-mono tabular-nums text-xs font-semibold text-[#131b2e]">
                                        {{ $log->ip_address }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-sm text-slate-700 leading-relaxed min-w-[260px]">
                                    {{ $log->description }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-12 text-center">
                                    <div class="flex flex-col items-center gap-3.5 max-w-md mx-auto">
                                        <div class="w-14 h-14 rounded-2xl bg-[#f8fafc] border border-[#e2e8f0] text-slate-500 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">history_toggle_off</span>
                                        </div>
                                        <div>
                                            <h3 class="font-display font-bold text-base text-[#131b2e]">Tidak Ada Log Keamanan</h3>
                                            <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                                                Belum ada aktivitas keamanan yang sesuai dengan kriteria pencarian atau filter event yang dipilih.
                                            </p>
                                        </div>
                                        @if($hasActiveFilter)
                                            <a href="{{ route('admin.security-logs') }}"
                                               class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-[#131b2e] bg-white border border-slate-300 hover:border-[#131b2e] hover:bg-slate-50 shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                                                Tampilkan Semua Log
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($logs->hasPages())
                <div class="px-6 py-4 border-t border-[#e2e8f0] bg-[#f8fafc]">
                    {{ $logs->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection