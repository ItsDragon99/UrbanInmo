@props(['label', 'value', 'hint' => null])

<div {{ $attributes->class('border-l-2 border-brand-700 pl-4 dark:border-brand-500') }}>
    <p class="text-sm text-stone-500 dark:text-stone-400">{{ $label }}</p>
    <p class="mt-1 font-serif text-3xl font-semibold">{{ $value }}</p>
    @if ($hint)
        <p class="mt-0.5 text-xs text-stone-500 dark:text-stone-400">{{ $hint }}</p>
    @endif
</div>
