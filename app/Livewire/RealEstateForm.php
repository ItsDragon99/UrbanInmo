<?php

namespace App\Livewire;

use App\Models\Address;
use App\Models\Photo;
use App\Models\RealEstate;
use App\Services\RealEstateService;
use App\Validation\RealEstateRules;
use App\Validation\Rules;
use Illuminate\Support\Arr;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class RealEstateForm extends Component
{
    use WithFileUploads;

    private const FIELDS = ['title', 'description', 'type', 'size', 'rooms', 'bathrooms', 'price', 'has_garage', 'has_garden', 'has_patio'];

    public bool $open = false;

    public ?int $realEstateId = null;

    public string $title = '';

    public ?string $description = '';

    public string $type = 'Casa';

    public $size = '';

    public $rooms = 1;

    public $bathrooms = 1;

    public $price = '';

    public bool $has_garage = false;

    public bool $has_garden = false;

    public bool $has_patio = false;

    public array $address = [];

    public array $photos = [];

    #[On('create-real-estate')]
    public function create(): void
    {
        $this->authorize('create', RealEstate::class);
        $this->reset();
        $this->address = ['address' => '', 'zipcode' => '', 'city' => '', 'state' => '', 'country' => 'México', 'x' => '', 'y' => ''];
        $this->resetErrorBag();
        $this->open = true;
    }

    #[On('edit-real-estate')]
    public function edit(int $id): void
    {
        $realEstate = RealEstate::with('address')->findOrFail($id);
        $this->authorize('update', $realEstate);

        $this->reset();
        $this->fill($realEstate->only(self::FIELDS));
        $this->price = (float) $realEstate->price;
        $this->realEstateId = $realEstate->id;
        $this->address = $realEstate->address->only(['address', 'zipcode', 'city', 'state', 'country', 'x', 'y']);
        $this->resetErrorBag();
        $this->open = true;
    }

    protected function rules(): array
    {
        return [
            ...Arr::except(RealEstateRules::property(), 'is_occupied'),
            ...Rules::prefix('address', RealEstateRules::address()),
            ...RealEstateRules::photos(required: ! $this->realEstateId),
        ];
    }

    public function removeUpload(int $index): void
    {
        unset($this->photos[$index]);
        $this->photos = array_values($this->photos);
    }

    public function deletePhoto(int $photoId): void
    {
        $photo = Photo::where('real_estate_id', $this->realEstateId)->findOrFail($photoId);
        $this->authorize('update', $photo->realEstate);

        if ($photo->realEstate->photos()->count() === 1) {
            $this->addError('photos', 'El inmueble debe conservar al menos una foto.');

            return;
        }

        $photo->delete();
    }

    public function save(RealEstateService $service): void
    {
        $validated = $this->validate();
        $data = [...collect($validated)->only(self::FIELDS)->all(), 'address' => $validated['address']];

        if ($this->realEstateId) {
            $realEstate = RealEstate::findOrFail($this->realEstateId);
            $this->authorize('update', $realEstate);
            $service->update($realEstate, $data, $this->photos);
        } else {
            $this->authorize('create', RealEstate::class);
            $service->create(auth()->user(), $data, $this->photos);
        }

        $this->dispatch('real-estate-saved');
        $this->close();
    }

    public function close(): void
    {
        $this->reset();
    }

    public function render()
    {
        return view('livewire.real-estate-form', [
            'savedPhotos' => $this->realEstateId ? Photo::where('real_estate_id', $this->realEstateId)->get() : collect(),
            'types' => RealEstate::TYPES,
            'states' => Address::STATES,
        ]);
    }
}
