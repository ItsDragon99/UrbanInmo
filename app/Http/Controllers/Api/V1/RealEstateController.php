<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\RealEstate\IndexRealEstateRequest;
use App\Http\Requests\Api\V1\RealEstate\StoreRealEstateRequest;
use App\Http\Requests\Api\V1\RealEstate\UpdateRealEstateRequest;
use App\Http\Resources\V1\RealEstateResource;
use App\Models\RealEstate;
use App\Services\RealEstateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class RealEstateController extends Controller
{
    public function __construct(private readonly RealEstateService $service) {}

    public function index(IndexRealEstateRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();
        $sort = $filters['sort'] ?? '-created_at';

        $realEstates = RealEstate::query()
            ->with(['address', 'photos', 'user'])
            ->filter($filters)
            ->when($filters['user_id'] ?? null, fn ($q, $id) => $q->where('user_id', $id))
            ->orderBy(ltrim($sort, '-'), str_starts_with($sort, '-') ? 'desc' : 'asc')
            ->paginate($filters['per_page'] ?? 12)
            ->withQueryString();

        return RealEstateResource::collection($realEstates);
    }

    public function show(RealEstate $realEstate): RealEstateResource
    {
        return new RealEstateResource($realEstate->load(['address', 'photos', 'user']));
    }

    public function store(StoreRealEstateRequest $request): JsonResponse
    {
        $realEstate = $this->service->create(
            $request->user(),
            $request->safe()->except('photos'),
            $request->file('photos', []),
        );

        return (new RealEstateResource($realEstate))->response()->setStatusCode(201);
    }

    public function update(UpdateRealEstateRequest $request, RealEstate $realEstate): RealEstateResource
    {
        return new RealEstateResource($this->service->update($realEstate, $request->validated()));
    }

    public function destroy(RealEstate $realEstate): Response
    {
        Gate::authorize('delete', $realEstate);

        $this->service->delete($realEstate);

        return response()->noContent();
    }
}
