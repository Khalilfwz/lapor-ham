@extends('layouts.app')

@section('title', __('reports.meta.index_title'))

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
    $langQuery = $isEn ? ['lang' => 'en'] : [];

    $miniStats = [
        'total' => $reports->count(),
        'pending' => $reports->where('status', 'pending')->count(),
        'diproses' => $reports->where('status', 'diproses')->count(),
        'selesai' => $reports->where('status', 'selesai')->count(),
        'ditolak' => $reports->where('status', 'ditolak')->count(),
    ];

    $allowedStatuses = ['all', 'pending', 'diproses', 'selesai', 'ditolak'];
    $requestedStatus = is_string(request()->query('status')) ? request()->query('status') : 'all';
    $initialStatus = in_array($requestedStatus, $allowedStatuses, true) ? $requestedStatus : 'all';
    $initialQuery = is_string(request()->query('q')) ? request()->query('q') : '';

    $statusBadgeMap = [
        'pending' => [
            'class' => 'bg-amber-50 text-amber-800 border-amber-200',
            'dot' => 'bg-amber-500',
        ],
        'diproses' => [
            'class' => 'bg-blue-50 text-blue-800 border-blue-200',
            'dot' => 'bg-blue-600',
        ],
        'selesai' => [
            'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'dot' => 'bg-emerald-600',
        ],
        'ditolak' => [
            'class' => 'bg-rose-50 text-rose-800 border-rose-200',
            'dot' => 'bg-rose-600',
        ],
    ];

    $translateStatus = static function (string $status, bool $short = false): string {
        $group = $short ? 'reports.statuses_short' : 'reports.statuses';
        $key = $group . '.' . $status;
        $translated = __($key);
        return $translated !== $key ? $translated : ucfirst($status);
    };

    $translateCategory = static function (string $category): string {
        $key = 'reports.categories.' . $category;
        $translated = __($key);
        return $translated !== $key ? $translated : $category;
    };
@endphp

