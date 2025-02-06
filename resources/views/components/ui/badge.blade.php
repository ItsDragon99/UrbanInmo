@props(['color' => 'stone', 'icon' => null])

<span {{ $attributes->class([
    'inline-flex items-center gap-1 rounded px-2 py-0.5 text-xs font-medium',
    'bg-stone-100 text-stone-700 dark:bg-stone-800 dark:text-stone-300' => $color === 'stone',
    'bg-brand-100 text-brand-800 dark:bg-brand-900 dark:text-brand-200' => $color === 'brand',
    'bg-clay-100 text-clay-800 dark:bg-clay-900 dark:text-clay-200' => $color === 'clay',
    'bg-stone-900 text-white dark:bg-white dark:text-stone-900' => $color === 'ink',
    'bg-white/90 text-stone-800 dark:bg-stone-900/90 dark:text-stone-200' => $color === 'overlay',
]) }}>
    @if ($icon)<x-ui.icon :name="$icon" class="size-3.5" />@endif
    {{ $slot }}
</span>
