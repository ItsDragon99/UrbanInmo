<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Jetstream\DeleteUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\IndexUserRequest;
use App\Http\Requests\Api\V1\User\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Services\PhotoStorage;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index(IndexUserRequest $request): AnonymousResourceCollection
    {
        $users = User::query()
            ->when($request->validated('search'), fn ($q, $term) => $q->where(fn ($q) => $q
                ->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($term).'%'])
                ->orWhereRaw('LOWER(email) LIKE ?', ['%'.mb_strtolower($term).'%'])))
            ->when($request->validated('role'), fn ($q, $role) => $q->where('role', $role))
            ->orderBy('name')
            ->paginate($request->validated('per_page', 20))
            ->withQueryString();

        return UserResource::collection($users);
    }

    public function show(User $user): UserResource
    {
        Gate::authorize('view', $user);

        return new UserResource($user);
    }

    public function update(UpdateUserRequest $request, User $user, PhotoStorage $storage): UserResource
    {
        $data = $request->safe()->except(['photo', 'role']);

        if ($request->hasFile('photo')) {
            $storage->delete($user->photo);
            $data['photo'] = $storage->store($request->file('photo'));
        }

        if ($request->has('role')) {
            $user->role = $request->validated('role');
        }

        $user->fill($data)->save();

        return new UserResource($user);
    }

    public function destroy(User $user, DeleteUser $deleteUser): Response
    {
        Gate::authorize('delete', $user);

        $deleteUser->delete($user);

        return response()->noContent();
    }
}
