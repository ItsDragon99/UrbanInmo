<?php

namespace App\Actions\Jetstream;

use App\Models\User;
use App\Services\RealEstateService;
use Illuminate\Support\Facades\DB;
use Laravel\Jetstream\Contracts\DeletesUsers;

class DeleteUser implements DeletesUsers
{
    /**
     * Delete the given user.
     */
    public function __construct(private readonly RealEstateService $realEstates) {}

    public function delete(User $user): void
    {
        DB::transaction(function () use ($user) {
            // la cascada de la bd no borra los archivos de las fotos
            $user->realEstates()->with(['photos', 'address'])->get()->each(fn ($realEstate) => $this->realEstates->delete($realEstate));
            $user->deleteProfilePhoto();
            $user->tokens->each->delete();
            $user->delete();
        });
    }
}
