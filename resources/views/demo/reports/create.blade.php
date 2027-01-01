@extends('layouts.app')

@section('title', __('demo.create.meta_title'))
@section('hide_global_alerts', '1')

@section('content')
@php
    $langQuery = app()->getLocale() === 'en' ? ['lang' => 'en'] : [];
    $inlineFields = ['nik', 'phone', 'caseTitle', 'category', 'eventDate', 'location', 'chronology', 'evidence'];
@endphp

<!-- Editorial Navy Header Band -->
<section aria-labelledby="demo-create-title" class="w-full bg-[#0B1320] text-white border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
        <a href="{{ route('reports.index', $langQuery) }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-300 hover:text-white rounded-lg px-1 py-1 -ml-1 mb-5 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>{{ __('reports.create.back_to_list') }}</span>
        </a>

        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold uppercase tracking-wider text-slate-200 mb-4">
                <span class="material-symbols-outlined text-[15px] text-[#F87171]" aria-hidden="true">shield_person</span>
                <span>{{ __('demo.create.badge') }}</span>
            </div>
            <h1 id="demo-create-title" class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                {{ __('demo.create.title') }}
            </h1>
            <p class="text-slate-300 mt-2.5 text-sm sm:text-base leading-relaxed">
                {{ __('demo.create.subtitle', ['max' => $maxCustomReports]) }}
            </p>
        </div>
    </div>
</section>

