@props(['review'])

<div class="rounded-md border border-stone-200 bg-white p-4 dark:border-stone-800 dark:bg-stone-900">
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <x-ui.avatar :user="$review->user" size="sm" />
            <div>
                <p class="text-sm font-medium">{{ $review->user->name }}</p>
                <p class="text-xs text-stone-500">{{ $review->created_at->translatedFormat('F Y') }}</p>
            </div>
        </div>
        <x-ui.rating :value="$review->rating" />
    </div>
    <p class="mt-3 text-sm text-stone-600 dark:text-stone-300">{{ $review->comment }}</p>
</div>
