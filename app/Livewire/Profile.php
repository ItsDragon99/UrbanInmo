<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Message;
use App\Models\RealEstate;
use App\Models\Rental;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class Profile extends Component
{
    public $messages;
    public $realEstates;
    public $selectedProperty;

    public $rentalRealEstate;

    public $rentWithComment;
    
    #[On('realEstateUpdated')]
    public function mount()
    {
        $this->messages = Message::where('user_id', Auth::user()->id)->get();
        $this->realEstates = RealEstate::with(['address', 'photos'])
            ->where('user_id', Auth::user()->id)
            ->get();
        $this->selectedProperty = $this->realEstates->first();
        $rentals = Rental::where('user_id', Auth::user()->id)->get();
        $comments = Comment::where('user_id', Auth::user()->id)->get();

        $this->rentWithComment = $rentals;

        foreach ($this->rentWithComment as $rental) {
            $rental->comment = $comments->where('rental_id', $rental->id)->first();
        }
        // var_dump($comments);
        // var_dump($this->rentWithComment);
    }
    public function loadRealEstateTitle($rental_id)
    {
        $rentalRealEstate = RealEstate::find(
            Rental::find($rental_id)->real_estate_id
        );
        return $this->rentalRealEstate = $rentalRealEstate->title;
    }

    public function updatePropertyInfo($propertyId)
    {
        $this->selectedProperty = $this->realEstates->find($propertyId);
        $rentals = Rental::where('user_id', Auth::user()->id)->get();
        $comments = Comment::where('user_id', Auth::user()->id)->get();

        $this->rentWithComment = $rentals;

        foreach ($this->rentWithComment as $rental) {
            $rental->comment = $comments->where('rental_id', $rental->id)->first();
        }
    }


    public function render()
    {
        return view('livewire.profile');
    }
}
