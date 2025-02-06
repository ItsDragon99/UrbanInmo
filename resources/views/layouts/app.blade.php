{{-- Layout de las pantallas de cuenta de Jetstream (perfil, contraseña, 2FA, sesiones). --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <x-layouts.head title="Cuenta y seguridad" />
</head>

<body class="flex min-h-screen flex-col">
    <x-banner />
    <x-header />

    @if (isset($header))
        <div class="border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-6 sm:px-6 lg:px-8">
                <x-ui.button :href="route('dashboard')" variant="ghost" size="sm" icon="arrow-left">Mi perfil</x-ui.button>
                {{ $header }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />

    @stack('modals')
</body>

</html>
