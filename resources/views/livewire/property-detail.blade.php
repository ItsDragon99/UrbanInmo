@php($address = $realEstate->address)

<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
    <nav class="mb-4 flex items-center gap-1 text-sm text-stone-500 dark:text-stone-400">
        <a href="{{ route('home') }}" wire:navigate class="hover:text-stone-900 dark:hover:text-white">Inmuebles</a>
        <x-ui.icon name="chevron-right" class="size-4" />
        <a href="{{ route('home', ['state' => $address->state]) }}" wire:navigate class="hover:text-stone-900 dark:hover:text-white">{{ $address->state }}</a>
        <x-ui.icon name="chevron-right" class="size-4" />
        <span class="truncate text-stone-900 dark:text-white">{{ $realEstate->title }}</span>
    </nav>

    <div x-data="{ active: 0 }" class="mb-8">
        <div class="relative aspect-[16/9] overflow-hidden rounded-lg bg-stone-100 sm:aspect-[21/9] dark:bg-stone-800">
            @forelse ($realEstate->photos as $i => $photo)
                <img x-show="active === {{ $i }}" x-transition.opacity src="{{ $photo->url }}" alt="{{ $realEstate->title }} — foto {{ $i + 1 }}"
                    class="absolute inset-0 size-full object-cover" @if ($i) x-cloak loading="lazy" @endif>
            @empty
                <img src="{{ asset('img/defaultRental.jpg') }}" alt="Sin fotos" class="size-full object-cover">
            @endforelse

            @if ($realEstate->photos->count() > 1)
                <button type="button" x-on:click="active = (active - 1 + {{ $realEstate->photos->count() }}) % {{ $realEstate->photos->count() }}"
                    class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-white/90 p-2 hover:bg-white dark:bg-stone-900/80" aria-label="Anterior">
                    <x-ui.icon name="arrow-left" />
                </button>
                <button type="button" x-on:click="active = (active + 1) % {{ $realEstate->photos->count() }}"
                    class="absolute right-3 top-1/2 -translate-y-1/2 rotate-180 rounded-full bg-white/90 p-2 hover:bg-white dark:bg-stone-900/80" aria-label="Siguiente">
                    <x-ui.icon name="arrow-left" />
                </button>
                <span class="absolute bottom-3 right-3 rounded-full bg-stone-900/70 px-2.5 py-1 text-xs text-white">
                    <span x-text="active + 1"></span> / {{ $realEstate->photos->count() }}
                </span>
            @endif
        </div>

        @if ($realEstate->photos->count() > 1)
            <div class="no-scrollbar mt-3 flex gap-3 overflow-x-auto">
                @foreach ($realEstate->photos as $i => $photo)
                    <button type="button" x-on:click="active = {{ $i }}"
                        :class="active === {{ $i }} ? 'ring-2 ring-brand-600 ring-offset-2 dark:ring-offset-stone-950' : 'opacity-70 hover:opacity-100'"
                        class="h-16 w-24 shrink-0 overflow-hidden rounded-lg transition">
                        <img src="{{ $photo->url }}" alt="" class="size-full object-cover" loading="lazy">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <div class="grid gap-8 lg:grid-cols-3">
        <div class="space-y-8 lg:col-span-2">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge color="brand">{{ $realEstate->type }}</x-ui.badge>
                    <x-ui.status-badge :occupied="$realEstate->is_occupied" />
                </div>
                <h1 class="mt-3 font-serif text-4xl font-semibold">{{ $realEstate->title }}</h1>
                <p class="mt-2 flex items-center gap-1.5 text-stone-500 dark:text-stone-400">
                    <x-ui.icon name="map-pin" class="size-4" />
                    {{ $address->address }}, {{ $address->city }}, {{ $address->state }} · C.P. {{ $address->zipcode }}
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ([
                    ['area', (int) $realEstate->size.' m²', 'Superficie'],
                    ['bed', $realEstate->rooms, 'Recámaras'],
                    ['bath', $realEstate->bathrooms, 'Baños'],
                    ['car', $realEstate->has_garage ? 'Sí' : 'No', 'Cochera'],
                ] as [$icon, $value, $label])
                    <div class="rounded-md border border-stone-200 bg-white p-4 dark:border-stone-800 dark:bg-stone-900">
                        <x-ui.icon :name="$icon" class="size-5 text-brand-600 dark:text-brand-400" />
                        <p class="mt-2 text-lg font-semibold">{{ $value }}</p>
                        <p class="text-xs text-stone-500 dark:text-stone-400">{{ $label }}</p>
                    </div>
                @endforeach
            </div>

            <div>
                <h2 class="text-lg font-semibold">Descripción</h2>
                <p class="mt-2 leading-relaxed text-stone-600 dark:text-stone-300">{{ $realEstate->description ?: 'El propietario no agregó una descripción.' }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach (['has_garage' => ['car', 'Cochera'], 'has_garden' => ['garden', 'Jardín'], 'has_patio' => ['patio', 'Patio']] as $field => [$icon, $label])
                        @if ($realEstate->$field)
                            <x-ui.badge color="stone" :icon="$icon">{{ $label }}</x-ui.badge>
                        @endif
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="mb-3 text-lg font-semibold">Ubicación</h2>
                <div class="aspect-[16/9] overflow-hidden rounded-lg border border-stone-200 dark:border-stone-800">
                    <iframe title="Mapa de {{ $realEstate->title }}" loading="lazy" class="size-full"
                        src="https://www.openstreetmap.org/export/embed.html?bbox={{ $address->y - 0.01 }},{{ $address->x - 0.006 }},{{ $address->y + 0.01 }},{{ $address->x + 0.006 }}&layer=mapnik&marker={{ $address->x }},{{ $address->y }}"></iframe>
                </div>
            </div>

            <div>
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Reseñas de inquilinos</h2>
                    <x-ui.button :href="route('statistics', $realEstate)" variant="ghost" size="sm" icon="chart" wire:navigate>Historial y reseñas</x-ui.button>
                </div>
                @if ($realEstate->comments_count)
                    <div class="mb-4 flex items-center gap-3">
                        <span class="font-serif text-3xl font-semibold">{{ number_format($realEstate->comments_avg_rating, 1) }}</span>
                        <div>
                            <x-ui.rating :value="$realEstate->comments_avg_rating" />
                            <p class="text-xs text-stone-500">{{ $realEstate->comments_count }} {{ Str::plural('reseña', $realEstate->comments_count) }}</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        @foreach ($reviews as $review)
                            <x-review :review="$review" />
                        @endforeach
                    </div>
                @else
                    <x-ui.empty title="Aún no hay reseñas" icon="star">Las reseñas aparecen cuando un inquilino termina su renta.</x-ui.empty>
                @endif
            </div>
        </div>

        <aside class="lg:sticky lg:top-24 lg:self-start">
            <x-ui.card>
                <p class="font-serif text-3xl font-semibold">${{ number_format($realEstate->price) }}<span class="text-base font-normal text-stone-500"> / mes</span></p>

                <div class="mt-5 flex items-center gap-3 rounded-md bg-stone-50 p-3 dark:bg-stone-800/60">
                    <x-ui.avatar :user="$realEstate->user" />
                    <div class="min-w-0">
                        <p class="truncate font-medium">{{ $realEstate->user->name }}</p>
                        <p class="text-xs text-stone-500 dark:text-stone-400">Propietario</p>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-2">
                    @if ($whatsapp)
                        <x-ui.button :href="$whatsapp" variant="success" icon="chat" target="_blank" rel="noopener">WhatsApp</x-ui.button>
                    @endif
                    <x-ui.button :href="route('rental.pdf', $realEstate)" variant="secondary" icon="document" @class(['col-span-2' => ! $whatsapp])>Ficha PDF</x-ui.button>
                </div>

                @can('update', $realEstate)
                    <x-ui.button :href="route('dashboard', ['tab' => 'properties'])" variant="ghost" icon="pencil" class="mt-2 w-full">Administrar en mi perfil</x-ui.button>
                @endcan

                <div class="my-5 border-t border-stone-200 dark:border-stone-800"></div>

                <livewire:contact-form :real-estate="$realEstate" />
            </x-ui.card>
        </aside>
    </div>
</div>
