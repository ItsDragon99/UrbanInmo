<div x-data="{ open: false }" x-on:click.outside="open = false" class="relative">
    <button type="button" x-on:click="open = !open" class="flex items-center gap-2 rounded-full p-0.5 pr-2 hover:bg-stone-100 dark:hover:bg-stone-800">
        <x-ui.avatar :user="auth()->user()" size="sm" />
        <x-ui.icon name="chevron-down" class="size-4 text-stone-400" />
    </button>

    <div x-cloak x-show="open" x-transition.origin.top.right
        class="absolute right-0 z-40 mt-2 w-60 overflow-hidden rounded-md border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
        <div class="border-b border-stone-100 px-4 py-3 dark:border-stone-800">
            <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
            <p class="truncate text-xs text-stone-500">{{ auth()->user()->email }}</p>
        </div>
        <div class="p-1.5 text-sm">
            <x-layouts.nav-link :href="route('dashboard')" icon="home">Mi perfil</x-layouts.nav-link>
            @can('access-admin')
                <x-layouts.nav-link :href="route('admin-dashboard')" icon="shield">Panel de administración</x-layouts.nav-link>
            @endcan
            <x-layouts.nav-link :href="route('dashboard', ['tab' => 'account'])" icon="key">Cuenta y seguridad</x-layouts.nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-layouts.nav-link icon="logout" type="submit">Cerrar sesión</x-layouts.nav-link>
            </form>
        </div>
    </div>
</div>
