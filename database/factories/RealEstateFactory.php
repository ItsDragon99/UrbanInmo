<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\RealEstate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<RealEstate> */
class RealEstateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'address_id' => Address::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'size' => $this->faker->randomFloat(2, 50, 500),
            'rooms' => $this->faker->numberBetween(1, 6),
            'bathrooms' => $this->faker->numberBetween(1, 4),
            'type' => $this->faker->randomElement(RealEstate::TYPES),
            'has_garage' => $this->faker->boolean(),
            'has_garden' => $this->faker->boolean(),
            'has_patio' => $this->faker->boolean(),
            'price' => $this->faker->numberBetween(5, 60) * 1000,
            'is_occupied' => false,
            'pdf' => null,
        ];
    }

    public function occupied(): static
    {
        return $this->state(['is_occupied' => true]);
    }
}
