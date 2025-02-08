<?php

namespace App\Livewire;

use App\Models\RealEstate;
use Livewire\Component;

class PropertyDetail extends Component
{
    public RealEstate $realEstate;

    public function mount(RealEstate $realEstate): void
    {
        $this->realEstate = $realEstate->load(['address', 'photos', 'user'])
            ->loadAvg('comments', 'rating')
            ->loadCount('comments');
    }

    public function render()
    {
        return view('livewire.property-detail', [
            'reviews' => $this->realEstate->comments()->with('user')->latest('comments.created_at')->take(3)->get(),
            'whatsapp' => $this->realEstate->user->phone
                ? 'https://wa.me/52'.$this->realEstate->user->phone.'?text='.rawurlencode('Hola, me interesa "'.$this->realEstate->title.'" que vi en UrbanInmo.')
                : null,
        ]);
    }
}
