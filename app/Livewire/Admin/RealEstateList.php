<?php

namespace App\Livewire\Admin;

use App\Models\RealEstate;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class RealEstateList extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $type = '';

    #[Url(except: '')]
    public string $status = '';

    public function updated(): void
    {
        $this->resetPage();
    }

    #[On('real-estate-saved'), On('real-estate-deleted')]
    public function refresh(): void {}

    public function render()
    {
        return view('livewire.admin.real-estate-list', [
            'realEstates' => RealEstate::query()
                ->with(['address', 'photos', 'user'])
                ->withAvg('comments', 'rating')
                ->filter(['search' => $this->search, 'type' => $this->type])
                ->when($this->status !== '', fn ($q) => $q->where('is_occupied', $this->status === 'occupied'))
                ->latest()
                ->paginate(10),
            'types' => RealEstate::TYPES,
        ]);
    }
}
