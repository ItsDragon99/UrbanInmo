<?php

namespace App\Livewire;

use App\Models\RealEstate;
use Livewire\Component;

class PropertyStats extends Component
{
    public RealEstate $realEstate;

    public function render()
    {
        $rentals = $this->realEstate->rentals()->with('comment.user')->orderBy('rent_start')->get();
        $reviews = $rentals->pluck('comment')->filter()->sortByDesc('created_at')->values();

        $months = $rentals->sum(fn ($r) => $r->rent_start->diffInMonths($r->rent_end ?? now()));
        $finished = $rentals->whereNotNull('rent_end');

        return view('livewire.property-stats', [
            'rentals' => $rentals,
            'reviews' => $reviews,
            'stats' => [
                'rentals' => $rentals->count(),
                'months' => (int) round($months),
                'average_stay' => $finished->count()
                    ? round($finished->avg(fn ($r) => $r->rent_start->diffInMonths($r->rent_end)), 1)
                    : null,
                'rating' => $reviews->count() ? round($reviews->avg('rating'), 1) : null,
            ],
            'distribution' => collect(range(5, 1))->mapWithKeys(fn ($n) => [$n => $reviews->where('rating', $n)->count()]),
            'timeline' => $rentals->values()->map(fn ($r, $i) => [
                'x' => 'Renta '.($i + 1),
                'y' => [$r->rent_start->getTimestampMs(), ($r->rent_end ?? now())->getTimestampMs()],
                'fillColor' => $r->rent_end ? '#284478' : '#bd6343',
            ]),
        ]);
    }
}
