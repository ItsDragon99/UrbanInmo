<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Rental\StoreRentalRequest;
use App\Http\Requests\Api\V1\Rental\UpdateRentalRequest;
use App\Http\Resources\V1\RentalResource;
use App\Models\RealEstate;
use App\Models\Rental;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class RentalController extends Controller
{
    public function index(RealEstate $realEstate): AnonymousResourceCollection
    {
        Gate::authorize('update', $realEstate);

        return RentalResource::collection(
            $realEstate->rentals()->with(['user', 'comment.user'])->latest('rent_start')->get()
        );
    }

    public function mine(Request $request): AnonymousResourceCollection
    {
        return RentalResource::collection(
            $request->user()->rentals()->with(['realEstate', 'comment'])->latest('rent_start')->get()
        );
    }

    public function store(StoreRentalRequest $request, RealEstate $realEstate): JsonResponse
    {
        $rental = $realEstate->rentals()->create($request->validated());

        return (new RentalResource($rental->load('user')))->response()->setStatusCode(201);
    }

    public function show(Rental $rental): RentalResource
    {
        Gate::authorize('view', $rental);

        return new RentalResource($rental->load(['user', 'realEstate', 'comment.user']));
    }

    public function update(UpdateRentalRequest $request, Rental $rental): RentalResource
    {
        $rental->update($request->validated());

        return new RentalResource($rental->load('user'));
    }

    public function destroy(Rental $rental): Response
    {
        Gate::authorize('delete', $rental);

        $rental->delete();

        return response()->noContent();
    }
}
