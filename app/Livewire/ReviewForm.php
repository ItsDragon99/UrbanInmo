<?php

namespace App\Livewire;

use App\Models\Rental;
use App\Validation\ReviewRules;
use Livewire\Attributes\On;
use Livewire\Component;

class ReviewForm extends Component
{
    public bool $open = false;

    public ?int $rentalId = null;

    public string $title = '';

    public int $rating = 0;

    public string $comment = '';

    #[On('review-rental')]
    public function start(int $id): void
    {
        $rental = Rental::with('realEstate')->findOrFail($id);
        $this->authorize('comment', $rental);

        $this->reset();
        $this->rentalId = $rental->id;
        $this->title = $rental->realEstate->title;
        $this->open = true;
    }

    public function save(): void
    {
        $rental = Rental::findOrFail($this->rentalId);
        $this->authorize('comment', $rental);

        $data = $this->validate(ReviewRules::rules(), ['rating.between' => 'Elige de 1 a 5 estrellas.']);

        $rental->comment()->create([...$data, 'user_id' => auth()->id()]);

        $this->dispatch('review-saved');
        $this->close();
    }

    public function close(): void
    {
        $this->reset();
    }

    public function render()
    {
        return view('livewire.review-form');
    }
}
