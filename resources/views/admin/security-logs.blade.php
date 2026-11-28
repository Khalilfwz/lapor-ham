@extends('layouts.admin')

@section('title', 'Log Aktivitas Keamanan — LaporHAM Admin')
@section('page-title', 'Log Aktivitas & Audit Keamanan')

@section('content')
    <div class="flex flex-col gap-6">
        <!-- Info Banner -->
        <div data-reveal class="bg-white rounded-xl border border-border-subtle p-5 shadow-sm flex items-start gap-4">
            <div class="w-10 h-10 rounded-lg bg-navy text-white flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">monitoring</span>
            </div>
            <div>
                <h2 class="font-display font-bold text-base text-navy">Audit Trail Keamanan Sistem (OWASP A09)</h2>
                <p class="text-sm text-slate-600 mt-0.5">
                    Menampilkan rekaman peristiwa autentikasi, otorisasi, dan aktivitas administratif dari tabel <code class="font-mono text-xs bg-surface px-1.5 py-0.5 rounded border border-border-subtle">security_logs</code>.
                </p>
            </div>
        </div>

        <!-- Security Logs Table -->
        <section data-reveal data-delay="100" class="bg-white rounded-xl border border-border-subtle shadow-sm overflow-hidden">
            @if($logs->isEmpty())
                <div class="p-12 text-center flex flex-col items-center gap-3">
                    <div class="w-14 h-14 rounded-full bg-surface border border-border-subtle text-slate-400 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]">history_toggle_off</span>
                    </div>
                    <div class="max-w-md">
                        <h3 class="font-display font-bold text-base text-navy">Belum Ada Log Aktivitas Keamanan</h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Belum ada peristiwa keamanan (seperti percobaan login gagal atau penolakan akses) yang terekam saat ini.
                        </p>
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
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-surface border border-border-subtle font-mono text-xs text-slate-600">
                                            {{ $log->created_at?->translatedFormat('d M Y H:i:s') }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold">
                                            {{ $log->event_type }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-sm text-navy whitespace-nowrap">
                                        {{ $log->user ? $log->user->name . ' (' . $log->user->email . ')' : 'Guest / Tidak Terautentikasi' }}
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
            @endif
        </section>
    </div>
@endsection