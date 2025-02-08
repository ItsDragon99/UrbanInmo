@props(['realEstate'])

<a href="{{ route('rental.show', $realEstate) }}" wire:navigate {{ $attributes->class('group block') }}>
    <div class="relative aspect-[4/3] overflow-hidden rounded-md bg-stone-200 dark:bg-stone-800">
        <img src="{{ $realEstate->coverUrl() }}" alt="{{ $realEstate->title }}" loading="lazy"
            class="size-full object-cover transition-opacity group-hover:opacity-90">
        <x-ui.status-badge :occupied="$realEstate->is_occupied" class="absolute left-2 top-2" />
    </div>

    <div class="mt-3 flex items-baseline justify-between gap-3">
        <h3 class="font-medium leading-snug decoration-brand-700 decoration-2 underline-offset-4 group-hover:underline">{{ $realEstate->title }}</h3>
        <p class="shrink-0 font-serif text-lg font-semibold">${{ number_format($realEstate->price) }}</p>
    </div>

    <p class="mt-0.5 text-sm text-stone-500 dark:text-stone-400">
        {{ $realEstate->type }} en {{ $realEstate->address->city }}, {{ $realEstate->address->state }}
    </p>

    <p class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-stone-600 dark:text-stone-300">
        <span>{{ $realEstate->rooms }} rec.</span>
        <span class="text-stone-300 dark:text-stone-700">/</span>
        <span>{{ $realEstate->bathrooms }} baños</span>
        <span class="text-stone-300 dark:text-stone-700">/</span>
        <span>{{ (int) $realEstate->size }} m²</span>
        @if ($realEstate->comments_count)
            <span class="ml-auto inline-flex items-center gap-1"><x-ui.star class="size-3.5" />{{ number_format($realEstate->comments_avg_rating, 1) }}</span>
        @endif
    </p>
</a>
