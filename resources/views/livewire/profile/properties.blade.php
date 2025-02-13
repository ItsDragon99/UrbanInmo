@if ($this->properties->isEmpty())
    <x-ui.empty title="Aún no publicas inmuebles" icon="building">
        Publica tu primer inmueble con fotos y ubicación para que aparezca en el catálogo.
        <x-ui.button size="sm" class="mt-3" icon="plus" x-on:click="$dispatch('create-real-estate')">Publicar inmueble</x-ui.button>
    </x-ui.empty>
@else
    <div class="grid gap-6 md:grid-cols-2 2xl:grid-cols-3">
        @foreach ($this->properties as $property)
            <x-ui.card :padding="false" class="flex flex-col overflow-hidden" wire:key="prop-{{ $property->id }}">
                <div class="relative aspect-[16/9]">
                    <img src="{{ $property->coverUrl() }}" alt="{{ $property->title }}" class="size-full object-cover">
                    <x-ui.status-badge :occupied="$property->is_occupied" class="absolute left-3 top-3 backdrop-blur" />
                </div>
                <div class="flex flex-1 flex-col p-4">
                    <div class="flex items-start justify-between gap-2">
                        <a href="{{ route('rental.show', $property) }}" wire:navigate class="font-semibold hover:text-brand-600">{{ $property->title }}</a>
                        <span class="shrink-0 font-semibold">${{ number_format($property->price) }}</span>
                    </div>
                    <p class="mt-1 text-sm text-stone-500">{{ $property->address->city }}, {{ $property->address->state }}</p>
                    <div class="mt-3 flex items-center gap-4 text-xs text-stone-500">
                        <span class="inline-flex items-center gap-1"><x-ui.icon name="key" class="size-4" />{{ $property->rentals_count }} rentas</span>
                        <span class="inline-flex items-center gap-1"><x-ui.icon name="photo" class="size-4" />{{ $property->photos->count() }} fotos</span>
                        @if ($property->comments_avg_rating)
                            <span class="inline-flex items-center gap-1"><x-ui.icon name="star" class="size-4" />{{ number_format($property->comments_avg_rating, 1) }}</span>
                        @endif
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-2 border-t border-stone-100 pt-4 dark:border-stone-800">
                        <x-ui.button variant="secondary" size="sm" icon="pencil" x-on:click="$dispatch('edit-real-estate', { id: {{ $property->id }} })">Editar</x-ui.button>
                        <x-ui.button variant="secondary" size="sm" icon="key" x-on:click="$dispatch('show-rentals', { id: {{ $property->id }} })">Rentas</x-ui.button>
                        <x-ui.button variant="ghost-danger" size="sm" icon="trash" x-on:click="$dispatch('confirm-delete', { model: 'real-estate', id: {{ $property->id }} })">Borrar</x-ui.button>
                    </div>
                </div>
            </x-ui.card>
        @endforeach
    </div>
@endif
