<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Rental;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Comment> */
class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'rental_id' => Rental::factory(),
            'user_id' => fn (array $attributes) => Rental::find($attributes['rental_id'])->user_id,
            'comment' => $this->faker->sentence(12),
            'rating' => $this->faker->numberBetween(1, 5),
        ];
    }
}
