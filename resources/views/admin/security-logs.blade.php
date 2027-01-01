@extends('layouts.admin')

@section('title', __('admin.security_logs.title'))
@section('page-title', __('admin.security_logs.page_title'))
@section('breadcrumb', __('admin.layout.breadcrumb_security'))

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
    $langQuery = $isEn ? ['lang' => 'en'] : [];
    $hasActiveFilter = filled(request('q')) || (filled(request('event_type')) && request('event_type') !== 'all');
    $totalEvents = (int) ($logStats['total'] ?? $logs->total());
    $failedCount = (int) ($logStats['failed_or_locked'] ?? 0);
    $blockedCount = (int) ($logStats['blocked_threats'] ?? 0);
    $verifiedCount = (int) ($logStats['verified_auth'] ?? 0);
    $paginator = $logs->onEachSide(1);
@endphp

<!-- Editorial Navy Header Band with 4 DB-Level KPI Cards -->
<section aria-labelledby="security-audit-heading" class="w-full bg-[#0B1320] text-white border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold uppercase tracking-wider text-slate-200 mb-3.5">
                <span class="material-symbols-outlined text-[15px] text-[#F87171]" aria-hidden="true">monitoring</span>
                <span>{{ __('admin.security_logs.header_badge') }}</span>
            </div>
            <h1 id="security-audit-heading" class="font-display font-extrabold text-2xl sm:text-3xl tracking-tight text-white">
                {{ __('admin.security_logs.header_title') }}
            </h1>
            <p class="text-sm text-slate-300 mt-2 leading-relaxed">
                {{ __('admin.security_logs.header_subtitle') }}
            </p>
        </div>

        <div aria-label="{{ __('admin.security_logs.kpi_aria') }}" class="mt-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div data-log-kpi="total" class="rounded-xl bg-white/5 border border-white/10 px-4 py-3.5 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-200">{{ __('admin.security_logs.kpi_total') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-white mt-1 tabular-nums">{{ $totalEvents }}</p>
                    <p class="text-[11px] text-slate-300 mt-0.5">{{ __('admin.security_logs.kpi_total_sub') }}</p>
                </div>
                <span class="w-10 h-10 rounded-xl bg-white/10 border border-white/15 text-slate-100 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">shield</span>
                </span>
            </div>

            <div data-log-kpi="failed" class="rounded-xl bg-white/5 border border-amber-400/25 px-4 py-3.5 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-200">{{ __('admin.security_logs.kpi_failed') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-amber-300 mt-1 tabular-nums">{{ $failedCount }}</p>
                    <p class="text-[11px] text-slate-300 mt-0.5">{{ __('admin.security_logs.kpi_failed_sub') }}</p>
                </div>
                <span class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-400/30 text-amber-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">gpp_maybe</span>
                </span>
            </div>

            <div data-log-kpi="blocked" class="rounded-xl bg-white/5 border border-rose-400/30 px-4 py-3.5 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-rose-200">{{ __('admin.security_logs.kpi_blocked') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-rose-300 mt-1 tabular-nums">{{ $blockedCount }}</p>
                    <p class="text-[11px] text-slate-300 mt-0.5">{{ __('admin.security_logs.kpi_blocked_sub') }}</p>
                </div>
                <span class="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-400/30 text-rose-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">block</span>
                </span>
            </div>

            <div data-log-kpi="verified" class="rounded-xl bg-white/5 border border-emerald-400/25 px-4 py-3.5 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-200">{{ __('admin.security_logs.kpi_verified') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-emerald-300 mt-1 tabular-nums">{{ $verifiedCount }}</p>
                    <p class="text-[11px] text-slate-300 mt-0.5">{{ __('admin.security_logs.kpi_verified_sub') }}</p>
                </div>
                <span class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified_user</span>
                </span>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-7 sm:py-8 space-y-6">

    <!-- Filter Form Card -->
    <section aria-label="{{ __('admin.security_logs.filter_button') }}" class="bg-white rounded-2xl border border-[#E2E8F0] p-4 sm:p-5 shadow-sm">
        <form action="{{ route('admin.security-logs') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            @if($isEn)
                <input type="hidden" name="lang" value="en">
            @endif

            <div class="md:col-span-5">
                <label for="security-log-search" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                    {{ __('admin.security_logs.search_label') }}
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                    </span>
                    <input id="security-log-search"
                           name="q"
                           value="{{ request('q') }}"
                           type="text"
                           placeholder="{{ __('admin.security_logs.search_placeholder') }}"
                           class="w-full min-h-[44px] h-11 pl-10 pr-3.5 bg-[#f8fafc] border border-slate-300 rounded-xl text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#131b2e]/15 focus:border-[#131b2e] transition-all">
                </div>
            </div>

            <div class="md:col-span-4">
                <label for="security-event-filter" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                    {{ __('admin.security_logs.event_filter_label') }}
                </label>
                <select id="security-event-filter"
                        name="event_type"
                        class="w-full min-h-[44px] h-11 px-3.5 bg-[#f8fafc] border border-slate-300 rounded-xl text-sm font-medium text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#131b2e]/15 focus:border-[#131b2e] cursor-pointer transition-all">
                    <option value="all">{{ __('admin.security_logs.all_events') }}</option>
                    @foreach($eventTypes as $type)
                        <option value="{{ $type }}" @selected(request('event_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 min-h-[44px] h-11 px-4 rounded-xl text-sm font-semibold text-white bg-[#131b2e] hover:bg-[#1e293b] transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    {{ __('admin.security_logs.filter_button') }}
                </button>
                @if($hasActiveFilter)
                    <a href="{{ route('admin.security-logs', $langQuery) }}"
                       class="min-h-[44px] h-11 inline-flex items-center justify-center px-4 rounded-xl text-sm font-semibold text-[#131b2e] bg-white border border-slate-300 hover:border-[#131b2e] hover:bg-slate-50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        {{ __('admin.security_logs.reset_button') }}
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Audit Log List -->
    <section aria-label="{{ __('admin.security_logs.table_aria') }}" class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0] bg-[#f8fafc] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h2 class="font-display font-bold text-sm text-[#131b2e]">{{ __('admin.security_logs.table_heading') }}</h2>
            <span class="text-xs font-medium text-slate-600 tabular-nums">
                @if($logs->total() > 0)
                    {{ __('admin.security_logs.showing_summary', ['from' => $logs->firstItem(), 'to' => $logs->lastItem(), 'total' => $logs->total()]) }}
                @else
                    {{ __('admin.security_logs.showing_zero') }}
                @endif
            </span>
        </div>

        @if($logs->isNotEmpty())
            <!-- Desktop Full-Width Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#f8fafc] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-slate-600">
                            <th scope="col" class="py-3.5 px-5 whitespace-nowrap">{{ __('admin.security_logs.col_time') }}</th>
                            <th scope="col" class="py-3.5 px-4 whitespace-nowrap">{{ __('admin.security_logs.col_event') }}</th>
                            <th scope="col" class="py-3.5 px-4 whitespace-nowrap">{{ __('admin.security_logs.col_user') }}</th>
                            <th scope="col" class="py-3.5 px-4 whitespace-nowrap">{{ __('admin.security_logs.col_ip') }}</th>
                            <th scope="col" class="py-3.5 px-5">{{ __('admin.security_logs.col_description') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($logs as $log)
                            @php
                                $severityBadge = match (true) {
                                    in_array($log->event_type, ['LOGIN_LOCKOUT', 'UNAUTHORIZED_ACCESS_403', 'MALICIOUS_UPLOAD_BLOCKED', 'RATE_LIMIT_EXCEEDED', 'ADMIN_MFA_FAILED', 'ADMIN_MFA_LOCKOUT'], true) => [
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
                            <tr class="hover:bg-slate-50/90 transition-colors">
                                <td class="py-4 px-5 whitespace-nowrap align-top">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#f8fafc] border border-[#E2E8F0] font-mono tabular-nums text-xs font-medium text-slate-700">
                                        {{ $log->created_at?->translatedFormat('d M Y H:i:s') }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap align-top">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $severityBadge['class'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $severityBadge['dot'] }}" aria-hidden="true"></span>
                                        <span>{{ $log->event_type }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-4 align-top max-w-[200px]">
                                    @if($log->user)
                                        <p class="text-sm font-semibold text-[#131b2e] leading-tight truncate">{{ $log->user->name }}</p>
                                        <p class="text-xs text-slate-600 mt-0.5 truncate">{{ $log->user->email }}</p>
                                    @else
                                        <p class="text-sm font-medium text-slate-600">{{ __('admin.security_logs.guest_system') }}</p>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap align-top">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 border border-[#E2E8F0] font-mono tabular-nums text-xs font-semibold text-[#131b2e]">
                                        {{ $log->ip_address }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-xs sm:text-sm text-slate-700 leading-relaxed min-w-[240px] max-w-[440px] break-words [overflow-wrap:anywhere] align-top">{{ $log->description }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach($logs as $log)
                    @php
                        $severityBadge = match (true) {
                            in_array($log->event_type, ['LOGIN_LOCKOUT', 'UNAUTHORIZED_ACCESS_403', 'MALICIOUS_UPLOAD_BLOCKED', 'RATE_LIMIT_EXCEEDED', 'ADMIN_MFA_FAILED', 'ADMIN_MFA_LOCKOUT'], true) => [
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
                    <article class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[11px] font-semibold {{ $severityBadge['class'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $severityBadge['dot'] }}" aria-hidden="true"></span>
                                <span>{{ $log->event_type }}</span>
                            </span>
                            <span class="font-mono text-[11px] text-slate-600 tabular-nums">
                                {{ $log->created_at?->translatedFormat('d M Y H:i:s') }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                @if($log->user)
                                    <p class="font-semibold text-[#131b2e] truncate">{{ $log->user->name }}</p>
                                    <p class="text-slate-600 truncate">{{ $log->user->email }}</p>
                                @else
                                    <p class="font-medium text-slate-600">{{ __('admin.security_logs.guest_system') }}</p>
                                @endif
                            </div>
                            <span class="font-mono text-[11px] font-semibold text-[#131b2e] bg-slate-100 border border-[#E2E8F0] px-2 py-0.5 rounded shrink-0">
                                {{ $log->ip_address }}
                            </span>
                        </div>

                        <p class="text-xs text-slate-700 leading-relaxed break-words [overflow-wrap:anywhere] bg-[#f8fafc] border border-[#E2E8F0] rounded-xl p-3">{{ $log->description }}</p>
                    </article>
                @endforeach
            </div>
        @else
            <div class="p-12 text-center space-y-3">
                <div class="w-12 h-12 rounded-xl bg-[#f8fafc] border border-[#E2E8F0] text-slate-500 flex items-center justify-center mx-auto">
                    <span class="material-symbols-outlined text-[26px]" aria-hidden="true">history_toggle_off</span>
                </div>
                <h3 class="font-display font-bold text-base text-[#131b2e]">{{ __('admin.security_logs.empty_title') }}</h3>
                <p class="text-sm text-slate-600 max-w-md mx-auto leading-relaxed">{{ __('admin.security_logs.empty_body') }}</p>
                @if($hasActiveFilter)
                    <a href="{{ route('admin.security-logs', $langQuery) }}"
                       class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-[#131b2e] bg-white border border-slate-300 hover:border-[#131b2e] hover:bg-slate-50 transition-colors">
                        {{ __('admin.security_logs.empty_reset') }}
                    </a>
                @endif
            </div>
        @endif

        @if($paginator->hasPages())
            @php
                $window = 1;
                $currentPage = $paginator->currentPage();
                $lastPage = $paginator->lastPage();
                $startPage = max(1, $currentPage - $window);
                $endPage = min($lastPage, $currentPage + $window);
            @endphp
            <nav aria-label="{{ __('admin.pagination.aria') }}" class="px-5 py-4 border-t border-[#E2E8F0] bg-[#f8fafc] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-xs font-medium text-slate-600 tabular-nums">
                    {{ __('admin.security_logs.showing_summary', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()]) }}
                </p>

                <div class="flex items-center gap-1.5 flex-wrap">
                    @if($paginator->onFirstPage())
                        <span class="min-h-[40px] inline-flex items-center px-3 rounded-lg border border-slate-200 bg-slate-100 text-xs font-semibold text-slate-400 cursor-not-allowed">
                            {{ __('admin.pagination.previous') }}
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}"
                           rel="prev"
                           class="min-h-[40px] inline-flex items-center px-3 rounded-lg border border-slate-300 bg-white hover:border-[#131b2e] text-xs font-semibold text-[#131b2e] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                            {{ __('admin.pagination.previous') }}
                        </a>
                    @endif

                    @if($startPage > 1)
                        <a href="{{ $paginator->url(1) }}"
                           aria-label="{{ __('admin.pagination.page_label', ['page' => 1]) }}"
                           class="min-h-[40px] min-w-[40px] inline-flex items-center justify-center px-2.5 rounded-lg border border-slate-300 bg-white hover:border-[#131b2e] text-xs font-semibold text-[#131b2e] tabular-nums transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                            1
                        </a>
                        @if($startPage > 2)
                            <span class="px-1 text-xs text-slate-400" aria-hidden="true">&hellip;</span>
                        @endif
                    @endif

                    @for($page = $startPage; $page <= $endPage; $page++)
                        @if($page === $currentPage)
                            <span aria-current="page"
                                  class="min-h-[40px] min-w-[40px] inline-flex items-center justify-center px-2.5 rounded-lg border border-[#0B1320] bg-[#0B1320] text-xs font-bold text-white tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $paginator->url($page) }}"
                               aria-label="{{ __('admin.pagination.page_label', ['page' => $page]) }}"
                               class="min-h-[40px] min-w-[40px] inline-flex items-center justify-center px-2.5 rounded-lg border border-slate-300 bg-white hover:border-[#131b2e] text-xs font-semibold text-[#131b2e] tabular-nums transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    @if($endPage < $lastPage)
                        @if($endPage < $lastPage - 1)
                            <span class="px-1 text-xs text-slate-400" aria-hidden="true">&hellip;</span>
                        @endif
                        <a href="{{ $paginator->url($lastPage) }}"
                           aria-label="{{ __('admin.pagination.page_label', ['page' => $lastPage]) }}"
                           class="min-h-[40px] min-w-[40px] inline-flex items-center justify-center px-2.5 rounded-lg border border-slate-300 bg-white hover:border-[#131b2e] text-xs font-semibold text-[#131b2e] tabular-nums transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                            {{ $lastPage }}
                        </a>
                    @endif

                    @if($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}"
                           rel="next"
                           class="min-h-[40px] inline-flex items-center px-3 rounded-lg border border-slate-300 bg-white hover:border-[#131b2e] text-xs font-semibold text-[#131b2e] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                            {{ __('admin.pagination.next') }}
                        </a>
                    @else
                        <span class="min-h-[40px] inline-flex items-center px-3 rounded-lg border border-slate-200 bg-slate-100 text-xs font-semibold text-slate-400 cursor-not-allowed">
                            {{ __('admin.pagination.next') }}
                        </span>
                    @endif
                </div>
            </nav>
        @endif
    </section>
</div>
@endsection