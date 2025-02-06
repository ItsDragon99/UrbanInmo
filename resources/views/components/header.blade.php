<header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-stone-200 bg-sand-100/95 backdrop-blur dark:border-stone-800 dark:bg-stone-950/95">
    <div class="mx-auto flex h-16 max-w-7xl items-center gap-4 px-4 sm:px-6 lg:px-8">
        <x-ui.logo />

        <div class="hidden flex-1 md:block md:max-w-xl md:px-6">
            @livewire('search-bar')
        </div>

        <div class="ml-auto hidden items-center gap-2 md:flex">
            <x-ui.theme-toggle />
            @auth
                <x-ui.button :href="route('dashboard', ['tab' => 'properties', 'new' => 1])" icon="plus" size="sm">Publicar</x-ui.button>
                <x-user-menu />
            @else
                <x-ui.button :href="route('login')" variant="ghost" size="sm">Iniciar sesión</x-ui.button>
                <x-ui.button :href="route('register')" size="sm">Crear cuenta</x-ui.button>
            @endauth
        </div>

        <div class="ml-auto flex items-center gap-1 md:hidden">
            <x-ui.theme-toggle />
            <button type="button" x-on:click="open = !open" class="rounded-lg p-2 text-stone-500 hover:bg-stone-100 dark:hover:bg-stone-800" aria-label="Menú">
                <x-ui.icon name="menu" class="size-6" />
            </button>
        </div>
    </div>

    <div x-cloak x-show="open" x-transition class="space-y-3 border-t border-stone-200 px-4 py-4 md:hidden dark:border-stone-800">
        @livewire('search-bar', key('search-mobile'))
        @auth
            <div class="flex items-center gap-3 py-2">
                <x-ui.avatar :user="auth()->user()" />
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-stone-500">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <x-layouts.nav-link :href="route('dashboard')" icon="home">Mi perfil</x-layouts.nav-link>
            @can('access-admin')
                <x-layouts.nav-link :href="route('admin-dashboard')" icon="shield">Panel de administración</x-layouts.nav-link>
            @endcan
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-layouts.nav-link icon="logout" type="submit">Cerrar sesión</x-layouts.nav-link>
            </form>
        @else
            <div class="grid grid-cols-2 gap-2">
                <x-ui.button :href="route('login')" variant="secondary">Iniciar sesión</x-ui.button>
                <x-ui.button :href="route('register')">Crear cuenta</x-ui.button>
            </div>
        @endauth
    </div>
</header>
