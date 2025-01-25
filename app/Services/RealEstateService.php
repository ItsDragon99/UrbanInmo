<?php

namespace App\Services;

use App\Models\Address;
use App\Models\RealEstate;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class RealEstateService
{
    public function __construct(private readonly PhotoStorage $photos) {}

    /**
     * @param  array<string, mixed>  $data  Campos del inmueble + `address` (array)
     * @param  array<int, UploadedFile>  $photos
     */
    public function create(User $owner, array $data, array $photos = []): RealEstate
    {
        return DB::transaction(function () use ($owner, $data, $photos) {
            $address = Address::create($data['address']);

            $realEstate = $owner->realEstates()->create([
                ...Arr::except($data, ['address', 'photos']),
                'address_id' => $address->id,
            ]);

            $this->addPhotos($realEstate, $photos);

            return $realEstate->load(['address', 'photos', 'user']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $photos
     */
    public function update(RealEstate $realEstate, array $data, array $photos = []): RealEstate
    {
        return DB::transaction(function () use ($realEstate, $data, $photos) {
            if (! empty($data['address'])) {
                $realEstate->address->update($data['address']);
            }

            $realEstate->update(Arr::except($data, ['address', 'photos', 'user_id', 'address_id']));
            $this->addPhotos($realEstate, $photos);

            return $realEstate->load(['address', 'photos', 'user']);
        });
    }

    public function addPhotos(RealEstate $realEstate, array $photos): void
    {
        foreach ($photos as $file) {
            $realEstate->photos()->create(['photo' => $this->photos->store($file)]);
        }
    }

    public function delete(RealEstate $realEstate): void
    {
        DB::transaction(function () use ($realEstate) {
            $realEstate->photos->each->delete();
            $address = $realEstate->address;
            $realEstate->delete();
            $address?->delete();
        });
    }
}
