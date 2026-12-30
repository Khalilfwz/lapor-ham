@extends('layouts.admin')

@section('title', __('admin.dashboard.title'))
@section('page-title', __('admin.dashboard.page_title'))
@section('breadcrumb', __('admin.layout.breadcrumb_workspace'))

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
    $langQuery = $isEn ? ['lang' => 'en'] : [];
    $allowedStatuses = ['all', 'pending', 'diproses', 'selesai', 'ditolak'];
    $categories = [
        'Kebebasan Berekspresi & Pers',
        'Pelayanan Publik & Diskriminasi',
        'Hak Lingkungan & Agraria',
        'Kekerasan Aparat & Penegakan Hukum',
        'Hak Pekerja & Kesejahteraan',
        'Aspirasi Reformasi Demokrasi',
        'Kebebasan Berpendapat & Berkumpul',
        'Hak atas Rasa Aman & Tempat Tinggal',
        'Diskriminasi & Intoleransi',
        'Penyalahgunaan Wewenang',
        'Hak Sipil & Politik',
    ];

    $maskNik = static function (?string $raw): string {
        $value = trim((string) ($raw ?? ''));
        if ($value === '') {
            return '-';
        }
        $len = mb_strlen($value, 'UTF-8');
        if ($len >= 10) {
            return mb_substr($value, 0, 4, 'UTF-8')
                . str_repeat('•', max(4, $len - 8))
                . mb_substr($value, -4, null, 'UTF-8');
        }
        if ($len >= 5) {
            return mb_substr($value, 0, 2, 'UTF-8')
                . '••••'
                . mb_substr($value, -2, null, 'UTF-8');
        }
        return '••••';
    };

    $maskPhone = static function (?string $raw): string {
        $value = trim((string) ($raw ?? ''));
        if ($value === '') {
            return '-';
        }
        $len = mb_strlen($value, 'UTF-8');
        if ($len >= 10) {
            return mb_substr($value, 0, 4, 'UTF-8')
                . str_repeat('•', max(4, $len - 8))
                . mb_substr($value, -4, null, 'UTF-8');
        }
        if ($len >= 6) {
            return mb_substr($value, 0, 2, 'UTF-8')
                . '••••'
                . mb_substr($value, -2, null, 'UTF-8');
        }
        return '••••';
    };

    $translateStatus = static function (string $status): string {
        $key = 'admin.statuses.' . $status;
        $translated = __($key);
        return $translated !== $key ? $translated : ucfirst($status);
    };

    $translateCategory = static function (string $category): string {
        $key = 'admin.categories.' . $category;
        $translated = __($key);
        return $translated !== $key ? $translated : $category;
    };

    $badgeMap = [
        'pending' => ['class' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot' => 'bg-amber-500'],
        'diproses' => ['class' => 'bg-blue-50 text-blue-800 border-blue-200', 'dot' => 'bg-blue-600'],
        'selesai' => ['class' => 'bg-emerald-50 text-emerald-800 border-emerald-200', 'dot' => 'bg-emerald-600'],
        'ditolak' => ['class' => 'bg-rose-50 text-rose-800 border-rose-200', 'dot' => 'bg-rose-600'],
    ];

    $hasActiveFilter = filled(request('q'))
        || (filled(request('status')) && request('status') !== 'all')
        || (filled(request('category')) && request('category') !== 'all');

    $firstReport = $reports->first();
    $firstMaskedNik = $firstReport ? $maskNik($firstReport->reporter_nik) : '-';
    $firstMaskedPhone = $firstReport ? $maskPhone($firstReport->reporter_phone) : '-';
    $firstActionUrl = $firstReport ? route('admin.reports.update', array_merge(['id' => $firstReport->id], $langQuery)) : '#';
    $firstDetailUrl = $firstReport ? route('reports.show', array_merge(['id' => $firstReport->id], $langQuery)) : '#';
@endphp

<!-- Editorial Navy Header Band with 5 KPI Cards -->
<section aria-labelledby="admin-dashboard-heading" class="w-full bg-[#0B1320] text-white border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold uppercase tracking-wider text-slate-200 mb-3.5">
                <span class="material-symbols-outlined text-[15px] text-[#F87171]" aria-hidden="true">fact_check</span>
                <span>{{ __('admin.dashboard.header_badge') }}</span>
            </div>
            <h1 id="admin-dashboard-heading" class="font-display font-extrabold text-2xl sm:text-3xl tracking-tight text-white">
                {{ __('admin.dashboard.header_title') }}
            </h1>
            <p class="text-sm text-slate-300 mt-2 leading-relaxed">
                {{ __('admin.dashboard.header_subtitle') }}
            </p>
        </div>

        <div data-admin-kpi-strip aria-label="{{ __('admin.dashboard.kpi_aria') }}" class="mt-7 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
            <div data-kpi-card="total" class="rounded-xl bg-white/5 border border-white/10 px-4 py-3.5 flex items-center justify-between gap-2.5">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-200">{{ __('admin.dashboard.kpi_total') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-white mt-1 tabular-nums">{{ $stats['total'] }}</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-white/10 border border-white/15 text-slate-100 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">folder_open</span>
                </span>
            </div>

            <div data-kpi-card="pending" class="rounded-xl bg-white/5 border border-amber-400/25 px-4 py-3.5 flex items-center justify-between gap-2.5">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-200">{{ __('admin.dashboard.kpi_pending') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-amber-300 mt-1 tabular-nums">{{ $stats['pending'] }}</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-amber-500/15 border border-amber-400/30 text-amber-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">schedule</span>
                </span>
            </div>

            <div data-kpi-card="diproses" class="rounded-xl bg-white/5 border border-blue-400/25 px-4 py-3.5 flex items-center justify-between gap-2.5">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-200">{{ __('admin.dashboard.kpi_processing') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-blue-300 mt-1 tabular-nums">{{ $stats['diproses'] }}</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-blue-500/15 border border-blue-400/30 text-blue-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">sync</span>
                </span>
            </div>

            <div data-kpi-card="selesai" class="rounded-xl bg-white/5 border border-emerald-400/25 px-4 py-3.5 flex items-center justify-between gap-2.5">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-200">{{ __('admin.dashboard.kpi_completed') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-emerald-300 mt-1 tabular-nums">{{ $stats['selesai'] }}</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified</span>
                </span>
            </div>

            <div data-kpi-card="declined" class="col-span-2 sm:col-span-1 rounded-xl bg-white/5 border border-rose-400/30 px-4 py-3.5 flex items-center justify-between gap-2.5">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-rose-200">{{ __('admin.dashboard.kpi_declined') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-rose-300 mt-1 tabular-nums">{{ $stats['ditolak'] }}</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-rose-500/15 border border-rose-400/30 text-rose-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">cancel</span>
                </span>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-7 sm:py-8 space-y-6">

    <!-- Filter Toolbar (GET preserves ?lang=en) -->
    <section aria-label="{{ __('admin.dashboard.filter_aria') }}" class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-4 sm:p-5">
        <form action="{{ route('admin.dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            @if($isEn)
                <input type="hidden" name="lang" value="en">
            @endif

            <div class="md:col-span-4">
                <label for="searchInput" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                    {{ __('admin.dashboard.search_label') }}
                </label>
                <div class="relative">
                    <span class="material-symbols-outlined text-slate-400 text-[18px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                    <input id="searchInput"
                           name="q"
                           value="{{ request('q') }}"
                           type="text"
                           placeholder="{{ __('admin.dashboard.search_placeholder') }}"
                           class="w-full min-h-[44px] h-11 pl-10 pr-3.5 bg-[#f8fafc] border border-slate-300 rounded-xl text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#131b2e]/15 focus:border-[#131b2e] transition-all">
                </div>
            </div>

            <div class="md:col-span-3">
                <label for="statusFilter" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                    {{ __('admin.dashboard.status_label') }}
                </label>
                <select id="statusFilter" name="status"
                        class="w-full min-h-[44px] h-11 px-3.5 bg-[#f8fafc] border border-slate-300 rounded-xl text-sm font-medium text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#131b2e]/15 focus:border-[#131b2e] cursor-pointer transition-all">
                    @foreach($allowedStatuses as $st)
                        <option value="{{ $st }}" @selected((request('status') ?: 'all') === $st)>{{ $translateStatus($st) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label for="categoryFilter" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                    {{ __('admin.dashboard.category_label') }}
                </label>
                <select id="categoryFilter" name="category"
                        class="w-full min-h-[44px] h-11 px-3.5 bg-[#f8fafc] border border-slate-300 rounded-xl text-sm font-medium text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#131b2e]/15 focus:border-[#131b2e] cursor-pointer transition-all">
                    <option value="all" @selected((request('category') ?: 'all') === 'all')>{{ __('admin.categories.all') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $translateCategory($cat) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 min-h-[44px] h-11 inline-flex items-center justify-center px-4 rounded-xl bg-[#131b2e] hover:bg-[#1e293b] text-white text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    {{ __('admin.dashboard.apply') }}
                </button>
                @if($hasActiveFilter)
                    <a href="{{ route('admin.dashboard', $langQuery) }}"
                       class="min-h-[44px] h-11 inline-flex items-center justify-center px-3.5 rounded-xl bg-white border border-slate-300 hover:border-[#131b2e] text-slate-700 text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        {{ __('admin.dashboard.reset') }}
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- FULL-WIDTH Reports Queue (Desktop Table + Separate Mobile Cards) -->
    <section aria-label="{{ __('admin.dashboard.table_aria') }}" class="space-y-4">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-display font-bold text-base text-[#131b2e]">{{ __('admin.dashboard.table_heading') }}</h2>
            <span class="text-xs font-medium text-slate-600 tabular-nums">
                {{ __('admin.dashboard.showing_reports', ['count' => $reports->count()]) }}
            </span>
        </div>

        @if($reports->isNotEmpty())
            <!-- Desktop Table -->
            <div id="admin-desktop-table-wrap" class="hidden md:block bg-white rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f8fafc] border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-slate-600">
                                <th scope="col" class="py-3.5 px-5 whitespace-nowrap">{{ __('admin.dashboard.col_ticket_date') }}</th>
                                <th scope="col" class="py-3.5 px-4 whitespace-nowrap">{{ __('admin.dashboard.col_reporter') }}</th>
                                <th scope="col" class="py-3.5 px-4">{{ __('admin.dashboard.col_title_category') }}</th>
                                <th scope="col" class="py-3.5 px-4 whitespace-nowrap">{{ __('admin.dashboard.col_status') }}</th>
                                <th scope="col" class="py-3.5 px-5 text-right whitespace-nowrap">{{ __('admin.dashboard.col_action') }}</th>
                            </tr>
                        </thead>
                        <tbody id="reportTableBody" class="divide-y divide-slate-100">
                            @foreach($reports as $report)
                                @php
                                    $badge = $badgeMap[$report->status] ?? ['class' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'];
                                    $detailUrl = route('reports.show', array_merge(['id' => $report->id], $langQuery));
                                    $actionUrl = route('admin.reports.update', array_merge(['id' => $report->id], $langQuery));
                                    $maskedNik = $maskNik($report->reporter_nik);
                                    $maskedPhone = $maskPhone($report->reporter_phone);
                                    $reporterName = $report->user->name ?? __('admin.dashboard.reporter_fallback');
                                    $formattedDate = $report->incident_date?->translatedFormat('d M Y') ?? '-';
                                @endphp
                                <tr id="report-row-{{ $report->id }}"
                                    class="report-row transition-colors hover:bg-slate-50 {{ $loop->first ? 'bg-slate-50/90 ring-1 ring-inset ring-[#131b2e]/15' : '' }}"
                                    data-id="{{ $report->id }}"
                                    data-ticket="{{ $report->ticket_code }}"
                                    data-status="{{ $report->status }}"
                                    data-category="{{ $report->category }}"
                                    data-title="{{ $report->title }}"
                                    data-reporter="{{ $reporterName }}"
                                    data-masked-nik="{{ $maskedNik }}"
                                    data-masked-phone="{{ $maskedPhone }}"
                                    data-location="{{ $report->incident_location }}"
                                    data-date="{{ $formattedDate }}"
                                    data-action-url="{{ $actionUrl }}"
                                    data-detail-url="{{ $detailUrl }}">
                                    <td class="py-4 px-5 whitespace-nowrap align-top">
                                        <a href="{{ $detailUrl }}"
                                           class="font-mono text-xs font-bold text-[#131b2e] bg-[#f8fafc] border border-[#E2E8F0] px-2.5 py-1 rounded-md inline-block hover:text-[#bb0112] hover:border-red-200 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                                            #{{ $report->ticket_code }}
                                        </a>
                                        <span class="block text-xs text-slate-500 mt-1.5">{{ $report->created_at?->translatedFormat('d M Y') }}</span>
                                    </td>
                                    <td class="py-4 px-4 align-top whitespace-nowrap">
                                        <p class="text-sm font-semibold text-[#131b2e]">{{ $reporterName }}</p>
                                    </td>
                                    <td class="py-4 px-4 align-top max-w-md">
                                        <p class="text-sm font-semibold text-[#131b2e] leading-snug">{{ $report->title }}</p>
                                        <p class="text-xs text-slate-600 mt-1">{{ $translateCategory($report->category) }}</p>
                                    </td>
                                    <td class="py-4 px-4 align-top whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}" aria-hidden="true"></span>
                                            <span>{{ $translateStatus($report->status) }}</span>
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 align-top text-right whitespace-nowrap">
                                        <button type="button"
                                                data-select-ticket
                                                class="row-action-btn min-h-[40px] inline-flex items-center justify-center px-3.5 py-2 rounded-xl text-xs font-semibold border active:scale-[0.98] transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 {{ $loop->first ? 'bg-[#131b2e] text-white border-[#131b2e]' : 'text-[#131b2e] bg-white border-slate-300 hover:bg-[#131b2e] hover:text-white hover:border-[#131b2e]' }}">
                                            {{ __('admin.dashboard.select_action') }}
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Mobile Cards -->
            <div id="admin-mobile-cards" class="md:hidden space-y-3">
                @foreach($reports as $report)
                    @php
                        $badge = $badgeMap[$report->status] ?? ['class' => 'bg-slate-100 text-slate-700 border-slate-200', 'dot' => 'bg-slate-500'];
                        $detailUrl = route('reports.show', array_merge(['id' => $report->id], $langQuery));
                        $actionUrl = route('admin.reports.update', array_merge(['id' => $report->id], $langQuery));
                        $maskedNik = $maskNik($report->reporter_nik);
                        $maskedPhone = $maskPhone($report->reporter_phone);
                        $reporterName = $report->user->name ?? __('admin.dashboard.reporter_fallback');
                        $formattedDate = $report->incident_date?->translatedFormat('d M Y') ?? '-';
                    @endphp
                    <article class="report-card bg-white rounded-2xl border border-[#E2E8F0] p-4 shadow-sm space-y-3 {{ $loop->first ? 'ring-1 ring-[#131b2e]/25' : '' }}"
                             data-id="{{ $report->id }}"
                             data-ticket="{{ $report->ticket_code }}"
                             data-status="{{ $report->status }}"
                             data-category="{{ $report->category }}"
                             data-title="{{ $report->title }}"
                             data-reporter="{{ $reporterName }}"
                             data-masked-nik="{{ $maskedNik }}"
                             data-masked-phone="{{ $maskedPhone }}"
                             data-location="{{ $report->incident_location }}"
                             data-date="{{ $formattedDate }}"
                             data-action-url="{{ $actionUrl }}"
                             data-detail-url="{{ $detailUrl }}">
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <span class="font-mono text-xs font-bold text-[#131b2e] bg-[#f8fafc] border border-[#E2E8F0] px-2.5 py-1 rounded-md">
                                #{{ $report->ticket_code }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}" aria-hidden="true"></span>
                                <span>{{ $translateStatus($report->status) }}</span>
                            </span>
                        </div>

                        <div>
                            <h3 class="text-sm font-bold text-[#131b2e] leading-snug">{{ $report->title }}</h3>
                            <p class="text-xs text-slate-600 mt-1">{{ $translateCategory($report->category) }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $reporterName }} &middot; {{ $report->created_at?->translatedFormat('d M Y') }}</p>
                        </div>

                        <button type="button"
                                data-select-ticket
                                class="row-action-btn w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold border transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2 {{ $loop->first ? 'bg-[#131b2e] text-white border-[#131b2e]' : 'text-[#131b2e] bg-white border-slate-300 hover:bg-[#131b2e] hover:text-white' }}">
                            {{ __('admin.dashboard.select_action') }}
                        </button>
                    </article>
                @endforeach
            </div>

            <div id="admin-filter-empty" class="hidden bg-white rounded-2xl border border-[#E2E8F0] p-10 text-center space-y-2 shadow-sm">
                <h3 class="font-display font-bold text-base text-[#131b2e]">{{ __('admin.dashboard.empty_title') }}</h3>
                <p class="text-sm text-slate-600">{{ __('admin.dashboard.empty_body') }}</p>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-10 text-center space-y-3 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-slate-100 border border-[#E2E8F0] text-slate-500 flex items-center justify-center mx-auto">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">inbox</span>
                </div>
                <h3 class="font-display font-bold text-base text-[#131b2e]">{{ __('admin.dashboard.empty_title') }}</h3>
                <p class="text-sm text-slate-600">{{ __('admin.dashboard.empty_body') }}</p>
                @if($hasActiveFilter)
                    <a href="{{ route('admin.dashboard', $langQuery) }}"
                       class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#131b2e] hover:bg-[#1e293b] text-white text-sm font-semibold transition-colors">
                        {{ __('admin.dashboard.empty_reset') }}
                    </a>
                @endif
            </div>
        @endif
    </section>

    <!-- FULL-WIDTH Quick Verification Panel Below Table -->
    <section id="quick-verification-panel"
             aria-label="{{ __('admin.dashboard.panel_aria') }}"
             class="scroll-mt-24 bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-6 sm:p-8">
        <div class="flex items-start justify-between gap-3 pb-5 mb-6 border-b border-slate-100">
            <div class="min-w-0">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#bb0112]">{{ __('admin.dashboard.panel_badge') }}</span>
                <h2 id="previewTitle"
                    data-heading-prefix="{{ __('admin.dashboard.preview_heading_prefix') }}"
                    class="font-display font-bold text-lg sm:text-xl text-[#131b2e] mt-1 leading-snug">
                    {{ $firstReport ? __('admin.dashboard.preview_heading_prefix') . ' — #' . $firstReport->ticket_code : __('admin.dashboard.preview_empty_title') }}
                </h2>
            </div>
            <span class="w-10 h-10 rounded-xl bg-[#f8fafc] border border-[#E2E8F0] text-[#131b2e] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[21px]" aria-hidden="true">fact_check</span>
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            <!-- Left: Selected Ticket Summary & Masked Reporter PII -->
            <div class="lg:col-span-6 space-y-4">
                <div class="p-4 sm:p-5 rounded-xl bg-[#f8fafc] border border-[#E2E8F0] space-y-4">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('admin.dashboard.preview_summary_label') }}</span>
                        <div class="flex items-center gap-2 mt-1 flex-wrap">
                            <span id="previewTicket" class="font-mono text-xs font-bold text-[#131b2e] bg-white border border-[#E2E8F0] px-2 py-0.5 rounded {{ $firstReport ? '' : 'hidden' }}">
                                {{ $firstReport ? '#' . $firstReport->ticket_code : '' }}
                            </span>
                        </div>
                        <p id="previewSummary" class="text-sm sm:text-base font-bold text-[#131b2e] mt-1.5 leading-snug">
                            {{ $firstReport ? $firstReport->title : __('admin.dashboard.preview_empty_summary') }}
                        </p>
                    </div>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-slate-200/80 text-xs">
                        <div>
                            <dt class="font-medium text-slate-500">{{ __('admin.dashboard.preview_reporter_label') }}</dt>
                            <dd id="previewReporter" class="font-semibold text-[#131b2e] mt-0.5">{{ $firstReport ? ($firstReport->user->name ?? __('admin.dashboard.reporter_fallback')) : '-' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500">{{ __('admin.dashboard.preview_date_label') }}</dt>
                            <dd id="previewDate" class="font-semibold text-[#131b2e] mt-0.5">{{ $firstReport ? ($firstReport->incident_date?->translatedFormat('d M Y') ?? '-') : '-' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500">{{ __('admin.dashboard.preview_nik_label') }}</dt>
                            <dd id="previewMaskedNik" class="font-mono font-semibold text-[#131b2e] mt-0.5 break-all">{{ $firstMaskedNik }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-500">{{ __('admin.dashboard.preview_phone_label') }}</dt>
                            <dd id="previewMaskedPhone" class="font-mono font-semibold text-[#131b2e] mt-0.5 break-all">{{ $firstMaskedPhone }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="font-medium text-slate-500">{{ __('admin.dashboard.preview_location_label') }}</dt>
                            <dd id="previewLocation" class="font-semibold text-[#131b2e] mt-0.5 leading-snug">{{ $firstReport ? $firstReport->incident_location : '-' }}</dd>
                        </div>
                    </dl>

                    <div id="previewDetailWrapper" class="pt-3 border-t border-slate-200/80 {{ $firstReport ? '' : 'hidden' }}">
                        <!-- <a id="previewDetailLink"
                           href="{{ $firstDetailUrl }}"
                           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#bb0112] hover:text-[#99000e] underline underline-offset-4 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] rounded">
                            <span>{{ __('admin.dashboard.detail_link') }}</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </a> -->
                        <a id="previewDetailLink"
                            href="{{ $firstReport ? route('reports.show', array_merge(['id' => $firstReport->id], $langQuery)) : '#' }}"
                            class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200/80 text-xs sm:text-sm font-semibold text-[#bb0112] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                                <span>{{ __('admin.dashboard.detail_link') }}</span>
                                <span class="material-symbols-outlined text-[17px] transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <p class="text-xs text-slate-600 flex items-start gap-2 leading-relaxed">
                    <span class="material-symbols-outlined text-[16px] text-emerald-700 shrink-0 mt-0.5" aria-hidden="true">shield_lock</span>
                    <span>{{ __('admin.dashboard.privacy_note') }}</span>
                </p>
            </div>

            <!-- Right: Verification Update Form -->
            <form id="verificationForm"
                  action="{{ $firstActionUrl }}"
                  method="POST"
                  class="lg:col-span-6 space-y-5">
                @csrf
                @method('PATCH')

                <div class="space-y-2">
                    <label for="statusSelect" class="block text-sm font-semibold text-[#131b2e]">{{ __('admin.dashboard.form_status_label') }}</label>
                    <select id="statusSelect" name="statusSelect" required
                            class="w-full min-h-[44px] h-11 px-3.5 bg-[#f8fafc] border border-slate-300 rounded-xl text-sm font-medium text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#131b2e]/15 focus:border-[#131b2e] cursor-pointer transition-all">
                        @foreach(['pending', 'diproses', 'selesai', 'ditolak'] as $st)
                            <option value="{{ $st }}" @selected(($firstReport?->status ?? '') === $st)>{{ $translateStatus($st) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="followUpNotes" class="block text-sm font-semibold text-[#131b2e]">{{ __('admin.dashboard.form_notes_label') }}</label>
                    <textarea id="followUpNotes"
                              name="followUpNotes"
                              rows="4"
                              required
                              placeholder="{{ __('admin.dashboard.form_notes_placeholder') }}"
                              class="w-full px-3.5 py-3 bg-[#f8fafc] border border-slate-300 rounded-xl text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#131b2e]/15 focus:border-[#131b2e] resize-y leading-relaxed transition-all"></textarea>
                </div>

                <button id="saveStatusBtn"
                        type="submit"
                        {{ $firstReport ? '' : 'disabled' }}
                        class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#9e010f] shadow-sm active:scale-[0.98] transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                    <span>{{ __('admin.dashboard.form_submit') }}</span>
                </button>
            </form>
        </div>
    </section>
</div>
@endsection