<x-layouts.site title="Documentación de la API">
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5.17.14/swagger-ui.css">

    <section class="border-b border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <p class="text-sm text-stone-500">API REST v1</p>
            <h1 class="mt-1 font-serif text-3xl font-semibold">Documentación interactiva</h1>
            <ol class="mt-4 list-decimal space-y-1 pl-5 text-sm text-stone-600 dark:text-stone-400">
                <li>Abre <strong>Auth → POST /auth/login</strong>, pulsa <em>Try it out</em> y usa <code>oliver@example.com</code> / <code>password123</code>.</li>
                <li>Copia el <code>token</code> de la respuesta y pégalo en <strong>Authorize</strong>.</li>
                <li>Prueba cualquier endpoint protegido (por ejemplo <code>GET /me/rentals</code>).</li>
            </ol>
            <div class="mt-4 flex flex-wrap gap-2">
                <x-ui.button :href="route('api.docs.spec')" variant="secondary" size="sm" icon="document">Descargar openapi.yaml</x-ui.button>
                <x-ui.button href="https://github.com/ItsDragon99/urbaninmo/blob/main/docs/API.md" variant="ghost" size="sm" icon="external" target="_blank" rel="noopener">Guía en API.md</x-ui.button>
            </div>
        </div>
    </section>

    {{-- swagger no tiene modo oscuro --}}
    <div class="bg-white">
        <div id="swagger-ui" class="mx-auto max-w-7xl px-2 py-4"></div>
    </div>

    <script src="https://unpkg.com/swagger-ui-dist@5.17.14/swagger-ui-bundle.js" crossorigin></script>
    <script>
        window.addEventListener('load', () => {
            window.ui = SwaggerUIBundle({
                url: @js(route('api.docs.spec')),
                dom_id: '#swagger-ui',
                deepLinking: true,
                persistAuthorization: true,
                docExpansion: 'list',
                defaultModelsExpandDepth: 0,
                tryItOutEnabled: false,
            });
        });
    </script>
</x-layouts.site>
