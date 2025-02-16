<?php

namespace App\Livewire\Admin;

use App\Models\Comment;
use App\Models\RealEstate;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Overview extends Component
{
    public function render()
    {
        $properties = RealEstate::count();
        $occupied = RealEstate::where('is_occupied', true)->count();

        $byState = DB::table('real_estates')
            ->join('addresses', 'addresses.id', '=', 'real_estates.address_id')
            ->select('addresses.state', DB::raw('count(*) as total'))
            ->groupBy('addresses.state')
            ->orderByDesc('total')
            ->pluck('total', 'state');

        $byType = RealEstate::query()->select('type', DB::raw('count(*) as total'))->groupBy('type')->pluck('total', 'type');

        return view('livewire.admin.overview', [
            'stats' => [
                'users' => User::count(),
                'new_users' => User::where('created_at', '>=', now()->subDays(30))->count(),
                'properties' => $properties,
                'occupancy' => $properties ? round($occupied / $properties * 100) : 0,
                'occupied' => $occupied,
                'active_rentals' => Rental::whereNull('rent_end')->orWhereDate('rent_end', '>=', today())->count(),
                'monthly_income' => RealEstate::where('is_occupied', true)->sum('price'),
                'reviews' => Comment::count(),
                'rating' => round((float) Comment::avg('rating'), 1),
            ],
            'byState' => $byState,
            'byType' => $byType,
            'latestUsers' => User::latest()->take(5)->get(),
            'latestReviews' => Comment::with(['user', 'rental.realEstate'])->latest()->take(4)->get(),
        ]);
    }
}
