@extends('layouts.app')

@section('title', __('auth_pages.forgot.meta_title'))
@section('hide_global_alerts', '1')

@section('content')
@php
    $langQuery = app()->getLocale() === 'en' ? ['lang' => 'en'] : [];
    $homeHref = route('home', $langQuery);
@endphp

<div class="w-full min-h-[calc(100vh-72px)] lg:grid lg:grid-cols-12 bg-[#F8FAFC]">
    <!-- Mobile/Tablet Compact Navy Header -->
    <div class="lg:hidden bg-[#0B1320] text-white px-4 py-5 sm:px-6 border-b border-white/10">
        <div class="max-w-md mx-auto flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-[19px] text-[#F87171]">lock_reset</span>
            </span>
            <div class="min-w-0">
                <p class="font-display font-bold text-base leading-snug text-white">{{ __('auth_pages.forgot.panel_title') }}</p>
                <p class="text-xs text-slate-300 mt-0.5">{{ __('auth_pages.forgot.badge') }}</p>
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
                <span class="material-symbols-outlined text-[15px] text-[#F87171]" aria-hidden="true">lock_reset</span>
                <span>{{ __('auth_pages.forgot.badge') }}</span>
            </div>

            <h1 class="font-display text-3xl xl:text-[2.15rem] font-extrabold tracking-tight leading-tight text-white">
                {{ __('auth_pages.forgot.panel_title') }}
            </h1>
            <p class="mt-4 text-sm text-slate-200 leading-relaxed max-w-sm">
                {{ __('auth_pages.forgot.panel_subtitle') }}
            </p>

            <ul class="mt-8 space-y-4 text-xs text-slate-200">
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[18px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">schedule</span>
                    <span class="leading-relaxed">{{ __('auth_pages.forgot.assurance_1') }}</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[18px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">shield</span>
                    <span class="leading-relaxed">{{ __('auth_pages.forgot.assurance_2') }}</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[18px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">history</span>
                    <span class="leading-relaxed">{{ __('auth_pages.forgot.assurance_3') }}</span>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Right Form Column -->
    <section class="lg:col-span-7 bg-[#F8FAFC] flex items-center justify-center px-4 py-8 sm:px-6 sm:py-12 lg:px-10 xl:px-14">
        <div class="w-full max-w-md">
            @include('auth.partials.alerts', ['inlineFields' => ['email']])

            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 lg:p-10">
                <a href="{{ $homeHref }}"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-[#0F172A] rounded-lg px-1 py-1 -ml-1 mb-6 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626]">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span>{{ __('auth_pages.common.back_home') }}</span>
                </a>

                <div class="mb-7">
                    <h2 class="font-display text-2xl font-extrabold tracking-tight text-[#0F172A]">{{ __('auth_pages.forgot.heading') }}</h2>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">{{ __('auth_pages.forgot.subtitle') }}</p>
                </div>

                @if(session('demo_reset_link'))
                    <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                        <div class="flex items-center gap-2 font-semibold text-xs uppercase tracking-wider mb-1.5">
                            <span class="material-symbols-outlined text-[16px] text-amber-700" aria-hidden="true">developer_mode</span>
                            <span>{{ __('auth_pages.forgot.demo_title') }}</span>
                        </div>
                        <p class="text-xs text-amber-900 mb-2">{{ __('auth_pages.forgot.demo_body') }}</p>
                        <a href="{{ session('demo_reset_link') }}"
                           class="inline-flex items-center text-xs font-semibold text-[#B91C1C] hover:text-[#991B1B] underline underline-offset-2 break-all rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626]">
                            {{ session('demo_reset_link') }}
                        </a>
                    </div>
                @endif

                <form action="{{ Route::has('password.email') ? route('password.email', $langQuery) : url('/forgot-password') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#0F172A] mb-2">{{ __('auth_pages.forgot.email_label') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span>
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   autocomplete="email"
                                   aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                   placeholder="{{ __('auth_pages.forgot.email_placeholder') }}"
                                   class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border {{ $errors->has('email') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-red-600 focus:ring-red-600/15' }} bg-[#F8FAFC] text-sm text-[#0F172A] placeholder:text-slate-400 focus:bg-white focus:ring-2 outline-none transition-all duration-200">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-[#B91C1C]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#DC2626] hover:bg-[#B91C1C] shadow-xs active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2">
                        {{ __('auth_pages.forgot.submit') }}
                    </button>
                </form>

                <p class="mt-7 pt-6 border-t border-slate-100 text-center text-sm text-slate-600">
                    {{ __('auth_pages.forgot.remember_prompt') }}
                    <a href="{{ route('login', $langQuery) }}"
                       class="font-semibold text-[#B91C1C] hover:text-[#991B1B] rounded px-1 py-0.5 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626]">
                        {{ __('auth_pages.forgot.back_login') }}
                    </a>
                </p>
            </div>
        </div>
    </section>
</div>
@endsection