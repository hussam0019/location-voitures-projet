<?php

namespace Database\Factories;

use App\Models\Rental;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rental>
 */
class RentalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    $start = fake()->dateTimeBetween('now', '+2 weeks');
    $end = (clone $start)->modify('+' . fake()->numberBetween(2, 7) . ' days');

    return [
        'user_id' => \App\Models\User::inRandomOrder()->value('id'),
        'vehicle_id' => \App\Models\Vehicle::inRandomOrder()->value('id'),
        'reference' => 'LOC-' . strtoupper(fake()->unique()->bothify('????####')),
        'start_date' => $start,
        'end_date' => $end,
        'total_price' => fake()->numberBetween(700, 5000),
        'deposit_amount' => 3000,
        'status' => fake()->randomElement(['pending', 'confirmed', 'completed']),
    ];
}

}
