@props([
    'variant' => 'amber',
    'icon' => 'info',
    'eyebrow' => 'USMCEE Pre-registration Update',
    'badge' => 'Information',
    'title' => 'Information! USMCEE Pre-registration Update',
    'message' => null,
])

@php
    $variants = [
        'amber' => [
            'card' => 'prereg-info-card--amber border-amber-200 bg-gradient-to-br from-amber-50/90 via-white to-orange-50/40',
            'accent' => 'from-amber-400 via-orange-400 to-amber-300',
            'iconBox' => 'prereg-info-icon bg-amber-100 text-amber-600 border-amber-200',
            'eyebrow' => 'text-amber-600',
            'badge' => 'prereg-info-badge bg-amber-100 text-amber-800 border-amber-200',
            'panel' => 'prereg-info-panel bg-white/90 border-amber-200/80',
        ],
        'rose' => [
            'card' => 'prereg-info-card--rose border-rose-200 bg-gradient-to-br from-rose-50/90 via-white to-red-50/40',
            'accent' => 'from-rose-500 via-red-400 to-rose-300',
            'iconBox' => 'prereg-info-icon bg-rose-100 text-rose-600 border-rose-200',
            'eyebrow' => 'text-rose-600',
            'badge' => 'prereg-info-badge bg-rose-100 text-rose-800 border-rose-200',
            'panel' => 'prereg-info-panel bg-white/90 border-rose-200/80',
        ],
        'sky' => [
            'card' => 'prereg-info-card--sky border-sky-200 bg-gradient-to-br from-sky-50/90 via-white to-blue-50/40',
            'accent' => 'from-sky-500 via-blue-400 to-sky-300',
            'iconBox' => 'prereg-info-icon bg-sky-100 text-sky-600 border-sky-200',
            'eyebrow' => 'text-sky-600',
            'badge' => 'prereg-info-badge bg-sky-100 text-sky-800 border-sky-200',
            'panel' => 'prereg-info-panel bg-white/90 border-sky-200/80',
        ],
    ];

    $styles = $variants[$variant] ?? $variants['amber'];
@endphp

<div {{ $attributes->merge(['class' => 'prereg-info-card relative overflow-hidden border shadow-sm rounded-2xl mb-4 ' . $styles['card']]) }}>
    <div class="h-1.5 w-full bg-gradient-to-r {{ $styles['accent'] }}"></div>

    <div class="relative p-5 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
            <div class="flex items-center justify-center border shadow-xs shrink-0 size-12 rounded-2xl {{ $styles['iconBox'] }}">
                <i data-lucide="{{ $icon }}" class="size-6"></i>
            </div>

            <div class="min-w-0 grow">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                    <p class="prereg-info-eyebrow text-[11px] font-bold tracking-[0.18em] uppercase {{ $styles['eyebrow'] }}">
                        {{ $eyebrow }}
                    </p>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold border rounded-full {{ $styles['badge'] }}">
                        <span class="size-1.5 rounded-full bg-current"></span>
                        {{ $badge }}
                    </span>
                </div>

                <h5 class="prereg-info-title text-base font-bold tracking-tight sm:text-lg text-slate-800">
                    {{ $title }}
                </h5>

                @if ($message)
                    <p class="prereg-info-message mt-2 text-sm font-medium leading-6 sm:text-[15px] text-slate-700">
                        {{ $message }}
                    </p>
                @endif

                @if (trim((string) $slot) !== '')
                    <div class="mt-4 p-4 border rounded-xl {{ $styles['panel'] }}">
                        {{ $slot }}
                    </div>
                @endif

                @isset($actions)
                    <div class="flex flex-wrap items-center gap-2.5 mt-4">
                        {{ $actions }}
                    </div>
                @endisset
            </div>
        </div>
    </div>
</div>
