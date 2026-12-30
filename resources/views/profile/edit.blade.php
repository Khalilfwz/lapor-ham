@extends('layouts.app')

@section('title', __('profile.meta.title'))
@section('hide_global_alerts', '1')

@section('content')
@php
    $langQuery = app()->getLocale() === 'en' ? ['lang' => 'en'] : [];
    $account = $user ?? auth()->user();
    $nameParts = preg_split('/\s+/', trim((string) ($account->name ?? 'U'))) ?: ['U'];
    $initials = mb_strtoupper(mb_substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? mb_substr($nameParts[1], 0, 1) : ''));

    // Multi-form anti-empty-heading alerts across default + userDeletion bags
    $defaultInlineFields = ['name', 'email', 'phone', 'current_password', 'password'];
    $deletionInlineFields = ['current_password'];
    $unhandledErrors = [];

    if (isset($errors) && $errors->any()) {
        foreach ($errors->getBags() as $bagName => $bag) {
            $inline = $bagName === 'userDeletion' ? $deletionInlineFields : $defaultInlineFields;
            foreach ($bag->getMessages() as $field => $messages) {
                if (! in_array($field, $inline, true)) {
                    foreach ($messages as $message) {
                        $unhandledErrors[] = $message;
                    }
                }
            }
        }
    }

    $hasFlash = session('success') || session('status') || session('warning') || session('error');
    $hasUnhandledErrors = $unhandledErrors !== [];
@endphp

<!-- Editorial Navy Header Band -->
<section aria-labelledby="profile-page-title" class="w-full bg-[#0B1320] text-white border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
        <a href="{{ route('home', $langQuery) }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-300 hover:text-white rounded-lg px-1 py-1 -ml-1 mb-5 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>{{ __('profile.header.back_home') }}</span>
        </a>

        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold uppercase tracking-wider text-slate-200 mb-4">
                <span class="material-symbols-outlined text-[15px] text-[#F87171]" aria-hidden="true">manage_accounts</span>
                <span>{{ __('profile.header.badge') }}</span>
            </div>
            <h1 id="profile-page-title" class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                {{ __('profile.header.title') }}
            </h1>
            <p class="text-slate-300 mt-2.5 text-sm sm:text-base leading-relaxed">
                {{ __('profile.header.subtitle') }}
            </p>
        </div>
    </div>
</section>

