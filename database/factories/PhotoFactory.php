<?php

namespace Database\Factories;

use App\Models\Photo;
use App\Models\RealEstate;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Photo> */
class PhotoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'real_estate_id' => RealEstate::factory(),
            'photo' => $this->faker->uuid().'.jpg',
        ];
    }
}
