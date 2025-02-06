@props(['padding' => true])

<div {{ $attributes->class([
    'rounded-lg border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900',
    'p-5 sm:p-6' => $padding,
]) }}>
    @isset($header)
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            {{ $header }}
        </div>
    @endisset
    {{ $slot }}
</div>
