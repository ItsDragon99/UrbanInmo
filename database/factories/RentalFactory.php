<?php

namespace Database\Factories;

use App\Models\RealEstate;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Rental> */
class RentalFactory extends Factory
{
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-2 years', '-3 months');

        return [
            'user_id' => User::factory(),
            'real_estate_id' => RealEstate::factory(),
            'rent_start' => $start,
            'rent_end' => $this->faker->dateTimeBetween($start, 'now'),
            'reason_end' => $this->faker->sentence(),
        ];
    }

    public function active(): static
    {
        return $this->state(['rent_end' => null, 'reason_end' => null]);
    }
}
