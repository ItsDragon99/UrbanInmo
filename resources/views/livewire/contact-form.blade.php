<form wire:submit="submit" class="space-y-3">
    <h3 class="font-semibold">Contacta al propietario</h3>

    @if ($sent)
        <div class="flex items-start gap-2 rounded-lg bg-brand-50 p-3 text-sm text-brand-700 dark:bg-brand-950 dark:text-brand-300">
            <x-ui.icon name="check" class="mt-0.5 size-4" />
            ¡Mensaje enviado! El propietario lo verá en su perfil.
        </div>
    @endif

    <x-ui.field label="Nombre" for="cf-name" error="name">
        <input id="cf-name" type="text" wire:model="name" class="form-input" autocomplete="name">
    </x-ui.field>
    <div class="grid grid-cols-2 gap-3">
        <x-ui.field label="Email" for="cf-email" error="email">
            <input id="cf-email" type="email" wire:model="email" class="form-input" autocomplete="email">
        </x-ui.field>
        <x-ui.field label="Teléfono" for="cf-phone" error="phone">
            <input id="cf-phone" type="tel" wire:model="phone" class="form-input" maxlength="10" placeholder="10 dígitos" autocomplete="tel">
        </x-ui.field>
    </div>
    <x-ui.field label="Mensaje" for="cf-message" error="message">
        <textarea id="cf-message" rows="3" wire:model="message" class="form-input" placeholder="Hola, ¿sigue disponible?"></textarea>
    </x-ui.field>

    <x-ui.button type="submit" class="w-full" icon="mail" wire:loading.attr="disabled">Enviar mensaje</x-ui.button>
</form>
