@php
    $inlineFields = isset($inlineFields) && is_array($inlineFields) ? $inlineFields : [];
    $unhandledErrors = [];

    if (isset($errors) && $errors->any()) {
        foreach ($errors->getBag('default')->getMessages() as $field => $messages) {
            if (! in_array($field, $inlineFields, true)) {
                foreach ($messages as $message) {
                    $unhandledErrors[] = $message;
                }
            }
        }
    }

    $hasFlash = session('success') || session('status') || session('warning') || session('error');
    $hasUnhandledErrors = $unhandledErrors !== [];
@endphp

@if($hasFlash || $hasUnhandledErrors)
    <div data-auth-alerts class="mb-5 space-y-3">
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