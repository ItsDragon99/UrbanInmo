<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\RealEstate;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;

class RentalsController extends Controller
{
    public function listAllRentals(){
        $rentals = Rental::all();
        $rentalsWithUser = $rentals->map(function ($rental) {
            $user = User::find($rental->user_id);
            return [
                'id' => $rental->id,
                'real_estate_id' => $rental->real_estate_id,
                'rent_start' => $rental->rent_start,
                'rent_end' => $rental->rent_end,
                'reason_end' => $rental->reason_end,
                'created_at' => $rental->created_at,
                'updated_at' => $rental->updated_at,
                'user_name' => $user ? $user->name : null,
                'user_photo' => $user ? $user->photo : null
            ];
        });
        return response()->json(['status' => 'success', 'rentals' => $rentalsWithUser]);
    }

    public function getRentalsByRealEstateId(Request $request)
    {
        $validated = $request->validate([
            'real_estate_id' => 'required|integer|exists:real_estate,id'
        ]);
        $real_estate_id = $validated['real_estate_id'];
        $rentals = Rental::where('real_estate_id', $real_estate_id)->get();
        $rentalsWithUser = $rentals->map(function ($rental) {
            $user = User::find($rental->user_id);
            return [
                'id' => $rental->id,
                'real_estate_id' => $rental->real_estate_id,
                'rent_start' => $rental->rent_start,
                'rent_end' => $rental->rent_end,
                'reason_end' => $rental->reason_end,
                'created_at' => $rental->created_at,
                'updated_at' => $rental->updated_at,
                'user_name' => $user ? $user->name : null,
                'user_photo' => $user ? $user->photo : null
            ];
        });

        return response()->json(['status' => 'success', 'rentalsWithUser' => $rentalsWithUser]);
    }


    public function getRentalsWithCommentsByUserId(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer:exists:users,id'
        ]);
        $rentals = Rental::where('user_id', $validated['user_id'])->get();

        foreach ($rentals as $rental) {

            $realEstate = RealEstate::find($rental->real_estate_id);
            if ($realEstate) {
                $rental->titleRealEstate = $realEstate->title;
            }

            $comments = Comment::where('rental_id', $rental->id)->first();
            if ($comments) {
                $rental->comments = $comments;
            }
        }
        return response()->json(['status' => 'success', 'rentals' => $rentals]);
    }

    public function getRentalsWithCommentsAndUserByRealEstateId(Request $request)
    {
        $validated = $request->validate([
            'real_estate_id' => 'required|integer|exists:real_estate,id'
        ]);
        $rentals = Rental::where('real_estate_id', $validated['real_estate_id'])->get();
        $rentals = $rentals->filter(function ($rental) {
            return !is_null($rental->rent_end) && $rental->rent_end !== '';
        })->values()->all();
        $comments = Comment::whereIn('rental_id', array_column($rentals, 'id'))->get();

        foreach ($comments as $comment) {
            $user = User::find($comment->user_id);
            $comment->user_name = $user ? $user->name : null;
            $comment->user_photo = $user ? $user->photo : null;
        }
        return response()->json(['status' => 'success', 'rentals' => $rentals, "comments" => $comments]);
    }

    public function createRental(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer:exists:users,id',
            'real_estate_id' => 'required|integer:exists:real_estates,id',
            'rent_start' => 'required|date',
            'rent_end' => 'date|nullable|after:rent_start',
            'reason_end' => 'string|nullable'
        ]);

        $rental = Rental::create(
            [
                'user_id' => $validated['user_id'],
                'real_estate_id' => $validated['real_estate_id'],
                'rent_start' => $validated['rent_start'],
                'rent_end' => $validated['rent_end'],
                'reason_end' => $validated['reason_end']
            ]
        );
        return response()->json(['status' => 'success', 'rental' => $rental]);
    }
    public function editRental(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer:exists:rentals,id',
            'user_id' => 'required|integer:exists:users,id',
            'real_estate_id' => 'required|integer:exists:real_estates,id',
            'rent_start' => 'required|date',
            'rent_end' => 'date|nullable',
            'reason_end' => 'string|nullable'
        ]);

        $rental = Rental::find($validated['id']);
        if ($rental->user_id != $validated['user_id']) {
            return response()->json(['status' => 'error', 'rental' => null]);
        }
        $rental->update(
            [
                'real_estate_id' => $validated['real_estate_id'],
                'user_id' => $validated['user_id'],
                'rent_start' => $validated['rent_start'],
                'rent_end' => $validated['rent_end'],
                'reason_end' => $validated['reason_end']
            ]
        );
        return response()->json(['status' => 'success', 'rental' => $rental]);
    }

    public function getOnlyRentById(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer:exists:rentals,id'
        ]);
        $rental = Rental::find($validated['id']);
        $rental->user_name = User::find($rental->user_id)->name;
        if (!$rental) {
            return response()->json(['status' => 'error', 'rental' => null]);
        }
        return response()->json(['status' => 'success', 'rental' => $rental]);
    }
}
