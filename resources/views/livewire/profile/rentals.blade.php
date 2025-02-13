<div class="space-y-4">
    @forelse ($this->rentals as $rental)
        <x-ui.card wire:key="rent-{{ $rental->id }}">
            <div class="flex flex-col gap-4 sm:flex-row">
                <img src="{{ $rental->realEstate->coverUrl() }}" alt="" class="h-28 w-full rounded-md object-cover sm:w-40">
                <div class="flex-1">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <a href="{{ route('rental.show', $rental->realEstate) }}" wire:navigate class="font-semibold hover:text-brand-600">{{ $rental->realEstate->title }}</a>
                            <p class="text-sm text-stone-500">{{ $rental->realEstate->address->city }}, {{ $rental->realEstate->address->state }}</p>
                        </div>
                        @if ($rental->rent_end)
                            <x-ui.badge>Finalizada</x-ui.badge>
                        @else
                            <x-ui.badge color="brand">Vigente</x-ui.badge>
                        @endif
                    </div>
                    <p class="mt-2 inline-flex items-center gap-1.5 text-sm text-stone-600 dark:text-stone-400">
                        <x-ui.icon name="calendar" class="size-4" />
                        {{ $rental->rent_start->translatedFormat('d M Y') }} — {{ $rental->rent_end?->translatedFormat('d M Y') ?? 'actualidad' }}
                    </p>

                    @if ($rental->comment)
                        <div class="mt-3 rounded-lg bg-stone-50 p-3 dark:bg-stone-800/60">
                            <x-ui.rating :value="$rental->comment->rating" />
                            <p class="mt-1 text-sm text-stone-600 dark:text-stone-300">{{ $rental->comment->comment }}</p>
                        </div>
                    @elseif ($rental->rent_end)
                        <x-ui.button variant="secondary" size="sm" icon="star" class="mt-3" x-on:click="$dispatch('review-rental', { id: {{ $rental->id }} })">Escribir reseña</x-ui.button>
                    @endif
                </div>
            </div>
        </x-ui.card>
    @empty
        <x-ui.empty title="No tienes rentas registradas" icon="key">Cuando un propietario registre tu renta aparecerá aquí y podrás reseñarla al terminar.</x-ui.empty>
    @endforelse
</div>
