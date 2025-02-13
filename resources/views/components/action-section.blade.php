<div {{ $attributes->merge(['class' => 'grid gap-4 md:grid-cols-3 md:gap-8']) }}>
    <x-section-title>
        <x-slot name="title">{{ $title }}</x-slot>
        <x-slot name="description">{{ $description }}</x-slot>
    </x-section-title>

    <div class="rounded-lg border border-stone-200 bg-white p-5 text-sm sm:p-6 md:col-span-2 dark:border-stone-800 dark:bg-stone-900">
        {{ $content }}
    </div>
</div>
