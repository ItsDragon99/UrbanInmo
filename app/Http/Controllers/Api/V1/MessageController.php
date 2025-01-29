<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Message\StoreMessageRequest;
use App\Http\Resources\V1\MessageResource;
use App\Models\Message;
use App\Models\RealEstate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class MessageController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return MessageResource::collection($request->user()->messages()->with('realEstate')->latest()->paginate(20));
    }

    public function store(StoreMessageRequest $request, RealEstate $realEstate): JsonResponse
    {
        $message = $realEstate->user->messages()->create([
            ...$request->validated(),
            'real_estate_id' => $realEstate->id,
        ]);

        return (new MessageResource($message))->response()->setStatusCode(201);
    }

    public function destroy(Message $message): Response
    {
        Gate::authorize('delete', $message);

        $message->delete();

        return response()->noContent();
    }
}
