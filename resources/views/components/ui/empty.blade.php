@props(['title', 'icon' => 'photo'])

<div {{ $attributes->class('rounded-lg border border-dashed border-stone-300 px-6 py-10 text-center dark:border-stone-700') }}>
    <x-ui.icon :name="$icon" class="mx-auto size-6 text-stone-400" />
    <p class="mt-2 font-medium">{{ $title }}</p>
    @if ($slot->isNotEmpty())
        <div class="mt-1 text-sm text-stone-500 dark:text-stone-400">{{ $slot }}</div>
    @endif
</div>
