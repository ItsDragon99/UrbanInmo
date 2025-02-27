<footer class="border-t border-stone-200 dark:border-stone-800">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-stone-500 sm:flex-row sm:px-6 lg:px-8 dark:text-stone-400">
        <div class="flex items-center gap-4">
            <x-ui.logo class="text-base text-stone-900 dark:text-white" />
            <span class="hidden h-5 border-l border-stone-300 sm:block dark:border-stone-700"></span>
            <p>Proyecto académico · 2024</p>
        </div>
        <div class="flex items-center gap-5">
            <a href="{{ route('home') }}" class="hover:text-stone-900 dark:hover:text-white">Inmuebles</a>
            <a href="{{ route('api.docs') }}" class="hover:text-stone-900 dark:hover:text-white">API</a>
            <a href="https://github.com/ItsDragon99/urbaninmo" class="hover:text-stone-900 dark:hover:text-white" target="_blank" rel="noopener">GitHub</a>
        </div>
    </div>
</footer>
