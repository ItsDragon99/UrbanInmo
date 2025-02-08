<div x-data="{ open: false }" x-on:click.outside="open = false" class="relative w-full">
    <x-ui.icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-stone-400" />
    <input type="search" wire:model.live.debounce.300ms="search" x-on:focus="open = true" x-on:input="open = true"
        x-on:keydown.escape="open = false" placeholder="Buscar por título o descripción…" aria-label="Buscar inmuebles"
        class="form-input rounded-full pl-9">

    @if (mb_strlen(trim($search)) >= 2)
        <div x-cloak x-show="open" x-transition
            class="absolute z-40 mt-2 w-full overflow-hidden rounded-md border border-stone-200 bg-white shadow-xl dark:border-stone-800 dark:bg-stone-900">
            @forelse ($results as $result)
                <a href="{{ route('rental.show', $result) }}" wire:navigate wire:key="sr-{{ $result->id }}"
                    class="flex items-center gap-3 px-3 py-2.5 hover:bg-stone-50 dark:hover:bg-stone-800">
                    <img src="{{ $result->coverUrl() }}" alt="" class="size-11 shrink-0 rounded-lg object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium">{{ $result->title }}</p>
                        <p class="truncate text-xs text-stone-500">{{ $result->address->city }}, {{ $result->address->state }}</p>
                    </div>
                    <span class="shrink-0 text-sm font-semibold">${{ number_format($result->price) }}</span>
                </a>
            @empty
                <p class="px-4 py-3 text-sm text-stone-500">Sin resultados para «{{ $search }}».</p>
            @endforelse
        </div>
    @endif
</div>
