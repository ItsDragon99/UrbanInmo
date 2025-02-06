@props(['active' => false, 'icon', 'href' => null, 'badge' => null])

@php
    $classes = \Illuminate\Support\Arr::toCssClasses([
        'flex w-full items-center gap-3 border-l-2 px-3 py-2 text-sm transition-colors',
        'border-brand-700 bg-white font-semibold text-stone-900 dark:border-brand-500 dark:bg-stone-900 dark:text-white' => $active,
        'border-transparent text-stone-600 hover:border-stone-300 hover:text-stone-900 dark:text-stone-400 dark:hover:border-stone-600 dark:hover:text-white' => ! $active,
    ]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>
@endif
        <x-ui.icon :name="$icon" @class(['size-[18px]', 'text-brand-700 dark:text-brand-400' => $active, 'text-stone-400' => ! $active]) />
        <span class="flex-1 text-left">{{ $slot }}</span>
        @if ($badge)
            <span class="text-xs tabular-nums text-stone-400">{{ $badge }}</span>
        @endif
@if ($href)
    </a>
@else
    </button>
@endif
