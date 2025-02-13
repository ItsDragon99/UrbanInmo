@props(['submit'])

<div {{ $attributes->merge(['class' => 'grid gap-4 md:grid-cols-3 md:gap-8']) }}>
    <x-section-title>
        <x-slot name="title">{{ $title }}</x-slot>
        <x-slot name="description">{{ $description }}</x-slot>
    </x-section-title>

    <form wire:submit="{{ $submit }}" class="overflow-hidden rounded-lg border border-stone-200 bg-white md:col-span-2 dark:border-stone-800 dark:bg-stone-900">
        <div class="grid grid-cols-6 gap-5 p-5 sm:p-6">
            {{ $form }}
        </div>

        @if (isset($actions))
            <div class="flex items-center justify-end gap-3 border-t border-stone-200 bg-sand-50 px-5 py-3 sm:px-6 dark:border-stone-800 dark:bg-stone-900">
                {{ $actions }}
            </div>
        @endif
    </form>
</div>
