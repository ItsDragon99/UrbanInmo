@props(['title' => null, 'heading' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <x-layouts.head :title="$title" />
</head>

<body x-data="{ sidebar: false }">
        <div class="sticky top-0 z-30 flex items-center justify-between border-b border-stone-200 bg-sand-100/95 px-4 py-3 backdrop-blur lg:hidden dark:border-stone-800 dark:bg-stone-950/95">
        <button type="button" x-on:click="sidebar = true" class="rounded-lg p-2 text-stone-500 hover:bg-stone-100 dark:hover:bg-stone-800" aria-label="Abrir menú">
            <x-ui.icon name="menu" class="size-6" />
        </button>
        <x-ui.logo class="text-lg" />
        <x-ui.theme-toggle />
    </div>

        <div x-cloak x-show="sidebar" x-transition.opacity x-on:click="sidebar = false"
        class="fixed inset-0 z-40 bg-stone-950/50 lg:hidden"></div>

    <aside x-cloak :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-stone-200 bg-sand-50 transition-transform lg:translate-x-0 dark:border-stone-800 dark:bg-stone-950">
        <div class="flex h-16 items-center justify-between px-6">
            <x-ui.logo />
            <x-ui.theme-toggle class="hidden lg:inline-flex" />
            <button type="button" x-on:click="sidebar = false" class="rounded-lg p-1 text-stone-400 lg:hidden" aria-label="Cerrar menú">
                <x-ui.icon name="x" />
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 pr-4" x-on:click="sidebar = false">
            {{ $nav }}
        </nav>

        @isset($sidebarFooter)
            <div class="border-t border-stone-200 p-4 dark:border-stone-800">
                {{ $sidebarFooter }}
            </div>
        @endisset
    </aside>

    <main class="overflow-x-hidden lg:pl-64">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
            {{ $slot }}
        </div>
    </main>
</body>

</html>
