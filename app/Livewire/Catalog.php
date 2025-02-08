<?php

namespace App\Livewire;

use App\Models\Address;
use App\Models\RealEstate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Catalog extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $state = '';

    #[Url(except: '')]
    public string $type = '';

    #[Url(except: '')]
    public string $min_price = '';

    #[Url(except: '')]
    public string $max_price = '';

    #[Url(except: '')]
    public string $rooms = '';

    #[Url(except: '')]
    public string $bathrooms = '';

    #[Url(except: 'recent')]
    public string $sort = 'recent';

    public function updated(string $property): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['state', 'type', 'min_price', 'max_price', 'rooms', 'bathrooms', 'sort']);
        $this->resetPage();
    }

    #[Computed(persist: true, seconds: 600)]
    public function states(): array
    {
        return Address::query()->distinct()->orderBy('state')->pluck('state')->all();
    }

    public function render()
    {
        [$column, $direction] = match ($this->sort) {
            'price_asc' => ['price', 'asc'],
            'price_desc' => ['price', 'desc'],
            default => ['created_at', 'desc'],
        };

        $realEstates = RealEstate::query()
            ->with(['address', 'photos'])
            ->withAvg('comments', 'rating')
            ->withCount('comments')
            ->filter([
                'state' => $this->state,
                'type' => $this->type,
                'min_price' => is_numeric($this->min_price) ? $this->min_price : null,
                'max_price' => is_numeric($this->max_price) ? $this->max_price : null,
                'rooms' => $this->rooms,
                'bathrooms' => $this->bathrooms,
            ])
            ->orderBy($column, $direction)
            ->orderBy('id')
            ->paginate(9);

        return view('livewire.catalog', [
            'realEstates' => $realEstates,
            'types' => RealEstate::TYPES,
            'hasFilters' => filled($this->state.$this->type.$this->min_price.$this->max_price.$this->rooms.$this->bathrooms),
        ]);
    }
}
