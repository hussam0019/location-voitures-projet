<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'category_id' => \App\Models\Category::inRandomOrder()->value('id'),
        'brand_id' => \App\Models\Brand::inRandomOrder()->value('id'),
        'agency_id' => \App\Models\Agency::inRandomOrder()->value('id'),
        'model' => fake()->randomElement(['Clio 5', 'Duster', '208', 'Corolla', 'Classe C', 'Megane']),
        'registration_plate' => fake()->unique()->numerify('#####') . '-A-' . fake()->numberBetween(1, 80),
        'year' => fake()->numberBetween(2019, 2026),
        'color' => fake()->randomElement(['Blanc', 'Noir', 'Gris', 'Bleu', 'Rouge']),
        'daily_price' => fake()->randomElement([250, 320, 420, 550, 750, 1050]),
        'fuel_type' => fake()->randomElement(['petrol', 'diesel', 'electric', 'hybrid']),
        'transmission' => fake()->randomElement(['manual', 'automatic']),
        'seats_count' => fake()->randomElement([4, 5, 7]),
        'mileage' => fake()->numberBetween(5000, 120000),
        'status' => fake()->randomElement(['available', 'available', 'rented', 'maintenance']),
        'description' => fake()->sentence(12),
    ];
}

}
