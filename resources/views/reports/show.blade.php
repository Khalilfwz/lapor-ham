@extends('layouts.app')

@section('title', __('reports.meta.show_title', ['ticket' => $report->ticket_code]))
@section('hide_global_alerts', '1')

@section('content')
@php
    $langQuery = app()->getLocale() === 'en' ? ['lang' => 'en'] : [];

    $statusStyles = [
        'pending' => [
            'class' => 'bg-amber-400/15 text-amber-200 border-amber-300/30',
            'card_class' => 'bg-amber-50 text-amber-800 border-amber-200',
            'dot' => 'bg-amber-400',
        ],
        'diproses' => [
            'class' => 'bg-blue-400/15 text-blue-200 border-blue-300/30',
            'card_class' => 'bg-blue-50 text-blue-800 border-blue-200',
            'dot' => 'bg-blue-400',
        ],
        'selesai' => [
            'class' => 'bg-emerald-400/15 text-emerald-200 border-emerald-300/30',
            'card_class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'dot' => 'bg-emerald-400',
        ],
        'ditolak' => [
            'class' => 'bg-rose-400/15 text-rose-200 border-rose-300/30',
            'card_class' => 'bg-rose-50 text-rose-800 border-rose-200',
            'dot' => 'bg-rose-400',
        ],
    ];

    $currentStyle = $statusStyles[$report->status] ?? [
        'class' => 'bg-white/10 text-slate-200 border-white/20',
        'card_class' => 'bg-slate-100 text-slate-700 border-slate-200',
        'dot' => 'bg-slate-400',
    ];

    $translateStatus = static function (string $status): string {
        $key = 'reports.statuses.' . $status;
        $translated = __($key);
        return $translated !== $key ? $translated : ucfirst($status);
    };

    $translateCategory = static function (string $category): string {
        $key = 'reports.categories.' . $category;
        $translated = __($key);
        return $translated !== $key ? $translated : $category;
    };

    $categoryLabel = $translateCategory($report->category);
    $statusLabel = $translateStatus($report->status);
    $isAdminUser = auth()->user()?->role === 'admin';
    $backHref = $isAdminUser
        ? route('admin.dashboard', $langQuery)
        : route('reports.index', $langQuery);
    $backLabel = $isAdminUser
        ? __('reports.show.breadcrumb_admin')
        : __('reports.show.breadcrumb_citizen');
@endphp

<!-- Editorial Navy Ticket Header -->
<section aria-labelledby="ticket-detail-title" class="w-full bg-[#0B1320] text-white border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
        <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold mb-5">
            <a href="{{ $backHref }}"
               class="inline-flex items-center gap-1.5 text-slate-300 hover:text-white rounded-lg px-1 py-1 -ml-1 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                <span>{{ $backLabel }}</span>
            </a>
            <span class="text-slate-600" aria-hidden="true">/</span>
            <span class="font-mono text-slate-300">{{ __('reports.show.ticket_prefix', ['ticket' => $report->ticket_code]) }}</span>
        </div>

        <div class="flex flex-col gap-3.5">
            <div class="flex items-center gap-3 flex-wrap">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white/10 border border-white/15 font-mono text-sm font-bold text-white">
                    <span class="text-[#F87171]" aria-hidden="true">#</span>
                    <span>{{ $report->ticket_code }}</span>
                </span>

                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border text-xs sm:text-sm font-semibold {{ $currentStyle['class'] }}">
                    <span class="w-2 h-2 rounded-full {{ $currentStyle['dot'] }}" aria-hidden="true"></span>
                    <span>{{ $statusLabel }}</span>
                </span>

                <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm text-slate-300">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_clock</span>
                    <span>{{ __('reports.show.submitted_at', ['date' => $report->created_at?->translatedFormat('d M Y, H:i'), 'tz' => __('reports.show.timezone_suffix')]) }}</span>
                </span>
            </div>

            <h1 id="ticket-detail-title" class="font-display font-extrabold text-2xl sm:text-3xl lg:text-[2.1rem] text-white leading-snug tracking-tight max-w-4xl">
                {{ $report->title }}
            </h1>
        </div>
    </div>
</section>

