@extends('layouts.app')

@section('title', __('demo.login.meta_title'))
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
                <span class="material-symbols-outlined text-[19px] text-[#F87171]">verified_user</span>
            </span>
            <div class="min-w-0">
                <p class="font-display font-bold text-base leading-snug text-white">{{ __('demo.login.panel_title') }}</p>
                <p class="text-xs text-slate-300 mt-0.5">{{ __('demo.login.badge') }}</p>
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
                <span class="material-symbols-outlined text-[15px] text-[#F87171]" aria-hidden="true">verified_user</span>
                <span>{{ __('demo.login.badge') }}</span>
            </div>

            <h1 class="font-display text-3xl xl:text-[2.15rem] font-extrabold tracking-tight leading-tight text-white">
                {{ __('demo.login.panel_title') }}
            </h1>
            <p class="mt-4 text-sm text-slate-200 leading-relaxed max-w-sm">
                {{ __('demo.login.panel_subtitle') }}
            </p>

            <ul class="mt-8 space-y-4 text-xs text-slate-200">
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[18px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">timer</span>
                    <span class="leading-relaxed">{{ __('demo.login.assurance_1') }}</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[18px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">lock</span>
                    <span class="leading-relaxed">{{ __('demo.login.assurance_2') }}</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-[18px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">shield</span>
                    <span class="leading-relaxed">{{ __('demo.login.assurance_3') }}</span>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Right Column (Velvet Grill Style Disclaimer + 1-Click Demo Button) -->
    <section class="lg:col-span-7 bg-[#F8FAFC] flex items-center justify-center px-4 py-8 sm:px-6 sm:py-12 lg:px-10 xl:px-14">
        <div class="w-full max-w-md space-y-5">
            @include('auth.partials.alerts', ['inlineFields' => []])

            <div role="note" class="rounded-xl bg-slate-100 border border-slate-300/90 px-4 py-3.5 text-slate-700">
                <p class="text-xs font-bold text-[#0F172A] mb-1">
                    {{ __('demo.common.demo_disclaimer_title') }}
                </p>
                <p class="text-xs leading-relaxed text-slate-700">
                    {{ __('demo.common.demo_disclaimer_body') }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 lg:p-10">
                <a href="{{ $homeHref }}"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-[#0F172A] rounded-lg px-1 py-1 -ml-1 mb-6 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626]">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span>{{ __('auth_pages.common.back_home') }}</span>
                </a>

                <div class="mb-7">
                    <h2 class="font-display text-2xl font-extrabold tracking-tight text-[#0F172A]">
                        {{ __('demo.login.heading') }}
                    </h2>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                        {{ __('demo.login.subtitle') }}
                    </p>
                </div>

                <form action="{{ route('login.post', $langQuery) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full min-h-[48px] px-6 py-3 rounded-xl bg-[#bb0112] hover:bg-[#99000e] text-white text-sm font-semibold tracking-tight shadow-xs active:scale-[0.98] inline-flex items-center justify-center gap-2 transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                        <span class="material-symbols-outlined text-[19px]" aria-hidden="true">person</span>
                        <span>{{ __('demo.login.submit') }}</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 space-y-2 text-xs text-slate-600 leading-relaxed">
                    <p>{{ __('demo.login.reset_disabled') }}</p>
                    <p>{{ __('demo.login.register_disabled') }}</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection