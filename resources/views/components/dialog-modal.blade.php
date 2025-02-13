@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>
    <div class="px-6 py-4">
        <div class="font-serif text-lg font-semibold">
            {{ $title }}
        </div>

        <div class="mt-4 text-sm text-stone-600 dark:text-stone-400">
            {{ $content }}
        </div>
    </div>

    <div class="flex justify-end gap-3 border-t border-stone-200 bg-sand-50 px-6 py-4 dark:border-stone-800 dark:bg-stone-900">
        {{ $footer }}
    </div>
</x-modal>
