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
        'comment' => fake()->randomElement([
            'Voiture très propre et conforme à l’annonce. Je recommande.',
            'Propriétaire ponctuel et sympathique, remise des clés rapide.',
            'Très bonne expérience, véhicule confortable et économique.',
            'Rien à redire, la voiture roule parfaitement bien.',
            'Excellent service, je relouerai sans hésiter lors de mon prochain passage.',
            'Véhicule bien entretenu et agréable à conduire.',
        ]),
        'is_approved' => true,
    ];
}



}
