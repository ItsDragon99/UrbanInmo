<div>
    <x-ui.modal :show="$open" close="close" :title="$realEstateId ? 'Editar inmueble' : 'Publicar inmueble'" max-width="4xl">
        <form id="real-estate-form" wire:submit="save" class="space-y-8">
            <section>
                <h3 class="mb-3 font-serif text-base font-semibold">Información general</h3>
                <div class="grid gap-4 sm:grid-cols-6">
                    <x-ui.field label="Título" for="re-title" error="title" class="sm:col-span-4">
                        <input id="re-title" type="text" wire:model="title" class="form-input" placeholder="Casa con jardín en Coyoacán">
                    </x-ui.field>
                    <x-ui.field label="Tipo" for="re-type" error="type" class="sm:col-span-2">
                        <select id="re-type" wire:model="type" class="form-input">
                            @foreach ($types as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                    <x-ui.field label="Descripción" for="re-description" error="description" class="sm:col-span-6">
                        <textarea id="re-description" rows="3" wire:model="description" class="form-input"></textarea>
                    </x-ui.field>
                    <x-ui.field label="Renta mensual (MXN)" for="re-price" error="price" class="sm:col-span-2">
                        <input id="re-price" type="number" min="0" step="100" wire:model="price" class="form-input">
                    </x-ui.field>
                    <x-ui.field label="Superficie (m²)" for="re-size" error="size" class="sm:col-span-2">
                        <input id="re-size" type="number" min="1" step="0.5" wire:model="size" class="form-input">
                    </x-ui.field>
                    <x-ui.field label="Recámaras" for="re-rooms" error="rooms" class="sm:col-span-1">
                        <input id="re-rooms" type="number" min="0" wire:model="rooms" class="form-input">
                    </x-ui.field>
                    <x-ui.field label="Baños" for="re-baths" error="bathrooms" class="sm:col-span-1">
                        <input id="re-baths" type="number" min="0" wire:model="bathrooms" class="form-input">
                    </x-ui.field>
                </div>
                <div class="mt-4 flex flex-wrap gap-3">
                    @foreach (['has_garage' => ['car', 'Cochera'], 'has_garden' => ['garden', 'Jardín'], 'has_patio' => ['patio', 'Patio']] as $field => [$icon, $label])
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-stone-300 px-3 py-2 text-sm has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 dark:border-stone-700 dark:has-[:checked]:bg-brand-950">
                            <input type="checkbox" wire:model="{{ $field }}" class="rounded text-brand-600">
                            <x-ui.icon :name="$icon" class="size-4 text-stone-500" /> {{ $label }}
                        </label>
                    @endforeach
                </div>
            </section>

            <section>
                <h3 class="mb-3 font-serif text-base font-semibold">Ubicación</h3>
                <div class="grid gap-4 sm:grid-cols-6">
                    <x-ui.field label="Calle y número" for="re-address" error="address.address" class="sm:col-span-4">
                        <input id="re-address" type="text" wire:model="address.address" class="form-input">
                    </x-ui.field>
                    <x-ui.field label="Código postal" for="re-zip" error="address.zipcode" class="sm:col-span-2">
                        <input id="re-zip" type="text" wire:model="address.zipcode" class="form-input">
                    </x-ui.field>
                    <x-ui.field label="Ciudad / alcaldía" for="re-city" error="address.city" class="sm:col-span-2">
                        <input id="re-city" type="text" wire:model="address.city" class="form-input">
                    </x-ui.field>
                    <x-ui.field label="Estado" for="re-state" error="address.state" class="sm:col-span-2">
                        <select id="re-state" wire:model="address.state" class="form-input">
                            <option value="">Selecciona…</option>
                            @foreach ($states as $state)
                                <option value="{{ $state }}">{{ $state }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                    <x-ui.field label="País" for="re-country" error="address.country" class="sm:col-span-2">
                        <input id="re-country" type="text" wire:model="address.country" class="form-input">
                    </x-ui.field>
                    <x-ui.field label="Latitud" for="re-lat" error="address.x" class="sm:col-span-3">
                        <input id="re-lat" type="number" step="any" wire:model="address.x" class="form-input" placeholder="19.4326">
                    </x-ui.field>
                    <x-ui.field label="Longitud" for="re-lng" error="address.y" class="sm:col-span-3">
                        <input id="re-lng" type="number" step="any" wire:model="address.y" class="form-input" placeholder="-99.1332">
                    </x-ui.field>
                </div>
            </section>

            <section>
                <h3 class="mb-3 font-serif text-base font-semibold">Fotos</h3>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($savedPhotos as $photo)
                        <div class="group relative aspect-[4/3] overflow-hidden rounded-md" wire:key="saved-{{ $photo->id }}">
                            <img src="{{ $photo->url }}" alt="" class="size-full object-cover">
                            <button type="button" wire:click="deletePhoto({{ $photo->id }})" wire:confirm="¿Eliminar esta foto?"
                                class="absolute right-2 top-2 rounded-full bg-white/90 p-1.5 text-clay-600 opacity-0 transition group-hover:opacity-100" aria-label="Eliminar foto">
                                <x-ui.icon name="trash" class="size-4" />
                            </button>
                        </div>
                    @endforeach
                    @foreach ($photos as $i => $upload)
                        <div class="group relative aspect-[4/3] overflow-hidden rounded-md ring-2 ring-brand-500" wire:key="upload-{{ $i }}">
                            @if (method_exists($upload, 'isPreviewable') && $upload->isPreviewable())
                                <img src="{{ $upload->temporaryUrl() }}" alt="" class="size-full object-cover">
                            @endif
                            <x-ui.badge color="brand" class="absolute left-2 top-2">Nueva</x-ui.badge>
                            <button type="button" wire:click="removeUpload({{ $i }})"
                                class="absolute right-2 top-2 rounded-full bg-white/90 p-1.5 text-stone-700" aria-label="Quitar">
                                <x-ui.icon name="x" class="size-4" />
                            </button>
                        </div>
                    @endforeach
                    <label class="flex aspect-[4/3] cursor-pointer flex-col items-center justify-center gap-1 rounded-md border-2 border-dashed border-stone-300 text-sm text-stone-500 hover:border-brand-400 hover:text-brand-600 dark:border-stone-700">
                        <x-ui.icon name="photo" class="size-6" />
                        <span wire:loading.remove wire:target="photos">Agregar fotos</span>
                        <span wire:loading wire:target="photos">Subiendo…</span>
                        <input type="file" wire:model="photos" multiple accept="image/*" class="sr-only">
                    </label>
                </div>
                @error('photos') <p class="form-error">{{ $message }}</p> @enderror
                @error('photos.*') <p class="form-error">{{ $message }}</p> @enderror
            </section>
        </form>

        <x-slot:footer>
            <x-ui.button variant="secondary" wire:click="close">Cancelar</x-ui.button>
            <x-ui.button type="submit" form="real-estate-form" icon="check" wire:loading.attr="disabled">
                {{ $realEstateId ? 'Guardar cambios' : 'Publicar' }}
            </x-ui.button>
        </x-slot:footer>
    </x-ui.modal>
</div>
