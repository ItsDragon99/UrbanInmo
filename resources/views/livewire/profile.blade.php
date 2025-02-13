<div>
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-stone-500 dark:text-stone-400">Hola, {{ Str::before($this->user->name, ' ') }}</p>
            <h1 class="font-serif text-3xl font-semibold">
                {{ ['overview' => 'Resumen', 'properties' => 'Mis inmuebles', 'messages' => 'Mensajes', 'rentals' => 'Mis rentas', 'account' => 'Cuenta y seguridad'][$tab] }}
            </h1>
        </div>
        <x-ui.button icon="plus" x-on:click="$dispatch('create-real-estate')">Publicar inmueble</x-ui.button>
    </div>
    @include('livewire.profile.'.$tab)
</div>