<!-- 2-Column Editorial Layout -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- Left (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            @include('auth.partials.alerts', ['inlineFields' => $inlineFields])

            <div role="note" class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 flex items-start gap-2.5 text-xs sm:text-sm text-amber-950">
                <span class="material-symbols-outlined text-[18px] text-amber-700 shrink-0 mt-0.5" aria-hidden="true">warning</span>
                <p class="font-medium leading-relaxed">{{ __('demo.create.warning_line') }}</p>
            </div>

            <form action="{{ route('reports.store', $langQuery) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Section 01: Identitas Simulasi -->
                <section class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 mb-6 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-[#131b2e] text-white font-display font-bold text-sm flex items-center justify-center shrink-0">01</span>
                            <div>
                                <h2 class="font-display text-lg font-bold text-[#131b2e]">{{ __('reports.create.step_1_title') }}</h2>
                                <p class="text-xs text-slate-600 mt-0.5">{{ __('reports.create.step_1_desc') }}</p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-700 self-start sm:self-center shrink-0">
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">enhanced_encryption</span>
                            <span>{{ __('demo.create.encryption_badge') }}</span>
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="reporter_nik" class="block text-sm font-semibold text-[#131b2e] mb-2">
                                {{ __('reports.create.nik_label') }} <span class="text-[#bb0112]" aria-hidden="true">*</span><span class="sr-only"> ({{ __('reports.create.required_mark') }})</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">badge</span>
                                </span>
                                <input type="text"
                                       id="reporter_nik"
                                       name="nik"
                                       value="{{ old('nik') }}"
                                       maxlength="32"
                                       required
                                       aria-invalid="{{ $errors->has('nik') ? 'true' : 'false' }}"
                                       placeholder="{{ __('demo.create.nik_placeholder') }}"
                                       class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border {{ $errors->has('nik') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 transition-all duration-200">
                            </div>
                            @error('nik')
                                <p class="mt-1.5 text-xs text-[#bb0112] font-medium" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reporter_phone" class="block text-sm font-semibold text-[#131b2e] mb-2">
                                {{ __('reports.create.phone_label') }} <span class="text-[#bb0112]" aria-hidden="true">*</span><span class="sr-only"> ({{ __('reports.create.required_mark') }})</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>
                                </span>
                                <input type="text"
                                       id="reporter_phone"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       maxlength="32"
                                       required
                                       aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                                       placeholder="{{ __('demo.create.phone_placeholder') }}"
                                       class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border {{ $errors->has('phone') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 transition-all duration-200">
                            </div>
                            @error('phone')
                                <p class="mt-1.5 text-xs text-[#bb0112] font-medium" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <!-- Section 02: Detail Peristiwa & Lokasi -->
                <section class="relative z-20 bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 pb-5 mb-6 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl bg-[#131b2e] text-white font-display font-bold text-sm flex items-center justify-center shrink-0">02</span>
                        <div>
                            <h2 class="font-display text-lg font-bold text-[#131b2e]">{{ __('reports.create.step_2_title') }}</h2>
                            <p class="text-xs text-slate-600 mt-0.5">{{ __('reports.create.step_2_desc') }}</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <label for="title" class="block text-sm font-semibold text-[#131b2e]">
                                    {{ __('reports.create.case_title_label') }} <span class="text-[#bb0112]" aria-hidden="true">*</span><span class="sr-only"> ({{ __('reports.create.required_mark') }})</span>
                                </label>
                                <span id="title-byte-counter" class="text-xs text-slate-600 font-mono tabular-nums">
                                    {{ __('demo.create.byte_counter', ['used' => strlen((string) old('caseTitle', '')), 'max' => $maxTitleBytes]) }}
                                </span>
                            </div>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">edit_note</span>
                                </span>
                                <input type="text"
                                       id="title"
                                       name="caseTitle"
                                       value="{{ old('caseTitle') }}"
                                       required
                                       data-byte-limit="{{ $maxTitleBytes }}"
                                       data-byte-counter-target="title-byte-counter"
                                       aria-invalid="{{ $errors->has('caseTitle') ? 'true' : 'false' }}"
                                       aria-describedby="title-byte-hint"
                                       placeholder="{{ __('reports.create.case_title_placeholder') }}"
                                       class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border {{ $errors->has('caseTitle') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 transition-all duration-200">
                            </div>
                            <p id="title-byte-hint" class="mt-1 text-xs text-slate-500">
                                {{ __('demo.create.byte_hint', ['max' => $maxTitleBytes]) }}
                            </p>
                            @error('caseTitle')
                                <p class="mt-1 text-xs text-[#bb0112] font-medium" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="category" class="block text-sm font-semibold text-[#131b2e] mb-2">
                                    {{ __('reports.create.category_label') }} <span class="text-[#bb0112]" aria-hidden="true">*</span><span class="sr-only"> ({{ __('reports.create.required_mark') }})</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">category</span>
                                    </span>
                                    <select id="category"
                                            name="category"
                                            required
                                            aria-invalid="{{ $errors->has('category') ? 'true' : 'false' }}"
                                            class="w-full min-h-[44px] h-11 pl-11 pr-10 rounded-xl border {{ $errors->has('category') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 transition-all duration-200 appearance-none cursor-pointer">
                                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>{{ __('reports.create.category_placeholder') }}</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat }}" @selected(old('category') === $cat)>
                                                {{ __('reports.categories.' . $cat) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">expand_more</span>
                                    </span>
                                </div>
                                @error('category')
                                    <p class="mt-1.5 text-xs text-[#bb0112] font-medium" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="incident_date" class="block text-sm font-semibold text-[#131b2e] mb-2">
                                    {{ __('reports.create.event_date_label') }} <span class="text-[#bb0112]" aria-hidden="true">*</span><span class="sr-only"> ({{ __('reports.create.required_mark') }})</span>
                                </label>
                                <input type="date"
                                       id="incident_date"
                                       name="eventDate"
                                       value="{{ old('eventDate', date('Y-m-d')) }}"
                                       max="{{ date('Y-m-d') }}"
                                       required
                                       aria-invalid="{{ $errors->has('eventDate') ? 'true' : 'false' }}"
                                       class="w-full min-h-[44px] h-11 px-3.5 rounded-xl border {{ $errors->has('eventDate') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 transition-all duration-200">
                                @error('eventDate')
                                    <p class="mt-1.5 text-xs text-[#bb0112] font-medium" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <label for="incident_location" class="block text-sm font-semibold text-[#131b2e]">
                                    {{ __('reports.create.location_label') }} <span class="text-[#bb0112]" aria-hidden="true">*</span><span class="sr-only"> ({{ __('reports.create.required_mark') }})</span>
                                </label>
                                <span id="location-byte-counter" class="text-xs text-slate-600 font-mono tabular-nums">
                                    {{ __('demo.create.byte_counter', ['used' => strlen((string) old('location', '')), 'max' => $maxLocationBytes]) }}
                                </span>
                            </div>
                            <div class="relative" data-location-combobox>
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">location_on</span>
                                </span>
                                <input type="text"
                                       id="incident_location"
                                       name="location"
                                       value="{{ old('location') }}"
                                       required
                                       autocomplete="off"
                                       role="combobox"
                                       aria-autocomplete="list"
                                       aria-expanded="false"
                                       aria-controls="incident-location-listbox"
                                       aria-invalid="{{ $errors->has('location') ? 'true' : 'false' }}"
                                       aria-describedby="location-privacy-hint"
                                       data-byte-limit="{{ $maxLocationBytes }}"
                                       data-byte-counter-target="location-byte-counter"
                                       data-wilayah-url="{{ asset('data/wilayah-id.json') }}"
                                       data-msg-empty="{{ __('reports.create.location_no_match') }}"
                                       placeholder="{{ __('reports.create.location_placeholder') }}"
                                       class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border {{ $errors->has('location') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 transition-all duration-200">
                                <ul id="incident-location-listbox"
                                    role="listbox"
                                    aria-label="{{ __('reports.create.location_suggestions_aria') }}"
                                    class="hidden absolute left-0 right-0 top-full mt-1.5 z-40 bg-white border border-slate-200 rounded-xl shadow-xl max-h-64 overflow-y-auto py-1 divide-y divide-slate-100"></ul>
                            </div>
                            <p id="location-privacy-hint" class="mt-1.5 text-xs text-slate-600">
                                {{ __('reports.create.location_privacy_hint') }} {{ __('demo.create.byte_hint', ['max' => $maxLocationBytes]) }}
                            </p>
                            @error('location')
                                <p class="mt-1 text-xs text-[#bb0112] font-medium" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <!-- Section 03: Kronologi & Lampiran Simulasi -->
                <section class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 pb-5 mb-6 border-b border-slate-100">
                        <span class="w-9 h-9 rounded-xl bg-[#131b2e] text-white font-display font-bold text-sm flex items-center justify-center shrink-0">03</span>
                        <div>
                            <h2 class="font-display text-lg font-bold text-[#131b2e]">{{ __('reports.create.step_3_title') }}</h2>
                            <p class="text-xs text-slate-600 mt-0.5">{{ __('reports.create.step_3_desc') }}</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <label for="description" class="block text-sm font-semibold text-[#131b2e]">
                                    {{ __('reports.create.chronology_label') }} <span class="text-[#bb0112]" aria-hidden="true">*</span><span class="sr-only"> ({{ __('reports.create.required_mark') }})</span>
                                </label>
                                <span id="chronology-byte-counter" class="text-xs text-slate-600 font-mono tabular-nums">
                                    {{ __('demo.create.byte_counter', ['used' => strlen((string) old('chronology', '')), 'max' => $maxDescriptionBytes]) }}
                                </span>
                            </div>
                            <textarea id="description"
                                      name="chronology"
                                      rows="5"
                                      required
                                      data-byte-limit="{{ $maxDescriptionBytes }}"
                                      data-byte-counter-target="chronology-byte-counter"
                                      aria-invalid="{{ $errors->has('chronology') ? 'true' : 'false' }}"
                                      aria-describedby="chronology-byte-hint"
                                      placeholder="{{ __('reports.create.chronology_placeholder') }}"
                                      class="w-full p-4 rounded-xl border {{ $errors->has('chronology') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 transition-all duration-200 leading-relaxed">{{ old('chronology') }}</textarea>
                            <p id="chronology-byte-hint" class="mt-1 text-xs text-slate-500">
                                {{ __('demo.create.byte_hint', ['max' => $maxDescriptionBytes]) }}
                            </p>
                            @error('chronology')
                                <p class="mt-1 text-xs text-[#bb0112] font-medium" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="evidence" class="block text-sm font-semibold text-[#131b2e] mb-2">
                                {{ __('reports.create.evidence_label') }}
                            </label>
                            <label for="evidence"
                                   class="flex flex-col items-center justify-center w-full px-6 py-8 border-2 border-dashed {{ $errors->has('evidence') ? 'border-[#bb0112]/60 bg-red-50/40' : 'border-slate-300 bg-[#f8fafc]' }} rounded-xl hover:bg-slate-100/70 hover:border-[#131b2e]/50 cursor-pointer transition-all duration-200">
                                <span class="w-11 h-11 rounded-full bg-[#131b2e]/5 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center mb-3">
                                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">upload_file</span>
                                </span>
                                <span class="text-sm font-semibold text-[#131b2e] text-center">{{ __('reports.create.evidence_cta') }}</span>
                                <span id="evidence-filename"
                                      data-default-label="{{ __('demo.create.evidence_default') }}"
                                      data-selected-label="{{ __('reports.js.file_selected') }}"
                                      data-too-large-label="{{ __('reports.js.file_too_large') }}"
                                      class="text-xs text-slate-600 mt-1.5 text-center leading-relaxed break-all">
                                    {{ __('demo.create.evidence_default') }}
                                </span>
                                <input id="evidence"
                                       name="evidence"
                                       type="file"
                                       accept=".jpg,.jpeg,.png,.pdf"
                                       class="sr-only">
                            </label>
                            @error('evidence')
                                <p class="mt-1.5 text-xs text-[#bb0112] font-medium" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 pt-1">
                    <a href="{{ route('reports.index', $langQuery) }}"
                       class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-5 py-3 rounded-xl text-sm font-semibold text-[#131b2e] bg-white border border-slate-300 hover:border-[#131b2e] hover:bg-slate-50 shadow-2xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        {{ __('reports.create.cancel_button') }}
                    </a>

                    <button type="submit"
                            class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#9e010f] shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
                        <span>{{ __('demo.create.submit_button') }}</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right (4 cols): Demo Safeguards Sidebar -->
        <aside class="lg:col-span-4 lg:sticky lg:top-[96px] space-y-5">
            <div class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 space-y-5">
                <h2 class="font-display font-bold text-base text-[#131b2e] flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px] text-[#bb0112]" aria-hidden="true">verified_user</span>
                    <span>{{ __('demo.create.guide_title') }}</span>
                </h2>

                <div class="space-y-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
                    <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0]">
                        <p class="font-semibold text-[#131b2e] flex items-center gap-1.5 mb-1">
                            <span class="material-symbols-outlined text-[16px] text-[#131b2e]" aria-hidden="true">timer</span>
                            <span>{{ __('demo.create.guide_cookie_title') }}</span>
                        </p>
                        <p class="text-xs leading-relaxed">{{ __('demo.create.guide_cookie_body', ['max' => $maxCustomReports]) }}</p>
                    </div>

                    <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0]">
                        <p class="font-semibold text-[#131b2e] flex items-center gap-1.5 mb-1">
                            <span class="material-symbols-outlined text-[16px] text-emerald-700" aria-hidden="true">lock</span>
                            <span>{{ __('demo.create.guide_privacy_title') }}</span>
                        </p>
                        <p class="text-xs leading-relaxed">{{ __('demo.create.guide_privacy_body') }}</p>
                    </div>

                    <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0]">
                        <p class="font-semibold text-[#131b2e] flex items-center gap-1.5 mb-1">
                            <span class="material-symbols-outlined text-[16px] text-[#bb0112]" aria-hidden="true">attachment</span>
                            <span>{{ __('demo.create.guide_upload_title') }}</span>
                        </p>
                        <p class="text-xs leading-relaxed">{{ __('demo.create.guide_upload_body') }}</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection