<div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
    <x-ui.stat label="Inmuebles publicados" :value="$this->stats['properties']" icon="building" />
    <x-ui.stat label="Ocupados" :value="$this->stats['occupied'].' / '.$this->stats['properties']" icon="key" color="green"
        :hint="'$'.number_format($this->stats['income']).' de ingreso mensual'" />
    <x-ui.stat label="Mensajes recibidos" :value="$this->stats['messages']" icon="mail" color="violet" />
    <x-ui.stat label="Calificación promedio" :value="$this->stats['rating'] ? number_format($this->stats['rating'], 1) : '—'" icon="star" color="amber" />
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-5">
    <x-ui.card class="lg:col-span-3">
        <x-slot:header>
            <h2 class="font-semibold">Mis inmuebles</h2>
            <x-ui.button :href="route('dashboard', ['tab' => 'properties'])" variant="ghost" size="sm" wire:navigate>Ver todos</x-ui.button>
        </x-slot:header>
        @forelse ($this->properties->take(4) as $property)
            <a href="{{ route('rental.show', $property) }}" wire:navigate class="-mx-2 flex items-center gap-3 rounded-lg p-2 hover:bg-gray-50 dark:hover:bg-gray-800/60">
                <img src="{{ $property->coverUrl() }}" alt="" class="size-12 rounded-lg object-cover">
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium">{{ $property->title }}</p>
                    <p class="truncate text-xs text-gray-500">{{ $property->address->city }} · {{ $property->rentals_count }} rentas</p>
                </div>
                <span class="text-sm font-semibold">${{ number_format($property->price) }}</span>
                <x-ui.status-badge :occupied="$property->is_occupied" />
            </a>
        @empty
            <x-ui.empty title="Aún no publicas inmuebles" icon="building">
                <x-ui.button size="sm" class="mt-3" icon="plus" x-on:click="$dispatch('create-real-estate')">Publicar el primero</x-ui.button>
            </x-ui.empty>
        @endforelse
    </x-ui.card>

    <x-ui.card class="lg:col-span-2">
        <x-slot:header>
            <h2 class="font-semibold">Mensajes recientes</h2>
            <x-ui.button :href="route('dashboard', ['tab' => 'messages'])" variant="ghost" size="sm" wire:navigate>Ver todos</x-ui.button>
        </x-slot:header>
        @forelse ($this->inbox->take(4) as $message)
            <div class="border-b border-gray-100 py-3 first:pt-0 last:border-0 last:pb-0 dark:border-gray-800">
                <div class="flex items-center justify-between text-sm">
                    <span class="font-medium">{{ $message->name }}</span>
                    <span class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                </div>
                <p class="mt-0.5 line-clamp-2 text-sm text-gray-600 dark:text-gray-400">{{ $message->message }}</p>
            </div>
        @empty
            <x-ui.empty title="Sin mensajes" icon="mail" />
        @endforelse
    </x-ui.card>
</div>
