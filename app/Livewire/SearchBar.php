<?php

namespace App\Livewire;

use App\Models\RealEstate;
use Livewire\Component;

class SearchBar extends Component
{
    public string $search = '';

    public function render()
    {
        $term = trim($this->search);

        return view('livewire.search-bar', [
            'results' => mb_strlen($term) < 2 ? collect() : RealEstate::query()
                ->with(['address', 'photos'])
                ->filter(['search' => $term])
                ->take(6)
                ->get(),
        ]);
    }
}
