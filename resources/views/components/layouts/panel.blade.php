{{--
    Layout con barra lateral para el perfil y el panel de administración.
    Slots: $nav (enlaces), $sidebarFooter (acciones inferiores) y el contenido.
--}}
@props(['title' => null, 'heading' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <x-layouts.head :title="$title" />
</head>

<body x-data="{ sidebar: false }">
    {{-- Barra superior en móvil --}}
    <div class="sticky top-0 z-30 flex items-center justify-between border-b border-gray-200 bg-white/90 px-4 py-3 backdrop-blur lg:hidden dark:border-gray-800 dark:bg-gray-900/90">
        <button type="button" x-on:click="sidebar = true" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800" aria-label="Abrir menú">
            <x-ui.icon name="menu" class="size-6" />
        </button>
        <x-ui.logo class="text-lg" />
        <x-ui.theme-toggle />
    </div>

    {{-- Fondo del menú móvil --}}
    <div x-cloak x-show="sidebar" x-transition.opacity x-on:click="sidebar = false"
        class="fixed inset-0 z-40 bg-gray-950/50 lg:hidden"></div>

    <aside x-cloak :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-gray-200 bg-white transition-transform lg:translate-x-0 dark:border-gray-800 dark:bg-gray-900">
        <div class="flex h-16 items-center justify-between px-6">
            <x-ui.logo />
            <x-ui.theme-toggle class="hidden lg:inline-flex" />
            <button type="button" x-on:click="sidebar = false" class="rounded-lg p-1 text-gray-400 lg:hidden" aria-label="Cerrar menú">
                <x-ui.icon name="x" />
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-4" x-on:click="sidebar = false">
            {{ $nav }}
        </nav>

        @isset($sidebarFooter)
            <div class="border-t border-gray-200 p-4 dark:border-gray-800">
                {{ $sidebarFooter }}
            </div>
        @endisset
    </aside>

    <main class="lg:pl-72">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
            {{ $slot }}
        </div>
    </main>
</body>

</html>
