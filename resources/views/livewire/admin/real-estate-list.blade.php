<div>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <x-ui.icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-stone-400" />
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Buscar por título o descripción…" class="form-input pl-9">
        </div>
        <select wire:model.live="type" class="form-input sm:w-44">
            <option value="">Todos los tipos</option>
            @foreach ($types as $option)
                <option value="{{ $option }}">{{ $option }}</option>
            @endforeach
        </select>
        <select wire:model.live="status" class="form-input sm:w-44">
            <option value="">Cualquier estado</option>
            <option value="available">Disponibles</option>
            <option value="occupied">Ocupados</option>
        </select>
    </div>

    <x-ui.card :padding="false" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 bg-sand-50 text-xs text-stone-500 dark:border-stone-800 dark:bg-stone-900">
                    <tr>
                        <th class="px-5 py-3 font-medium">Inmueble</th>
                        <th class="hidden px-5 py-3 font-medium md:table-cell">Propietario</th>
                        <th class="px-5 py-3 font-medium">Renta</th>
                        <th class="hidden px-5 py-3 font-medium sm:table-cell">Estado</th>
                        <th class="hidden px-5 py-3 font-medium lg:table-cell">Reseñas</th>
                        <th class="px-5 py-3"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody wire:loading.class="opacity-50" class="divide-y divide-stone-100 dark:divide-stone-800">
                    @forelse ($realEstates as $realEstate)
                        <tr wire:key="re-{{ $realEstate->id }}" class="hover:bg-stone-50/60 dark:hover:bg-stone-800/40">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $realEstate->coverUrl() }}" alt="" class="h-10 w-14 shrink-0 rounded-lg object-cover">
                                    <div class="min-w-0">
                                        <p class="truncate font-medium">{{ $realEstate->title }}</p>
                                        <p class="truncate text-xs text-stone-500">{{ $realEstate->type }} · {{ $realEstate->address->city }}, {{ $realEstate->address->state }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden px-5 py-3 md:table-cell">
                                <div class="flex items-center gap-2">
                                    <x-ui.avatar :user="$realEstate->user" size="xs" />
                                    <span class="truncate">{{ $realEstate->user->name }}</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 font-medium">${{ number_format($realEstate->price) }}</td>
                            <td class="hidden px-5 py-3 sm:table-cell">
                                <x-ui.status-badge :occupied="$realEstate->is_occupied" />
                            </td>
                            <td class="hidden px-5 py-3 lg:table-cell">
                                @if ($realEstate->comments_avg_rating)
                                    <x-ui.rating :value="$realEstate->comments_avg_rating" size="size-3.5" />
                                @else
                                    <span class="text-stone-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-1">
                                    <x-ui.button :href="route('rental.show', $realEstate)" variant="ghost" size="sm" aria-label="Ver" target="_blank"><x-ui.icon name="eye" class="size-4" /></x-ui.button>
                                    <x-ui.button variant="ghost" size="sm" x-on:click="$dispatch('edit-real-estate', { id: {{ $realEstate->id }} })" aria-label="Editar"><x-ui.icon name="pencil" class="size-4" /></x-ui.button>
                                    <x-ui.button variant="ghost-danger" size="sm" x-on:click="$dispatch('confirm-delete', { model: 'real-estate', id: {{ $realEstate->id }} })" aria-label="Eliminar"><x-ui.icon name="trash" class="size-4" /></x-ui.button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-stone-500">No hay inmuebles que coincidan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>

    <div class="mt-4">{{ $realEstates->links() }}</div>
</div>
