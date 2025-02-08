<div>
    <section class="border-b border-stone-200 dark:border-stone-800">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 py-10 sm:px-6 lg:grid-cols-[1fr_auto] lg:items-end lg:px-8 lg:py-14">
            <div>
                <h1 class="max-w-2xl font-serif text-4xl font-semibold leading-tight sm:text-5xl">Encuentra tu próximo hogar u oficina</h1>
                <p class="mt-4 max-w-xl text-stone-600 dark:text-stone-400">
                    Casas, departamentos y oficinas en renta en todo México, con historial de rentas y reseñas de quienes ya vivieron ahí.
                </p>
            </div>
            <p class="font-serif text-lg text-stone-500 lg:text-right">{{ $realEstates->total() }} inmuebles<br class="hidden lg:block"> en {{ count($this->states) }} estados</p>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <x-ui.card class="mb-8">
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4 lg:grid-cols-7">
                <div class="col-span-2 md:col-span-1">
                    <label for="f-state" class="form-label">Estado</label>
                    <select id="f-state" wire:model.live="state" class="form-input">
                        <option value="">Todos</option>
                        @foreach ($this->states as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="f-type" class="form-label">Tipo</label>
                    <select id="f-type" wire:model.live="type" class="form-input">
                        <option value="">Todos</option>
                        @foreach ($types as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="f-rooms" class="form-label">Recámaras</label>
                    <select id="f-rooms" wire:model.live="rooms" class="form-input">
                        <option value="">Cualquiera</option>
                        @foreach ([1, 2, 3, 4] as $n)
                            <option value="{{ $n }}">{{ $n }}+</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="f-baths" class="form-label">Baños</label>
                    <select id="f-baths" wire:model.live="bathrooms" class="form-input">
                        <option value="">Cualquiera</option>
                        @foreach ([1, 2, 3] as $n)
                            <option value="{{ $n }}">{{ $n }}+</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="f-min" class="form-label">Precio mín.</label>
                    <input id="f-min" type="number" min="0" step="500" placeholder="$0" wire:model.live.debounce.500ms="min_price" class="form-input">
                </div>
                <div>
                    <label for="f-max" class="form-label">Precio máx.</label>
                    <input id="f-max" type="number" min="0" step="500" placeholder="Sin límite" wire:model.live.debounce.500ms="max_price" class="form-input">
                </div>
                <div class="col-span-2 md:col-span-1">
                    <label for="f-sort" class="form-label">Ordenar por</label>
                    <select id="f-sort" wire:model.live="sort" class="form-input">
                        <option value="recent">Más recientes</option>
                        <option value="price_asc">Menor precio</option>
                        <option value="price_desc">Mayor precio</option>
                    </select>
                </div>
            </div>
        </x-ui.card>

        <div class="mb-4 flex items-center justify-between">
            <p class="text-sm text-stone-500 dark:text-stone-400">
                {{ $realEstates->total() }} {{ Str::plural('inmueble', $realEstates->total()) }}
                {{ $hasFilters ? 'con los filtros seleccionados' : 'publicados' }}
            </p>
            @if ($hasFilters)
                <x-ui.button variant="ghost" size="sm" icon="x" wire:click="clearFilters">Limpiar filtros</x-ui.button>
            @endif
        </div>
        <div wire:loading.class="opacity-50" class="transition-opacity">
            @if ($realEstates->isEmpty())
                <x-ui.empty title="No encontramos inmuebles" icon="search">
                    Prueba con otro estado o amplía el rango de precio.
                </x-ui.empty>
            @else
                <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($realEstates as $realEstate)
                        <x-property-card :real-estate="$realEstate" wire:key="re-{{ $realEstate->id }}" />
                    @endforeach
                </div>
            @endif

            <div class="mt-8">
                {{ $realEstates->links() }}
            </div>
        </div>
    </div>
</div>