<!-- Editorial Navy Header Band -->
<section aria-labelledby="reports-page-title" class="w-full bg-[#0B1320] text-white border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold uppercase tracking-wider text-slate-200 mb-4">
                    <span class="material-symbols-outlined text-[15px] text-[#F87171]" aria-hidden="true">folder_shared</span>
                    <span>{{ __('reports.index.badge') }}</span>
                </div>
                <h1 id="reports-page-title" class="font-display font-extrabold text-3xl sm:text-4xl tracking-tight text-white">
                    {{ __('reports.index.title') }}
                </h1>
                <p class="text-sm sm:text-base text-slate-300 mt-2.5 leading-relaxed">
                    {{ __('reports.index.subtitle') }}
                </p>
            </div>

            <a href="{{ route('reports.create', $langQuery) }}"
               class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#bb0112] hover:bg-[#99000e] border border-[#99010f] text-white text-sm font-semibold tracking-tight shadow-sm active:scale-[0.98] transition-all duration-200 shrink-0 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#0B1320]">
                <span class="material-symbols-outlined text-[19px]" aria-hidden="true">add_circle</span>
                <span>{{ __('reports.index.cta_create') }}</span>
            </a>
        </div>

        <!-- 5 KPI Cards (Real Controller Metrics) -->
        <div data-kpi-strip aria-label="{{ __('reports.index.stats_aria') }}" class="mt-8 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
            <div data-kpi-card="total" class="rounded-xl bg-white/5 border border-white/10 px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-200">{{ __('reports.index.stat_total') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-white mt-1 tabular-nums">{{ $miniStats['total'] }}</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-white/10 border border-white/15 text-slate-100 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">folder_managed</span>
                </span>
            </div>

            <div data-kpi-card="pending" class="rounded-xl bg-white/5 border border-amber-400/25 px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-200">{{ __('reports.index.stat_pending') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-amber-300 mt-1 tabular-nums">{{ $miniStats['pending'] }}</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-amber-500/15 border border-amber-400/30 text-amber-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">pending_actions</span>
                </span>
            </div>

            <div data-kpi-card="diproses" class="rounded-xl bg-white/5 border border-blue-400/25 px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-200">{{ __('reports.index.stat_processing') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-blue-300 mt-1 tabular-nums">{{ $miniStats['diproses'] }}</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-blue-500/15 border border-blue-400/30 text-blue-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">sync</span>
                </span>
            </div>

            <div data-kpi-card="selesai" class="rounded-xl bg-white/5 border border-emerald-400/25 px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-200">{{ __('reports.index.stat_completed') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-emerald-300 mt-1 tabular-nums">{{ $miniStats['selesai'] }}</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified</span>
                </span>
            </div>

            <div data-kpi-card="declined" class="col-span-2 sm:col-span-1 rounded-xl bg-white/5 border border-rose-400/30 px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-rose-200">{{ __('reports.index.stat_declined') }}</p>
                    <p class="font-display font-extrabold text-2xl sm:text-3xl text-rose-300 mt-1 tabular-nums">{{ $miniStats['ditolak'] }}</p>
                </div>
                <span class="w-9 h-9 rounded-lg bg-rose-500/15 border border-rose-400/30 text-rose-300 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">cancel</span>
                </span>
            </div>
        </div>
    </div>
</section>

<!-- Main Content on Slate-50 -->
<div id="reports-filter-root"
     data-initial-status="{{ $initialStatus }}"
     class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-6">

    @if($reports->isNotEmpty())
        <!-- Filter & Search Bar (GET Form preserves ?lang=en) -->
        <section aria-label="{{ __('reports.index.filter_aria') }}" class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-4 sm:p-5 space-y-4">
            <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                @if($isEn)
                    <input type="hidden" name="lang" value="en">
                @endif

                <div class="md:col-span-6">
                    <label for="report-search-input" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        {{ __('reports.index.search_label') }}
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <span class="material-symbols-outlined text-[19px]" aria-hidden="true">search</span>
                        </span>
                        <input type="text"
                               id="report-search-input"
                               name="q"
                               value="{{ $initialQuery }}"
                               placeholder="{{ __('reports.index.search_placeholder') }}"
                               class="w-full min-h-[44px] h-11 pl-10 pr-4 rounded-xl border border-slate-300 bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label for="report-status-filter" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        {{ __('reports.index.status_label') }}
                    </label>
                    <div class="relative">
                        <select id="report-status-filter"
                                name="status"
                                class="w-full min-h-[44px] h-11 pl-3.5 pr-9 rounded-xl border border-slate-300 bg-[#f8fafc] text-sm text-[#131b2e] focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200 appearance-none cursor-pointer">
                            @foreach($allowedStatuses as $st)
                                <option value="{{ $st }}" {{ $initialStatus === $st ? 'selected' : '' }}>
                                    {{ __('reports.statuses.' . $st) }}
                                </option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400">
                            <span class="material-symbols-outlined text-[19px]" aria-hidden="true">expand_more</span>
                        </span>
                    </div>
                </div>

                <div class="md:col-span-3 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#131b2e] hover:bg-[#1e293b] text-white text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        {{ __('reports.index.apply_filter') }}
                    </button>
                    <button type="button"
                            data-reset-report-filter
                            class="min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white border border-slate-300 hover:border-[#131b2e] text-slate-700 text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        {{ __('reports.index.reset_filter') }}
                    </button>
                </div>
            </form>

            <!-- Instant Status Pills -->
            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0" role="group" aria-label="{{ __('reports.index.tabs_aria') }}">
                    @foreach($allowedStatuses as $st)
                        @php
                            $count = $st === 'all' ? $miniStats['total'] : $miniStats[$st];
                            $isActive = $initialStatus === $st;
                        @endphp
                        <button type="button"
                                data-status-tab="{{ $st }}"
                                aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                                class="min-h-[40px] inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border text-xs font-semibold whitespace-nowrap transition-all duration-150 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-1 {{ $isActive ? 'bg-[#0F172A] text-white border-[#0F172A]' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300 hover:bg-slate-50' }}">
                            <span>{{ $translateStatus($st, true) }}</span>
                            <span class="filter-count px-2 py-0.5 rounded-full text-[11px] font-bold tabular-nums {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-[#0F172A]' }}">
                                {{ $count }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <p class="text-xs sm:text-sm font-medium text-slate-600 tabular-nums">
                    {{ trans_choice('reports.index.showing', $miniStats['total'], ['shown' => $reports->count(), 'total' => $miniStats['total']]) }}
                </p>
            </div>
        </section>

        <!-- Desktop Table View -->
        <section aria-label="{{ __('reports.index.list_aria') }}" class="space-y-4">
            <div id="reports-desktop-table-wrap" class="hidden md:block bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f8fafc] border-b border-[#e2e8f0] text-[11px] font-bold uppercase tracking-wider text-slate-600">
                                <th scope="col" class="px-5 py-3.5">{{ __('reports.index.col_ticket') }}</th>
                                <th scope="col" class="px-5 py-3.5">{{ __('reports.index.col_subject') }}</th>
                                <th scope="col" class="px-5 py-3.5">{{ __('reports.index.col_category') }}</th>
                                <th scope="col" class="px-5 py-3.5">{{ __('reports.index.col_status') }}</th>
                                <th scope="col" class="px-5 py-3.5 text-right">{{ __('reports.index.col_action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($reports as $report)
                                @php
                                    $badge = $statusBadgeMap[$report->status] ?? [
                                        'class' => 'bg-slate-100 text-slate-700 border-slate-200',
                                        'dot' => 'bg-slate-500',
                                    ];
                                    $categoryLabel = $translateCategory($report->category);
                                    $searchHaystack = implode(' ', [
                                        $report->ticket_code,
                                        $report->title,
                                        $report->category,
                                        $categoryLabel,
                                        $report->incident_location,
                                    ]);
                                    $showHref = route('reports.show', array_merge(['id' => $report->id], $langQuery));
                                @endphp
                                <tr data-report-item
                                    data-report-id="{{ $report->id }}"
                                    data-view-mode="desktop"
                                    data-status="{{ $report->status }}"
                                    data-search="{{ $searchHaystack }}"
                                    class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-5 py-4 align-top whitespace-nowrap">
                                        <span class="font-mono font-bold text-xs text-[#131b2e] bg-[#f8fafc] border border-[#e2e8f0] px-2.5 py-1 rounded-md inline-block">
                                            #{{ $report->ticket_code }}
                                        </span>
                                        <span class="block text-xs text-slate-500 mt-1.5">
                                            {{ $report->incident_date?->translatedFormat('d M Y') ?? $report->created_at?->translatedFormat('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 align-top max-w-sm">
                                        <a href="{{ $showHref }}"
                                           class="font-display font-bold text-sm text-[#131b2e] hover:text-[#bb0112] transition-colors line-clamp-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] rounded">
                                            {{ $report->title }}
                                        </a>
                                        <p class="mt-1 text-xs text-slate-600 flex items-center gap-1 min-w-0">
                                            <span class="material-symbols-outlined text-[15px] text-slate-400 shrink-0" aria-hidden="true">location_on</span>
                                            <span class="truncate">{{ $report->incident_location }}</span>
                                        </p>
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        <span class="text-xs font-medium text-slate-700 leading-snug inline-block max-w-[190px]">
                                            {{ $categoryLabel }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 align-top whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}" aria-hidden="true"></span>
                                            <span>{{ $translateStatus($report->status, true) }}</span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 align-top text-right whitespace-nowrap">
                                        <a href="{{ $showHref }}"
                                           class="min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#131b2e] hover:bg-[#bb0112] text-white text-xs font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                                            {{ __('reports.index.detail_button') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Mobile Compact Card View -->
            <div id="reports-mobile-cards" class="md:hidden space-y-3">
                @foreach($reports as $report)
                    @php
                        $badge = $statusBadgeMap[$report->status] ?? [
                            'class' => 'bg-slate-100 text-slate-700 border-slate-200',
                            'dot' => 'bg-slate-500',
                        ];
                        $categoryLabel = $translateCategory($report->category);
                        $searchHaystack = implode(' ', [
                            $report->ticket_code,
                            $report->title,
                            $report->category,
                            $categoryLabel,
                            $report->incident_location,
                        ]);
                        $showHref = route('reports.show', array_merge(['id' => $report->id], $langQuery));
                    @endphp
                    <article data-report-item
                             data-report-id="{{ $report->id }}"
                             data-view-mode="mobile"
                             data-status="{{ $report->status }}"
                             data-search="{{ $searchHaystack }}"
                             class="bg-white rounded-2xl border border-[#e2e8f0] p-4 shadow-sm space-y-3">
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <span class="font-mono font-bold text-xs text-[#131b2e] bg-[#f8fafc] border border-[#e2e8f0] px-2.5 py-1 rounded-md">
                                #{{ $report->ticket_code }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold {{ $badge['class'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}" aria-hidden="true"></span>
                                <span>{{ $translateStatus($report->status, true) }}</span>
                            </span>
                        </div>

                        <div class="space-y-1.5">
                            <a href="{{ $showHref }}"
                               class="font-display font-bold text-sm text-[#131b2e] hover:text-[#bb0112] transition-colors line-clamp-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] rounded">
                                {{ $report->title }}
                            </a>
                            <p class="text-xs text-slate-600 flex items-center gap-1 min-w-0">
                                <span class="material-symbols-outlined text-[15px] text-slate-400 shrink-0" aria-hidden="true">location_on</span>
                                <span class="truncate">{{ $report->incident_location }}</span>
                            </p>
                            <p class="text-xs text-slate-500">
                                {{ $categoryLabel }} &middot; {{ $report->incident_date?->translatedFormat('d M Y') ?? $report->created_at?->translatedFormat('d M Y') }}
                            </p>
                        </div>

                        <a href="{{ $showHref }}"
                           class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#131b2e] hover:bg-[#bb0112] text-white text-xs font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                            {{ __('reports.index.detail_button') }}
                        </a>
                    </article>
                @endforeach
            </div>

            <!-- Filtered Empty State -->
            <div id="report-filter-empty"
                 class="hidden bg-white rounded-2xl border border-[#e2e8f0] p-10 text-center flex flex-col items-center gap-3 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-slate-100 border border-[#e2e8f0] text-slate-500 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[26px]" aria-hidden="true">search_off</span>
                </div>
                <div class="max-w-md">
                    <h2 class="font-display font-bold text-base text-[#131b2e]">{{ __('reports.index.filter_empty_title') }}</h2>
                    <p class="text-sm text-slate-600 mt-1">{{ __('reports.index.filter_empty_body') }}</p>
                </div>
                <button type="button"
                        data-reset-report-filter
                        class="min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#131b2e] hover:bg-[#1e293b] text-white text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    {{ __('reports.index.filter_empty_reset') }}
                </button>
            </div>

            @if(method_exists($reports, 'hasPages') && $reports->hasPages())
                <div class="pt-2">
                    {{ $reports->appends(request()->query())->links() }}
                </div>
            @endif
        </section>
    @else
        <!-- Editorial Empty State -->
        <div class="bg-white rounded-2xl border border-[#e2e8f0] p-10 sm:p-14 text-center flex flex-col items-center gap-4 shadow-sm">
            <div class="w-16 h-16 rounded-2xl bg-red-50 border border-red-200 text-[#bb0112] flex items-center justify-center">
                <span class="material-symbols-outlined text-[34px]" aria-hidden="true">policy</span>
            </div>
            <div class="max-w-md">
                <h2 class="font-display font-bold text-xl text-[#131b2e]">{{ __('reports.index.empty_title') }}</h2>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    {{ __('reports.index.empty_body') }}
                </p>
            </div>
            <a href="{{ route('reports.create', $langQuery) }}"
               class="min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#bb0112] hover:bg-[#99000e] border border-[#99010f] text-white text-sm font-semibold shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_circle</span>
                <span>{{ __('reports.index.empty_cta') }}</span>
            </a>
        </div>
    @endif
</div>
@endsection