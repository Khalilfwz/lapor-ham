@extends('layouts.app')

@section('title', __('admin.mfa.title'))
@section('hide_global_alerts', '1')

@section('content')
@php
    $langQuery = app()->getLocale() === 'en' ? ['lang' => 'en'] : [];
    $persistentOtp = session('admin_mfa_code') ?? ($otpCode ?? null);
    $verifyAction = Route::has('admin.mfa.verify')
        ? route('admin.mfa.verify', $langQuery)
        : url('/admin/mfa' . ($langQuery !== [] ? '?' . http_build_query($langQuery) : ''));
@endphp

<div class="min-h-[calc(100vh-72px)] py-10 sm:py-14 px-4 sm:px-6 flex items-center">
    <div class="w-full max-w-5xl mx-auto bg-white border border-[#E2E8F0] rounded-2xl shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Editorial Navy Panel -->
        <aside class="lg:col-span-5 bg-[#0B1320] text-white p-8 sm:p-10 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold tracking-wider uppercase text-slate-200 mb-6">
                    <span class="material-symbols-outlined text-[15px] text-[#F87171]" aria-hidden="true">security</span>
                    <span>{{ __('admin.mfa.badge') }}</span>
                </div>

                <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug text-white">
                    {{ __('admin.mfa.hero_title') }}
                    <span class="block text-[#F87171]">{{ __('admin.mfa.hero_accent') }}</span>
                </h1>

                <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                    {{ __('admin.mfa.hero_desc') }}
                </p>

                <ul class="mt-8 space-y-4 text-xs sm:text-sm text-slate-300">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[19px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">timer</span>
                        <span class="leading-relaxed">{{ __('admin.mfa.rule_expiry') }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[19px] text-[#F87171] shrink-0 mt-0.5" aria-hidden="true">history</span>
                        <span class="leading-relaxed">{{ __('admin.mfa.rule_audit') }}</span>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Right Form Panel -->
        <div class="lg:col-span-7 p-7 sm:p-10 lg:p-12 flex flex-col justify-center space-y-6">
            <div>
                <h2 class="font-display text-2xl font-bold text-[#131b2e]">{{ __('admin.mfa.form_heading') }}</h2>
                <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                    {{ __('admin.mfa.form_subtitle', ['email' => auth()->user()->email]) }}
                </p>
            </div>

            @include('auth.partials.alerts', ['inlineFields' => ['otp']])

            @if($persistentOtp)
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-300/80 shadow-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-lg bg-[#0B1320] text-amber-300 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">developer_mode</span>
                            </span>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-[#131b2e]">
                                    {{ __('admin.mfa.sim_badge') }}
                                </p>
                                <p class="text-xs text-amber-900 mt-0.5 leading-relaxed">
                                    {{ __('admin.mfa.sim_desc') }}
                                </p>
                            </div>
                        </div>

                        <span class="self-start sm:self-center px-3.5 py-1.5 rounded-lg bg-[#0B1320] text-white font-mono text-base font-bold tracking-[0.25em] select-all shadow-xs tabular-nums shrink-0">
                            {{ $persistentOtp }}
                        </span>
                    </div>
                </div>
            @endif

            <form action="{{ $verifyAction }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="otp" class="block text-sm font-semibold text-[#131b2e] mb-2">
                        {{ __('admin.mfa.otp_label') }}
                    </label>
                    <input type="text"
                           id="otp"
                           name="otp"
                           value="{{ old('otp') }}"
                           required
                           autofocus
                           inputmode="numeric"
                           pattern="[0-9]{6}"
                           maxlength="6"
                           autocomplete="one-time-code"
                           aria-invalid="{{ $errors->has('otp') ? 'true' : 'false' }}"
                           placeholder="{{ __('admin.mfa.otp_placeholder') }}"
                           class="w-full min-h-[48px] h-12 px-4 rounded-xl border {{ $errors->has('otp') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] font-mono text-lg font-bold tracking-[0.45em] text-center text-[#131b2e] placeholder:text-slate-400 placeholder:tracking-[0.45em] focus:bg-white focus:ring-2 outline-none transition-all duration-200 tabular-nums">
                    @error('otp')
                        <p class="mt-1.5 text-xs font-medium text-[#bb0112]" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#9e010f] shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                    {{ __('admin.mfa.submit') }}
                </button>
            </form>

            <div class="pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                @if(Route::has('admin.mfa.resend'))
                    <form action="{{ route('admin.mfa.resend', $langQuery) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="min-h-[44px] inline-flex items-center px-2 py-1.5 rounded-lg text-xs sm:text-sm font-semibold text-[#131b2e] hover:text-[#bb0112] hover:underline underline-offset-4 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                            {{ __('admin.mfa.resend') }}
                        </button>
                    </form>
                @endif

                <form action="{{ route('logout', $langQuery) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="min-h-[44px] inline-flex items-center px-2 py-1.5 rounded-lg text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#bb0112] hover:underline underline-offset-4 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                        {{ __('admin.mfa.logout') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection