<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\RealEstate\StorePhotosRequest;
use App\Http\Resources\V1\PhotoResource;
use App\Models\Photo;
use App\Models\RealEstate;
use App\Services\RealEstateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class RealEstatePhotoController extends Controller
{
    public function store(StorePhotosRequest $request, RealEstate $realEstate, RealEstateService $service): JsonResponse
    {
        $service->addPhotos($realEstate, $request->file('photos'));

        return PhotoResource::collection($realEstate->photos()->get())->response()->setStatusCode(201);
    }

    public function destroy(Photo $photo): Response
    {
        Gate::authorize('update', $photo->realEstate);

        abort_if($photo->realEstate->photos()->count() === 1, 422, 'Un inmueble debe conservar al menos una foto.');

        $photo->delete();

        return response()->noContent();
    }
}
