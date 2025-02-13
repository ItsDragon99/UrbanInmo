<?php

namespace App\Livewire;

use App\Models\Message;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class Profile extends Component
{
    public const TABS = ['overview', 'properties', 'messages', 'rentals', 'account'];

    #[Url]
    public string $tab = 'overview';

    public function mount(): void
    {
        if (! in_array($this->tab, self::TABS, true)) {
            $this->tab = 'overview';
        }

        if (request()->boolean('new')) {
            $this->dispatch('create-real-estate');
        }
    }

    #[On('real-estate-saved'), On('real-estate-deleted'), On('rental-saved'), On('review-saved'), On('message-deleted')]
    public function refresh(): void
    {
        unset($this->properties, $this->inbox, $this->rentals, $this->stats);
    }

    #[Computed]
    public function user(): User
    {
        return auth()->user();
    }

    #[Computed]
    public function properties()
    {
        return $this->user->realEstates()
            ->with(['address', 'photos'])
            ->withCount('rentals')
            ->withAvg('comments', 'rating')
            ->latest()
            ->get();
    }

    #[Computed]
    public function inbox()
    {
        return $this->user->messages()->with('realEstate')->latest()->get();
    }

    #[Computed]
    public function rentals()
    {
        return $this->user->rentals()->with(['realEstate.photos', 'realEstate.address', 'comment'])->latest('rent_start')->get();
    }

    #[Computed]
    public function stats(): array
    {
        $properties = $this->properties;

        return [
            'properties' => $properties->count(),
            'occupied' => $properties->where('is_occupied', true)->count(),
            'income' => $properties->where('is_occupied', true)->sum('price'),
            'messages' => $this->inbox->count(),
            'rating' => $properties->whereNotNull('comments_avg_rating')->avg('comments_avg_rating'),
        ];
    }

    public function deleteMessage(int $id): void
    {
        $message = Message::findOrFail($id);
        $this->authorize('delete', $message);
        $message->delete();
        $this->refresh();
    }

    public function render()
    {
        return view('livewire.profile');
    }
}
