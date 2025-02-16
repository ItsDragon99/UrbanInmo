<x-layouts.panel :title="'Administración · '.$titles[$tab]">
    <x-slot:nav>
        <div class="mb-6 flex items-center gap-3 border-b border-stone-200 px-3 pb-5 dark:border-stone-800">
            <x-ui.avatar :user="auth()->user()" />
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                <x-ui.role-badge :role="auth()->user()->role" />
            </div>
        </div>

        <p class="px-3 pb-2 text-xs font-medium text-stone-400">Administración</p>
        <x-layouts.nav-link :href="route('admin-dashboard')" icon="chart" :active="$tab === 'overview'" wire:navigate>Resumen</x-layouts.nav-link>
        <x-layouts.nav-link :href="route('admin-dashboard', ['tab' => 'users'])" icon="users" :active="$tab === 'users'" :badge="$counts['users']" wire:navigate>Usuarios</x-layouts.nav-link>
        <x-layouts.nav-link :href="route('admin-dashboard', ['tab' => 'properties'])" icon="building" :active="$tab === 'properties'" :badge="$counts['properties']" wire:navigate>Inmuebles</x-layouts.nav-link>

        <p class="px-3 pb-2 pt-6 text-xs font-medium text-stone-400">General</p>
        <x-layouts.nav-link :href="route('home')" icon="search" wire:navigate>Ver catálogo</x-layouts.nav-link>
        <x-layouts.nav-link :href="route('dashboard')" icon="home" wire:navigate>Mi perfil</x-layouts.nav-link>
        <x-layouts.nav-link :href="route('admin-dashboard', ['tab' => 'account'])" icon="user" :active="$tab === 'account'" wire:navigate>Mi cuenta</x-layouts.nav-link>
    </x-slot:nav>

    <x-slot:sidebarFooter>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-layouts.nav-link icon="logout" type="submit">Cerrar sesión</x-layouts.nav-link>
        </form>
    </x-slot:sidebarFooter>

    <div class="mb-8">
        <p class="text-sm text-stone-500">Panel de administración</p>
        <h1 class="font-serif text-3xl font-semibold">{{ $titles[$tab] }}</h1>
    </div>

    @if ($tab === 'overview')
        <livewire:admin.overview />
    @elseif ($tab === 'users')
        <livewire:admin.user-list />
        <livewire:admin.edit-user />
    @elseif ($tab === 'account')
        <x-account-settings />
    @else
        <livewire:admin.real-estate-list />
        <livewire:real-estate-form />
    @endif

    <livewire:confirm-delete />
</x-layouts.panel>