<!-- 2-Column Editorial Layout -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- Left (4 cols): Sticky Account Summary Card -->
        <aside class="lg:col-span-4 lg:sticky lg:top-[96px]">
            <div class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 space-y-5">
                <div class="flex items-center gap-4">
                    <span class="w-14 h-14 rounded-2xl bg-[#131b2e] text-white font-display font-extrabold text-xl flex items-center justify-center shrink-0 shadow-xs" aria-hidden="true">
                        {{ $initials }}
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-display font-bold text-lg text-[#131b2e] truncate">{{ $account->name }}</h2>
                        <p class="text-xs text-slate-600 truncate mt-0.5">{{ $account->email }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 pt-4 border-t border-slate-100">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $account->role === 'admin' ? 'bg-red-50 border border-red-200 text-[#bb0112]' : 'bg-slate-100 border border-slate-200 text-[#131b2e]' }}">
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">{{ $account->role === 'admin' ? 'admin_panel_settings' : 'verified_user' }}</span>
                        <span>{{ $account->role === 'admin' ? __('profile.summary.role_admin') : __('profile.summary.role_citizen') }}</span>
                    </span>
                </div>

                @if($account->created_at)
                    <p class="text-xs text-slate-600 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-slate-400" aria-hidden="true">calendar_today</span>
                        <span>{{ __('profile.summary.member_since', ['date' => $account->created_at->translatedFormat('d M Y')]) }}</span>
                    </p>
                @endif

                <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-xs text-slate-600 leading-relaxed space-y-1">
                    <p class="font-semibold text-[#131b2e] flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-emerald-700" aria-hidden="true">shield</span>
                        <span>{{ __('profile.summary.security_title') }}</span>
                    </p>
                    <p>{{ __('profile.summary.security_body') }}</p>
                </div>
            </div>
        </aside>

        <!-- Right (8 cols): Flash/Unhandled Alerts + 3 Stacked Form Cards -->
        <div class="lg:col-span-8 space-y-6">

            @if($hasFlash || $hasUnhandledErrors)
                <div data-profile-alerts class="space-y-3">
                    @if(session('success'))
                        <div role="status" aria-live="polite" class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-950 shadow-xs">
                            <span class="material-symbols-outlined text-emerald-700 text-[20px] mt-0.5 shrink-0 leading-none" aria-hidden="true">check_circle</span>
                            <p class="text-xs sm:text-sm font-medium leading-relaxed">
                                <span class="sr-only">{{ __('home.alerts.success_label') }}: </span>{{ session('success') }}
                            </p>
                        </div>
                    @endif

                    @if(session('status'))
                        <div role="status" aria-live="polite" class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-950 shadow-xs">
                            <span class="material-symbols-outlined text-emerald-700 text-[20px] mt-0.5 shrink-0 leading-none" aria-hidden="true">check_circle</span>
                            <p class="text-xs sm:text-sm font-medium leading-relaxed">
                                <span class="sr-only">{{ __('home.alerts.status_label') }}: </span>{{ session('status') }}
                            </p>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div role="status" aria-live="polite" class="flex items-start gap-3 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 shadow-xs">
                            <span class="material-symbols-outlined text-amber-700 text-[20px] mt-0.5 shrink-0 leading-none" aria-hidden="true">warning</span>
                            <p class="text-xs sm:text-sm font-medium leading-relaxed">
                                <span class="sr-only">{{ __('home.alerts.warning_label') }}: </span>{{ session('warning') }}
                            </p>
                        </div>
                    @endif

                    @if(session('error'))
                        <div role="alert" aria-live="assertive" class="flex items-start gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-950 shadow-xs">
                            <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5 shrink-0 leading-none" aria-hidden="true">error</span>
                            <p class="text-xs sm:text-sm font-medium leading-relaxed">
                                <span class="sr-only">{{ __('home.alerts.error_label') }}: </span>{{ session('error') }}
                            </p>
                        </div>
                    @endif

                    @if($hasUnhandledErrors)
                        <div role="alert" aria-live="assertive" class="flex items-start gap-3 p-4 rounded-xl bg-red-50 border border-red-200 text-red-950 shadow-xs">
                            <span class="material-symbols-outlined text-[#bb0112] text-[20px] mt-0.5 shrink-0 leading-none" aria-hidden="true">error</span>
                            <div class="flex-1 text-xs sm:text-sm leading-relaxed">
                                <p class="font-semibold text-[#131b2e]">{{ __('home.alerts.validation_heading') }}</p>
                                <ul class="mt-1 list-disc list-inside space-y-0.5 text-red-800">
                                    @foreach($unhandledErrors as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Card 1: Profile Information -->
            <section aria-labelledby="profile-info-heading" class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 sm:p-8">
                <div class="flex items-start gap-3.5 pb-5 mb-6 border-b border-slate-100">
                    <span class="w-10 h-10 rounded-xl bg-[#131b2e]/5 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
                    </span>
                    <div>
                        <h2 id="profile-info-heading" class="font-display text-lg font-bold text-[#131b2e]">{{ __('profile.info.title') }}</h2>
                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5">{{ __('profile.info.subtitle') }}</p>
                    </div>
                </div>

                <form action="{{ route('profile.update', $langQuery) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-[#131b2e] mb-2">{{ __('profile.info.name_label') }}</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person</span>
                                </span>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       value="{{ old('name', $account->name) }}"
                                       required
                                       autocomplete="name"
                                       aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                       class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border {{ $errors->has('name') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] focus:bg-white focus:ring-2 outline-none transition-all duration-200">
                            </div>
                            @error('name')
                                <p class="mt-1.5 text-xs font-medium text-[#bb0112]" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-[#131b2e] mb-2">{{ __('profile.info.email_label') }}</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span>
                                </span>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', $account->email) }}"
                                       required
                                       autocomplete="email"
                                       aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                       class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border {{ $errors->has('email') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] focus:bg-white focus:ring-2 outline-none transition-all duration-200">
                            </div>
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-[#bb0112]" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-[#131b2e] mb-2">{{ __('profile.info.phone_label') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>
                            </span>
                            <input type="text"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone', $account->phone) }}"
                                   autocomplete="tel"
                                   aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                                   placeholder="{{ __('profile.info.phone_placeholder') }}"
                                   class="w-full min-h-[44px] h-11 pl-11 pr-4 rounded-xl border {{ $errors->has('phone') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:ring-2 outline-none transition-all duration-200">
                        </div>
                        @error('phone')
                            <p class="mt-1.5 text-xs font-medium text-[#bb0112]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                                class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#131b2e] border border-[#0f172a] hover:bg-[#1e293b] shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                            {{ __('profile.info.submit') }}
                        </button>
                    </div>
                </form>
            </section>

            <!-- Card 2: Update Password (PATCH matches routes/web.php) -->
            <section aria-labelledby="password-security-heading" class="bg-white border border-[#e2e8f0] rounded-2xl shadow-sm p-6 sm:p-8">
                <div class="flex items-start gap-3.5 pb-5 mb-6 border-b border-slate-100">
                    <span class="w-10 h-10 rounded-xl bg-[#131b2e]/5 border border-[#e2e8f0] text-[#131b2e] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
                    </span>
                    <div>
                        <h2 id="password-security-heading" class="font-display text-lg font-bold text-[#131b2e]">{{ __('profile.password.title') }}</h2>
                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5 leading-relaxed">{{ __('profile.password.subtitle') }}</p>
                    </div>
                </div>

                <form action="{{ route('profile.password', $langQuery) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="current_password" class="block text-sm font-semibold text-[#131b2e] mb-2">{{ __('profile.password.current_label') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
                            </span>
                            <input type="password"
                                   id="current_password"
                                   name="current_password"
                                   required
                                   autocomplete="current-password"
                                   aria-invalid="{{ $errors->has('current_password') ? 'true' : 'false' }}"
                                   placeholder="{{ __('profile.password.current_placeholder') }}"
                                   class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border {{ $errors->has('current_password') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:ring-2 outline-none transition-all duration-200">
                            <button type="button"
                                    data-password-toggle="current_password"
                                    data-label-show="{{ __('profile.password.show_current') }}"
                                    data-label-hide="{{ __('profile.password.hide_current') }}"
                                    aria-label="{{ __('profile.password.show_current') }}"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="mt-1.5 text-xs font-medium text-[#bb0112]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="new_password" class="block text-sm font-semibold text-[#131b2e] mb-2">{{ __('profile.password.new_label') }}</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">key</span>
                                </span>
                                <input type="password"
                                       id="new_password"
                                       name="password"
                                       required
                                       autocomplete="new-password"
                                       aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                       placeholder="{{ __('profile.password.new_placeholder') }}"
                                       class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border {{ $errors->has('password') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-slate-300 focus:border-[#131b2e] focus:ring-[#131b2e]/15' }} bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:ring-2 outline-none transition-all duration-200">
                                <button type="button"
                                        data-password-toggle="new_password"
                                        data-label-show="{{ __('profile.password.show_new') }}"
                                        data-label-hide="{{ __('profile.password.hide_new') }}"
                                        aria-label="{{ __('profile.password.show_new') }}"
                                        aria-pressed="false"
                                        class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-[#bb0112]" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="new_password_confirmation" class="block text-sm font-semibold text-[#131b2e] mb-2">{{ __('profile.password.confirm_label') }}</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">key</span>
                                </span>
                                <input type="password"
                                       id="new_password_confirmation"
                                       name="password_confirmation"
                                       required
                                       autocomplete="new-password"
                                       placeholder="{{ __('profile.password.confirm_placeholder') }}"
                                       class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border border-slate-300 bg-[#f8fafc] text-sm text-[#131b2e] placeholder:text-slate-400 focus:bg-white focus:border-[#131b2e] focus:ring-2 focus:ring-[#131b2e]/15 outline-none transition-all duration-200">
                                <button type="button"
                                        data-password-toggle="new_password_confirmation"
                                        data-label-show="{{ __('profile.password.show_confirm') }}"
                                        data-label-hide="{{ __('profile.password.hide_confirm') }}"
                                        aria-label="{{ __('profile.password.show_confirm') }}"
                                        aria-pressed="false"
                                        class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#131b2e] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                                class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#131b2e] border border-[#0f172a] hover:bg-[#1e293b] shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                            {{ __('profile.password.submit') }}
                        </button>
                    </div>
                </form>
            </section>

            <!-- Card 3: Danger Zone (Delete Account) -->
            <section aria-labelledby="danger-zone-heading" class="bg-red-50/40 border border-red-200 rounded-2xl shadow-sm p-6 sm:p-8">
                <div class="flex items-start gap-3.5 pb-5 mb-6 border-b border-red-200/70">
                    <span class="w-10 h-10 rounded-xl bg-red-100 border border-red-200 text-[#bb0112] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">delete_forever</span>
                    </span>
                    <div>
                        <h2 id="danger-zone-heading" class="font-display text-lg font-bold text-[#bb0112]">{{ __('profile.danger.title') }}</h2>
                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5 leading-relaxed">{{ __('profile.danger.subtitle') }}</p>
                    </div>
                </div>

                <form action="{{ route('profile.destroy', $langQuery) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('DELETE')

                    <div>
                        <label for="delete_password" class="block text-sm font-semibold text-[#131b2e] mb-2">
                            {{ __('profile.danger.password_label') }}
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">lock</span>
                            </span>
                            <input type="password"
                                   id="delete_password"
                                   name="current_password"
                                   required
                                   autocomplete="current-password"
                                   aria-invalid="{{ $errors->userDeletion->has('current_password') ? 'true' : 'false' }}"
                                   placeholder="{{ __('profile.danger.password_placeholder') }}"
                                   class="w-full min-h-[44px] h-11 pl-11 pr-12 rounded-xl border {{ $errors->userDeletion->has('current_password') ? 'border-[#bb0112] focus:border-[#bb0112] focus:ring-[#bb0112]/15' : 'border-red-200 focus:border-[#bb0112] focus:ring-[#bb0112]/15' }} bg-white text-sm text-[#131b2e] placeholder:text-slate-400 focus:ring-2 outline-none transition-all duration-200">
                            <button type="button"
                                    data-password-toggle="delete_password"
                                    data-label-show="{{ __('profile.danger.show_password') }}"
                                    data-label-hide="{{ __('profile.danger.hide_password') }}"
                                    aria-label="{{ __('profile.danger.show_password') }}"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 min-w-[44px] flex items-center justify-center rounded-r-xl text-slate-500 hover:text-[#bb0112] transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112]">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        @error('current_password', 'userDeletion')
                            <p class="mt-1.5 text-xs font-medium text-[#bb0112]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
                        <label class="inline-flex items-start gap-2.5 text-xs sm:text-sm font-medium text-red-900 cursor-pointer select-none min-h-[44px]">
                            <input type="checkbox" required class="w-4 h-4 mt-0.5 rounded border-red-300 text-[#bb0112] focus:ring-[#bb0112] shrink-0">
                            <span>{{ __('profile.danger.confirm_checkbox') }}</span>
                        </label>

                        <button type="submit"
                                class="w-full sm:w-auto shrink-0 min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold tracking-tight text-white bg-[#bb0112] border border-[#99010f] hover:bg-[#9e010f] shadow-sm active:scale-[0.98] transition-all duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#bb0112] focus-visible:ring-offset-2">
                            {{ __('profile.danger.submit') }}
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection