<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Comment\StoreCommentRequest;
use App\Http\Requests\Api\V1\Comment\UpdateCommentRequest;
use App\Http\Resources\V1\CommentResource;
use App\Models\Comment;
use App\Models\RealEstate;
use App\Models\Rental;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index(RealEstate $realEstate): AnonymousResourceCollection
    {
        $reviews = Comment::query()
            ->whereHas('rental', fn ($q) => $q->where('real_estate_id', $realEstate->id))
            ->with('user')
            ->latest()
            ->paginate(10);

        return CommentResource::collection($reviews)->additional([
            'meta' => ['average_rating' => round((float) Comment::whereIn('rental_id', $realEstate->rentals()->select('id'))->avg('rating'), 1)],
        ]);
    }

    public function store(StoreCommentRequest $request, Rental $rental): JsonResponse
    {
        $comment = $rental->comment()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return (new CommentResource($comment->load('user')))->response()->setStatusCode(201);
    }

    public function update(UpdateCommentRequest $request, Comment $comment): CommentResource
    {
        $comment->update($request->validated());

        return new CommentResource($comment->load('user'));
    }

    public function destroy(Comment $comment): Response
    {
        Gate::authorize('delete', $comment);

        $comment->delete();

        return response()->noContent();
    }
}
