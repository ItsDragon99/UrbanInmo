<button type="button" title="Cambiar tema"
    onclick="localStorage.setItem('dark', document.documentElement.classList.toggle('dark'))"
    {{ $attributes->class('inline-flex size-9 items-center justify-center rounded-md text-stone-500 hover:bg-stone-200/60 hover:text-stone-900 dark:text-stone-400 dark:hover:bg-stone-800 dark:hover:text-white') }}>
    <x-ui.icon name="moon" class="dark:hidden" />
    <x-ui.icon name="sun" class="hidden dark:block" />
</button>