<!-- Main 2-Column Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-6">
    @include('auth.partials.alerts', ['inlineFields' => []])

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- Left (8 cols): Chronology & Official Timeline -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Chronology Card -->
            <section aria-labelledby="detail-chronology-heading" class="bg-white rounded-2xl border border-[#e2e8f0] p-6 sm:p-8 shadow-sm space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <span class="w-10 h-10 rounded-xl bg-[#131b2e]/5 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">description</span>
                    </span>
                    <div>
                        <h2 id="detail-chronology-heading" class="font-display font-bold text-lg text-[#131b2e]">
                            {{ __('reports.show.detail_heading') }}
                        </h2>
                        <p class="text-xs text-slate-600 mt-0.5">{{ __('reports.show.detail_subtitle') }}</p>
                    </div>
                </div>

                <div>
                    <h3 class="font-display font-bold text-xs uppercase tracking-wider text-slate-500 mb-3">
                        {{ __('reports.show.chronology_heading') }}
                    </h3>
                    <div class="p-5 sm:p-6 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-sm sm:text-[15px] text-slate-700 leading-relaxed whitespace-pre-line">{{ $report->description }}</div>
                </div>
            </section>

            <!-- Official Verification Timeline -->
            <section aria-labelledby="history-timeline-heading" class="bg-white rounded-2xl border border-[#e2e8f0] p-6 sm:p-8 shadow-sm space-y-5">
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <h2 id="history-timeline-heading" class="font-display font-bold text-lg text-[#131b2e] flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#bb0112] text-[21px]" aria-hidden="true">timeline</span>
                        <span>{{ __('reports.show.timeline_heading') }}</span>
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#f8fafc] border border-[#e2e8f0] text-xs text-slate-600 font-semibold tabular-nums">
                        {{ __('reports.show.timeline_entries', ['count' => $report->histories->count()]) }}
                    </span>
                </div>

                <div class="relative pl-7 space-y-6 before:content-[''] before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-0.5 before:bg-[#e2e8f0]">
                    @forelse($report->histories->sortByDesc('created_at') as $history)
                        @php
                            $stepColors = [
                                'pending' => ['ring' => 'border-amber-500', 'dot' => 'bg-amber-500', 'badge' => 'bg-amber-50 border-amber-200 text-amber-800'],
                                'diproses' => ['ring' => 'border-blue-600', 'dot' => 'bg-blue-600', 'badge' => 'bg-blue-50 border-blue-200 text-blue-800'],
                                'selesai' => ['ring' => 'border-emerald-600', 'dot' => 'bg-emerald-600', 'badge' => 'bg-emerald-50 border-emerald-200 text-emerald-800'],
                                'ditolak' => ['ring' => 'border-rose-600', 'dot' => 'bg-rose-600', 'badge' => 'bg-rose-50 border-rose-200 text-rose-800'],
                            ];
                            $sc = $stepColors[$history->status] ?? ['ring' => 'border-[#131b2e]', 'dot' => 'bg-[#131b2e]', 'badge' => 'bg-slate-100 border-slate-200 text-slate-700'];
                            $systemNotes = trans('reports.system_notes');
                            $noteKey = is_string($history->admin_note) ? trim($history->admin_note) : '';
                            $displayNote = (is_array($systemNotes) && array_key_exists($noteKey, $systemNotes) && is_string($systemNotes[$noteKey]))
                                ? $systemNotes[$noteKey]
                                : $history->admin_note;
                        @endphp
                        <div class="relative space-y-2">
                            <div class="absolute -left-7 top-0.5 w-6 h-6 rounded-full bg-white border-2 {{ $sc['ring'] }} flex items-center justify-center shadow-xs" aria-hidden="true">
                                <span class="w-2.5 h-2.5 rounded-full {{ $sc['dot'] }}"></span>
                            </div>

                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md border text-xs font-bold {{ $sc['badge'] }}">
                                    {{ $translateStatus($history->status) }}
                                </span>
                                <time class="font-mono text-[11px] font-medium text-slate-600">
                                    {{ $history->created_at?->translatedFormat('d M Y, H:i') }} {{ __('reports.show.timezone_suffix') }}
                                </time>
                            </div>

                            <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $displayNote }}</div>

                            @if($history->admin)
                                <span class="text-xs font-medium text-slate-600 inline-flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[15px] text-[#131b2e]" aria-hidden="true">account_circle</span>
                                    <span>{{ __('reports.show.timeline_verifier', ['name' => $history->admin->name]) }}</span>
                                </span>
                            @endif
                        </div>
                    @empty
                        <div class="relative space-y-1.5 py-1">
                            <div class="absolute -left-7 top-1 w-6 h-6 rounded-full bg-white border-2 border-amber-500 flex items-center justify-center" aria-hidden="true">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                            </div>
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-800">{{ __('reports.show.timeline_empty_title') }}</span>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                {{ __('reports.show.timeline_empty_body') }}
                            </p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- Right (4 cols): Metadata, Secure Evidence Download, Identity Protection -->
        <aside class="lg:col-span-4 space-y-6">

            <!-- Ticket Metadata Card -->
            <section aria-labelledby="ticket-metadata-heading" class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm space-y-4">
                <h2 id="ticket-metadata-heading" class="font-display font-bold text-base text-[#131b2e] pb-3 border-b border-slate-100">
                    {{ __('reports.show.metadata_heading') }}
                </h2>

                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="py-2.5 first:pt-0">
                        <dt class="text-xs font-medium text-slate-500">{{ __('reports.show.meta_category') }}</dt>
                        <dd class="font-semibold text-[#131b2e] mt-0.5 leading-snug">{{ $categoryLabel }}</dd>
                    </div>
                    <div class="py-2.5">
                        <dt class="text-xs font-medium text-slate-500">{{ __('reports.show.meta_status') }}</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-xs font-semibold {{ $currentStyle['card_class'] }}">
                                {{ $statusLabel }}
                            </span>
                        </dd>
                    </div>
                    <div class="py-2.5">
                        <dt class="text-xs font-medium text-slate-500">{{ __('reports.show.meta_incident_date') }}</dt>
                        <dd class="font-semibold text-[#131b2e] mt-0.5">{{ $report->incident_date?->translatedFormat('d M Y') ?? $report->incident_date }}</dd>
                    </div>
                    <div class="py-2.5">
                        <dt class="text-xs font-medium text-slate-500">{{ __('reports.show.meta_location') }}</dt>
                        <dd class="font-semibold text-[#131b2e] mt-0.5 leading-snug">{{ $report->incident_location }}</dd>
                    </div>
                    <div class="py-2.5">
                        <dt class="text-xs font-medium text-slate-500">{{ __('reports.show.meta_created') }}</dt>
                        <dd class="font-mono text-xs font-semibold text-slate-700 mt-0.5">
                            {{ $report->created_at?->translatedFormat('d M Y, H:i') }} {{ __('reports.show.timezone_suffix') }}
                        </dd>
                    </div>
                    <div class="py-2.5 last:pb-0">
                        <dt class="text-xs font-medium text-slate-500">{{ __('reports.show.meta_updated') }}</dt>
                        <dd class="font-mono text-xs font-semibold text-slate-700 mt-0.5">
                            {{ $report->updated_at?->translatedFormat('d M Y, H:i') }} {{ __('reports.show.timezone_suffix') }}
                        </dd>
                    </div>
                </dl>
            </section>

            <!-- Secure Evidence Card -->
            <section aria-labelledby="evidence-heading" class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <h2 id="evidence-heading" class="font-display font-bold text-base text-[#131b2e]">
                        {{ __('reports.show.evidence_heading') }}
                    </h2>
                    @if($report->evidence_path)
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[11px] font-semibold text-emerald-800">
                            <span class="material-symbols-outlined text-[13px]" aria-hidden="true">verified</span>
                            <span>{{ __('reports.show.evidence_badge') }}</span>
                        </span>
                    @endif
                </div>

                @if($report->evidence_path)
                    <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] space-y-3">
                        <div class="flex items-start gap-3">
                            <span class="w-10 h-10 rounded-xl bg-[#131b2e] text-white flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">description</span>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-[#131b2e] break-all">{{ basename($report->evidence_path) }}</p>
                                <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">{{ __('reports.show.evidence_verified_note') }}</p>
                            </div>
                        </div>

                        <a href="{{ route('reports.evidence', $report->id) }}"
                           class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#bb0112] hover:bg-[#99000e] border border-[#99010f] text-white text-sm font-semibold shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
                            <span>{{ __('reports.show.evidence_download') }}</span>
                        </a>
                    </div>
                @else
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-slate-400 shrink-0 mt-0.5" aria-hidden="true">folder_off</span>
                        <span>{{ __('reports.show.evidence_empty') }}</span>
                    </p>
                @endif
            </section>

            @php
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

                $maskedNik = $maskNik($report->reporter_nik);
                $maskedPhone = $maskPhone($report->reporter_phone);
            @endphp

            <!-- Identity Protection Card -->
            <section aria-labelledby="identity-protection-heading" class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm space-y-4">
                <div class="flex items-start justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <h2 id="identity-protection-heading" class="font-display font-bold text-base text-[#131b2e]">
                            {{ __('reports.show.identity_heading') }}
                        </h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ __('reports.show.identity_subtitle') }}</p>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[11px] font-semibold text-emerald-800 shrink-0">
                        <span class="material-symbols-outlined text-[13px]" aria-hidden="true">enhanced_encryption</span>
                        <span>{{ __('reports.show.identity_badge') }}</span>
                    </span>
                </div>

                <div class="p-3.5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-xs text-slate-600 leading-relaxed flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[17px] text-[#131b2e] shrink-0 mt-0.5" aria-hidden="true">shield_lock</span>
                    <span>{{ __('reports.show.identity_encrypted_masked_note') }}</span>
                </div>

                <dl class="flex flex-col divide-y divide-slate-100 text-sm">
                    <div class="py-3 first:pt-0">
                        <dt class="text-xs font-medium text-slate-600">{{ __('reports.show.identity_name') }}</dt>
                        <dd class="font-semibold text-[#131b2e] mt-0.5">{{ $report->user->name ?? __('reports.show.identity_name_fallback') }}</dd>
                    </div>
                    <div class="py-3">
                        <dt class="text-xs font-medium text-slate-600">{{ __('reports.show.identity_nik') }}</dt>
                        <dd class="font-mono font-semibold text-[#131b2e] mt-0.5 break-all">{{ $maskedNik }}</dd>
                    </div>
                    <div class="py-3 last:pb-0">
                        <dt class="text-xs font-medium text-slate-600">{{ __('reports.show.identity_phone') }}</dt>
                        <dd class="font-mono font-semibold text-[#131b2e] mt-0.5 break-all">{{ $maskedPhone }}</dd>
                    </div>
                </dl>
            </section>
        </aside>
    </div>
</div>
@endsection