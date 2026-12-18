<?php

namespace Database\Factories;

use App\Models\Agency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agency>
 */
class AgencyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'owner_id' => \App\Models\User::factory(),
        'name' => fake()->company() . ' Auto',
        'address' => fake()->streetAddress(),
        'city' => fake()->randomElement(['Marrakech', 'Casablanca', 'Rabat', 'Tanger']),
        'phone' => '+212 6 ' . fake()->numerify('## ## ## ##'),
        'email' => fake()->safeEmail(),
    ];
}


}
