<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Address;
use Illuminate\Http\Request;
use App\Models\RealEstate;
use Livewire\Attributes\On;

use App\Models\Photo;


class RentalList extends Component
{



    public $rentals;
    #[On('real-estate-deleted'), On('real-estate-saved')]
    public function mount()
    {
        // Fetch all rentals with their related address and photos
        $this->rentals = RealEstate::with(['address', 'photos'])->get();
        // $this->rentals = $this->rentals->merge($this->rentals);
        $rentals = RealEstate::with(['address', 'photos'])->get();
        $this->rentals = $this->rentals->merge($rentals);

    }
    public function borrar($id)
    {
        if($id){
            $controller = RealEstate::destroy($id);
            $this->dispatch('rentalDeleted');
        }else{
            session()->flash('error', 'No se ha podido borrar el alquiler');
        }
    }
    public function render()
    {
        return view('livewire.rental-list', [
            'rentals' => $this->rentals
        ]);
    }
}
