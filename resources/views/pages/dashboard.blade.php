<x-layouts.panel title="Mi perfil">
    <x-slot:nav>
        <div class="mb-6 flex items-center gap-3 border-b border-stone-200 px-3 pb-5 dark:border-stone-800">
            <x-ui.avatar :user="$user" />
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                <p class="truncate text-xs text-stone-500">{{ $user->email }}</p>
            </div>
        </div>

        <p class="px-3 pb-2 text-xs font-medium text-stone-400">Mi cuenta</p>
        <x-layouts.nav-link :href="route('dashboard')" icon="home" :active="$tab === 'overview'" wire:navigate>Resumen</x-layouts.nav-link>
        <x-layouts.nav-link :href="route('dashboard', ['tab' => 'properties'])" icon="building" :active="$tab === 'properties'" :badge="$counts['properties']" wire:navigate>Mis inmuebles</x-layouts.nav-link>
        <x-layouts.nav-link :href="route('dashboard', ['tab' => 'messages'])" icon="mail" :active="$tab === 'messages'" :badge="$counts['messages']" wire:navigate>Mensajes</x-layouts.nav-link>
        <x-layouts.nav-link :href="route('dashboard', ['tab' => 'rentals'])" icon="key" :active="$tab === 'rentals'" wire:navigate>Mis rentas</x-layouts.nav-link>

        <p class="px-3 pb-2 pt-6 text-xs font-medium text-stone-400">General</p>
        <x-layouts.nav-link :href="route('home')" icon="search" wire:navigate>Explorar inmuebles</x-layouts.nav-link>
        @can('access-admin')
            <x-layouts.nav-link :href="route('admin-dashboard')" icon="shield" wire:navigate>Administración</x-layouts.nav-link>
        @endcan
        <x-layouts.nav-link :href="route('dashboard', ['tab' => 'account'])" icon="user" :active="$tab === 'account'" wire:navigate>Cuenta y seguridad</x-layouts.nav-link>
    </x-slot:nav>

    <x-slot:sidebarFooter>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-layouts.nav-link icon="logout" type="submit">Cerrar sesión</x-layouts.nav-link>
        </form>
    </x-slot:sidebarFooter>

    <livewire:profile />

    <livewire:real-estate-form />
    <livewire:rental-history />
    <livewire:review-form />
    <livewire:confirm-delete />
</x-layouts.panel>
