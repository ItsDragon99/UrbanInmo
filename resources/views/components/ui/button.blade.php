@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'icon' => null])

@php
    $classes = \Illuminate\Support\Arr::toCssClasses([
        'inline-flex items-center justify-center gap-2 rounded-md font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 dark:focus-visible:ring-offset-stone-900',
        'px-2.5 py-1.5 text-xs' => $size === 'sm',
        'px-3.5 py-2 text-sm' => $size === 'md',
        'px-5 py-2.5 text-base' => $size === 'lg',
        'bg-brand-700 text-white hover:bg-brand-800 focus-visible:ring-brand-600 dark:bg-brand-600 dark:hover:bg-brand-500' => $variant === 'primary',
        'border border-stone-300 bg-white text-stone-800 hover:border-stone-400 hover:bg-sand-50 focus-visible:ring-brand-600 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-200 dark:hover:bg-stone-800' => $variant === 'secondary',
        'bg-clay-700 text-white hover:bg-clay-800 focus-visible:ring-clay-600' => $variant === 'danger',
        'bg-[#25d366] text-stone-950 hover:bg-[#1fbd5a] focus-visible:ring-brand-600' => $variant === 'whatsapp',
        'text-stone-600 hover:bg-stone-200/60 hover:text-stone-900 focus-visible:ring-brand-600 dark:text-stone-400 dark:hover:bg-stone-800 dark:hover:text-white' => $variant === 'ghost',
        'text-clay-700 hover:bg-clay-50 focus-visible:ring-clay-600 dark:text-clay-400 dark:hover:bg-clay-950' => $variant === 'ghost-danger',
    ]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)<x-ui.icon :name="$icon" class="size-4" />@endif
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>
        @if ($icon)<x-ui.icon :name="$icon" class="size-4" />@endif
        {{ $slot }}
    </button>
@endif
