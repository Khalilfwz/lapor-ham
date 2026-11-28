@extends('layouts.admin')

@section('title', 'Log Aktivitas Keamanan — LaporHAM Admin')
@section('page-title', 'Log Aktivitas & Audit Keamanan')

@section('content')
    <div class="flex flex-col gap-6">
        <div data-reveal class="bg-white rounded-xl border border-border-subtle p-5 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-lg bg-navy text-white flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">monitoring</span>
                </div>
                <div>
                    <h2 class="font-display font-bold text-base text-navy">Audit Trail Keamanan Sistem (OWASP A09:2025)</h2>
                    <p class="text-sm text-slate-600 mt-0.5">
                        Rekaman terpusat di tabel <code class="font-mono text-xs bg-surface px-1.5 py-0.5 rounded border border-border-subtle">security_logs</code> dan <code class="font-mono text-xs bg-surface px-1.5 py-0.5 rounded border border-border-subtle">storage/logs/security.log</code>.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.security-logs') }}" method="GET" class="flex flex-wrap items-center gap-2 shrink-0">
                <input
                    name="q"
                    value="{{ request('q') }}"
                    type="text"
                    placeholder="Cari IP / deskripsi..."
                    class="px-3 py-2 bg-surface border border-border-subtle rounded-lg text-sm text-navy placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e]"
                />
                <select name="event_type" class="px-3 py-2 bg-surface border border-border-subtle rounded-lg text-sm text-navy focus:outline-none focus:ring-2 focus:ring-[#131b2e]/20 focus:border-[#131b2e]">
                    <option value="all">Semua Event</option>
                    @foreach($eventTypes as $type)
                        <option value="{{ $type }}" @selected(request('event_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-navy hover:bg-navy-light text-white text-xs font-semibold transition-colors">
                    Filter
                </button>
            </form>
        </div>

        <section data-reveal data-delay="100" class="bg-white rounded-xl border border-border-subtle shadow-sm overflow-hidden">
            @if($logs->isEmpty())
                <div class="p-12 text-center flex flex-col items-center gap-3">
                    <div class="w-14 h-14 rounded-full bg-surface border border-border-subtle text-slate-400 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]">history_toggle_off</span>
                    </div>
                    <div class="max-w-md">
                        <h3 class="font-display font-bold text-base text-navy">Tidak Ada Log Keamanan</h3>
                        <p class="text-sm text-slate-500 mt-1">Belum ada aktivitas keamanan yang sesuai dengan kriteria pencarian Anda.</p>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface border-b border-border-subtle text-slate-500">
                                <th class="py-3.5 px-6 text-xs font-semibold uppercase tracking-wider">Waktu</th>
                                <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wider">Tipe Event</th>
                                <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wider">User</th>
                                <th class="py-3.5 px-4 text-xs font-semibold uppercase tracking-wider">IP Address</th>
                                <th class="py-3.5 px-6 text-xs font-semibold uppercase tracking-wider">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle">
                            @foreach($logs as $log)
                                @php
                                    $severityClass = match (true) {
                                        in_array($log->event_type, ['LOGIN_LOCKOUT', 'UNAUTHORIZED_ACCESS_403', 'MALICIOUS_UPLOAD_BLOCKED', 'RATE_LIMIT_EXCEEDED', 'ADMIN_MFA_FAILED']) => 'bg-rose-50 text-rose-700 border-rose-200',
                                        in_array($log->event_type, ['LOGIN_FAILED', 'PASSWORD_RESET_REQUESTED', 'ACCOUNT_DELETED']) => 'bg-amber-50 text-amber-700 border-amber-200',
                                        in_array($log->event_type, ['LOGIN_SUCCESS', 'ADMIN_MFA_VERIFIED', 'REPORT_STATUS_UPDATED']) => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        default => 'bg-blue-50 text-blue-700 border-blue-200',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-surface border border-border-subtle font-mono text-xs text-slate-600">
                                            {{ $log->created_at?->translatedFormat('d M Y H:i:s') }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-full border text-xs font-semibold {{ $severityClass }}">
                                            {{ $log->event_type }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-sm text-navy whitespace-nowrap">
                                        {{ $log->user ? $log->user->name . ' (' . $log->user->email . ')' : 'Guest / Sistem' }}
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 border border-border-subtle font-mono text-xs font-semibold text-navy">
                                            {{ $log->ip_address }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-sm text-slate-700">
                                        {{ $log->description }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($logs->hasPages())
                    <div class="px-6 py-4 border-t border-border-subtle bg-surface">
                        {{ $logs->links() }}
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection