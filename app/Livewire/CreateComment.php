<?php

namespace App\Livewire;

use App\Models\RealEstate;
use App\Models\Rental;

use App\Models\Comment;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateComment extends Component
{
    public $comment;
    public $rating;
    public $titleRealEstate;
    public $user_id;
    public $rental_id;

    public $isModalOpen = false;

    public function setRating($rating)
    {
        $this->rating = $rating;
    }
    public function openModal()
    {
        $this->isModalOpen = true;
    }
    protected $rules = [
        'comment' => 'required|min:6',
        'rating' => 'required| integer|between:1,5',
    ];

    public function closeModal()
    {
        $this->isModalOpen = false;
    }
    public function mount($rental_id = null)
    {
        $this->rental_id = $rental_id;
        $this->user_id = Auth::user()->id;
        
        $this->titleRealEstate =  RealEstate::find(
            Rental::find($rental_id)->real_estate_id
        )->title;
    }
    public function submitComment()
    {
        $this->validate();

        Comment::create([
            'comment' => $this->comment,
            'rating' => $this->rating,
            'user_id' => $this->user_id,
            'rental_id' => $this->rental_id,
        ]);
        $this->reset();
    }
    public function render()
    {
        return view('livewire.create-comment');
    }
}
