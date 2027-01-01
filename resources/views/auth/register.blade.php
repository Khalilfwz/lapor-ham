@extends('layouts.app')

@section('title', __('auth_pages.register.meta_title'))
@section('hide_global_alerts', '1')

@section('content')
@php
    $langQuery = app()->getLocale() === 'en' ? ['lang' => 'en'] : [];
    $homeHref = route('home', $langQuery);
@endphp

<div class="w-full min-h-[calc(100vh-72px)] lg:grid lg:grid-cols-12 bg-[#F8FAFC]">
    <!-- Mobile/Tablet Compact Navy Header -->
    <div class="lg:hidden bg-[#0B1320] text-white px-4 py-5 sm:px-6 border-b border-white/10">
        <div class="max-w-lg mx-auto flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-[19px] text-[#F87171]">how_to_reg</span>
            </span>
            <div class="min-w-0">
                <p class="font-display font-bold text-base leading-snug text-white">{{ __('auth_pages.register.panel_title') }}</p>
                <p class="text-xs text-slate-300 mt-0.5">{{ __('auth_pages.register.badge') }}</p>
            </div>
        </div>
    </div>

    <!-- Desktop Full-Height Editorial Visual Column -->
    <aside class="hidden lg:block lg:col-span-5 relative overflow-clip bg-[#0B1320] text-white">
        <img src="{{ asset('images/hero-senja.webp') }}"
             alt="{{ __('auth_pages.common.panel_image_alt') }}"
             decoding="async"
             class="absolute inset-0 h-full w-full object-cover object-right">
        <div class="absolute inset-0 bg-linear-to-br from-[#0B1320]/95 via-[#0B1320]/82 to-[#0B1320]/50 pointer-events-none" aria-hidden="true"></div>

        <div class="relative z-10 lg:sticky lg:top-[72px] lg:min-h-[calc(100vh-72px)] flex flex-col justify-center p-10 xl:p-12">
            <div class="inline-flex self-start items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold tracking-wider uppercase text-slate-200 mb-6">
                <span class="material-symbols-outlined text-[15px] text-[#F87171]" aria-hidden="true">how_to_reg</span>
                <span>{{ __('auth_pages.register.badge') }}</span>
            </div>

            <h1 class="font-display text-3xl xl:text-[2.15rem] font-extrabold tracking-tight leading-tight text-white">
                {{ __('auth_pages.register.panel_title') }}
            </h1>
            <p class="mt-4 text-sm text-slate-200 leading-relaxed max-w-sm">
                {{ __('auth_pages.register.panel_subtitle') }}
            </p>

            <ul class="mt-8 space-y-4 text-xs text-slate-200">
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[18px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">gavel</span>
                    <span class="leading-relaxed">{{ __('auth_pages.register.assurance_1') }}</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[18px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">password</span>
                    <span class="leading-relaxed">{{ __('auth_pages.register.assurance_2') }}</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[18px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">verified_user</span>
                    <span class="leading-relaxed">{{ __('auth_pages.register.assurance_3') }}</span>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Right Form Column -->
    <section class="lg:col-span-7 bg-[#F8FAFC] flex items-center justify-center px-4 py-8 sm:px-6 sm:py-12 lg:px-10 xl:px-14">
        <div class="w-full max-w-lg">
            @include('auth.partials.alerts', ['inlineFields' => ['name', 'email', 'password']])

            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 lg:p-10">
                <a href="{{ $homeHref }}"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-[#0F172A] rounded-lg px-1 py-1 -ml-1 mb-6 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626]">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span>{{ __('auth_pages.common.back_home') }}</span>
                </a>

                <div class="mb-7">
                    <h2 class="font-display text-2xl font-extrabold tracking-tight text-[#0F172A]">{{ __('auth_pages.register.heading') }}</h2>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">{{ __('auth_pages.register.subtitle') }}</p>
                </div>

                <form action="{{ route('register.post', $langQuery) }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-semibold text-[#0F172A] mb-2">{{ __('auth_pages.register.name_label') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
                            </span>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   autofocus
                                   autocomplete="name"
                                   aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                   placeholder="{{ __('auth_pages.register.name_placeholder') }}"
                                   class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border {{ $errors->has('name') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-red-600 focus:ring-red-600/15' }} bg-[#F8FAFC] text-sm text-[#0F172A] placeholder:text-slate-400 focus:bg-white focus:ring-2 outline-none transition-all duration-200">
                        </div>
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-[#B91C1C]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#0F172A] mb-2">{{ __('auth_pages.register.email_label') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span>
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="email"
                                   aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                   placeholder="{{ __('auth_pages.register.email_placeholder') }}"
                                   class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border {{ $errors->has('email') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-red-600 focus:ring-red-600/15' }} bg-[#F8FAFC] text-sm text-[#0F172A] placeholder:text-slate-400 focus:bg-white focus:ring-2 outline-none transition-all duration-200">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-[#B91C1C]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#0F172A] mb-2">{{ __('auth_pages.register.password_label') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
                            </span>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   required
                                   autocomplete="new-password"
                                   aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                   placeholder="{{ __('auth_pages.register.password_placeholder') }}"
                                   class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border {{ $errors->has('password') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-red-600 focus:ring-red-600/15' }} bg-[#F8FAFC] text-sm text-[#0F172A] placeholder:text-slate-400 focus:bg-white focus:ring-2 outline-none transition-all duration-200">
                            <button type="button"
                                    data-password-toggle="password"
                                    data-label-show="{{ __('auth_pages.common.show_password') }}"
                                    data-label-hide="{{ __('auth_pages.common.hide_password') }}"
                                    aria-label="{{ __('auth_pages.common.show_password') }}"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#0F172A] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626]">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-[#B91C1C]" role="alert">{{ $message }}</p>
                        @enderror

                        <!-- Password Strength Progress & Live Criteria Card (IDs preserved for Vite JS) -->
                        <div class="mt-3 rounded-xl bg-slate-50/90 border border-slate-200/80 p-3.5 space-y-2.5">
                            <div>
                                <div class="h-1.5 w-full bg-slate-200 rounded-full overflow-hidden">
                                    <div id="password-progress-bar"
                                         class="h-full w-0 bg-[#bb0112] rounded-full transition-all duration-300 ease-out"></div>
                                </div>
                                <div class="mt-1.5 flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-600">
                                        {{ __('auth_pages.password_rules.heading') }}
                                    </span>
                                    <span id="password-char-counter"
                                          data-counter-unit="{{ __('auth_pages.password_rules.counter_unit') }}"
                                          class="text-[11px] font-medium text-slate-500 tabular-nums transition-colors">
                                        0 / 8 {{ __('auth_pages.password_rules.counter_unit') }}
                                    </span>
                                </div>
                            </div>

                            <ul class="space-y-1.5 text-xs pt-1 border-t border-slate-200/70" aria-live="polite">
                                <li id="rule-length" class="flex items-start gap-2 text-slate-500 transition-colors">
                                    <span class="rule-icon material-symbols-outlined text-[16px] leading-none text-slate-400 shrink-0 mt-0.5 transition-colors" aria-hidden="true">radio_button_unchecked</span>
                                    <span class="rule-text leading-snug">{{ __('auth_pages.password_rules.min_length') }}</span>
                                </li>
                                <li id="rule-case" class="flex items-start gap-2 text-slate-500 transition-colors">
                                    <span class="rule-icon material-symbols-outlined text-[16px] leading-none text-slate-400 shrink-0 mt-0.5 transition-colors" aria-hidden="true">radio_button_unchecked</span>
                                    <span class="rule-text leading-snug">{{ __('auth_pages.password_rules.mixed_case') }}</span>
                                </li>
                                <li id="rule-number" class="flex items-start gap-2 text-slate-500 transition-colors">
                                    <span class="rule-icon material-symbols-outlined text-[16px] leading-none text-slate-400 shrink-0 mt-0.5 transition-colors" aria-hidden="true">radio_button_unchecked</span>
                                    <span class="rule-text leading-snug">{{ __('auth_pages.password_rules.numbers') }}</span>
                                </li>
                                <li id="rule-match" class="flex items-start gap-2 text-slate-500 transition-colors">
                                    <span class="rule-icon material-symbols-outlined text-[16px] leading-none text-slate-400 shrink-0 mt-0.5 transition-colors" aria-hidden="true">radio_button_unchecked</span>
                                    <span class="rule-text leading-snug">{{ __('auth_pages.password_rules.match') }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-[#0F172A] mb-2">{{ __('auth_pages.register.password_confirm_label') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
                            </span>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   required
                                   autocomplete="new-password"
                                   placeholder="{{ __('auth_pages.register.password_confirm_placeholder') }}"
                                   class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border border-slate-300 bg-[#F8FAFC] text-sm text-[#0F172A] placeholder:text-slate-400 focus:bg-white focus:border-red-600 focus:ring-2 focus:ring-red-600/15 outline-none transition-all duration-200">
                            <button type="button"
                                    data-password-toggle="password_confirmation"
                                    data-label-show="{{ __('auth_pages.common.show_password_confirm') }}"
                                    data-label-hide="{{ __('auth_pages.common.hide_password_confirm') }}"
                                    aria-label="{{ __('auth_pages.common.show_password_confirm') }}"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#0F172A] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626]">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#DC2626] hover:bg-[#B91C1C] shadow-xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                        {{ __('auth_pages.register.submit') }}
                    </button>
                </form>

                <p class="mt-7 pt-6 border-t border-slate-100 text-center text-sm text-slate-600">
                    {{ __('auth_pages.register.has_account') }}
                    <a href="{{ route('login', $langQuery) }}"
                       class="font-semibold text-[#B91C1C] hover:text-[#991B1B] rounded px-1 py-0.5 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626]">
                        {{ __('auth_pages.register.login_link') }}
                    </a>
                </p>
            </div>
        </div>
    </section>
</div>
@endsection