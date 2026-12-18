<?php

namespace Database\Factories;

use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'user_id' => \App\Models\User::inRandomOrder()->value('id'),
        'vehicle_id' => \App\Models\Vehicle::inRandomOrder()->value('id'),
        'rating' => fake()->numberBetween(3, 5),
        'comment' => fake()->sentence(10),
        'is_approved' => true,
    ];
}



}
