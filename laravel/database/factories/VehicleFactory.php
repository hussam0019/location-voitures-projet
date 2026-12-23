<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    public const CATALOG = [
        [
            'model' => 'Clio 5',
            'brand' => 'Renault',
            'category' => 'economique',
            'price' => 280,
            'fuel_type' => 'diesel',
            'transmission' => 'manual',
            'seats_count' => 5,
            'image_url' => 'images/clio-5.jpg',
        ],
        [
            'model' => 'Sandero',
            'brand' => 'Dacia',
            'category' => 'economique',
            'price' => 250,
            'fuel_type' => 'petrol',
            'transmission' => 'manual',
            'seats_count' => 5,
            'image_url' => 'images/dacia-sandero.jpg',
        ],
        [
            'model' => '208',
            'brand' => 'Peugeot',
            'category' => 'economique',
            'price' => 300,
            'fuel_type' => 'petrol',
            'transmission' => 'manual',
            'seats_count' => 5,
            'image_url' => 'images/peugeot-208.jpg',
        ],
        [
            'model' => 'Yaris',
            'brand' => 'Toyota',
            'category' => 'economique',
            'price' => 320,
            'fuel_type' => 'hybrid',
            'transmission' => 'automatic',
            'seats_count' => 5,
            'image_url' => 'images/toyota-yaris.jpg',
        ],
        [
            'model' => '508',
            'brand' => 'Peugeot',
            'category' => 'berline',
            'price' => 580,
            'fuel_type' => 'hybrid',
            'transmission' => 'automatic',
            'seats_count' => 5,
            'image_url' => 'images/peugeot-508.jpg',
        ],
        [
            'model' => 'Duster',
            'brand' => 'Dacia',
            'category' => 'suv',
            'price' => 450,
            'fuel_type' => 'diesel',
            'transmission' => 'manual',
            'seats_count' => 5,
            'image_url' => 'images/dacia-duster.jpg',
        ],
        [
            'model' => 'Kangoo',
            'brand' => 'Renault',
            'category' => 'utilitaire',
            'price' => 480,
            'fuel_type' => 'diesel',
            'transmission' => 'manual',
            'seats_count' => 2,
            'image_url' => 'images/kangoo.jpg',
        ],
        [
            'model' => 'Classe C',
            'brand' => 'Mercedes-Benz',
            'category' => 'luxe',
            'price' => 1050,
            'fuel_type' => 'petrol',
            'transmission' => 'automatic',
            'seats_count' => 5,
            'image_url' => 'images/mercedes-c.jpg',
        ],
        [
            'model' => 'Classe E',
            'brand' => 'Mercedes-Benz',
            'category' => 'luxe',
            'price' => 1350,
            'fuel_type' => 'diesel',
            'transmission' => 'automatic',
            'seats_count' => 5,
            'image_url' => 'images/mercedes-e.jpg',
        ],
        [
            'model' => 'Série 5',
            'brand' => 'BMW',
            'category' => 'luxe',
            'price' => 1290,
            'fuel_type' => 'diesel',
            'transmission' => 'automatic',
            'seats_count' => 5,
            'image_url' => 'images/bmw-5.jpg',
        ],
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $choice = fake()->randomElement(self::CATALOG);

        return $this->attributesFor($choice);
    }

    public function fromCatalog(array $choice): static
    {
        return $this->state(fn () => $this->attributesFor($choice));
    }

    private function attributesFor(array $choice): array
    {
        return [
            'category_id' => Category::where('slug', $choice['category'])->value('id'),
            'brand_id' => Brand::where('name', $choice['brand'])->value('id'),
            'agency_id' => Agency::inRandomOrder()->value('id'),
            'model' => $choice['model'],
            'registration_plate' => fake()->unique()->numerify('#####') . '-A-' . fake()->numberBetween(1, 80),
            'year' => fake()->numberBetween(2020, 2026),
            'color' => fake()->randomElement(['Blanc', 'Noir', 'Gris', 'Bleu', 'Rouge']),
            'daily_price' => $choice['price'],
            'fuel_type' => $choice['fuel_type'],
            'transmission' => $choice['transmission'],
            'seats_count' => $choice['seats_count'],
            'mileage' => fake()->numberBetween(5000, 90000),
            'status' => fake()->randomElement(['available', 'available', 'rented']),
            'description' => fake()->randomElement([
                'Véhicule très propre et bien entretenu, idéal pour la ville comme pour les longs trajets.',
                'Voiture confortable, économique en carburant et prête à prendre la route.',
                'Entretien récent effectué, climatisation fonctionnelle et intérieur impeccable.',
                'Parfait pour vos déplacements professionnels ou vos voyages en famille au Maroc.',
                'Conduite agréable et fiable, remise des clés rapide et flexible.',
                'Faible consommation, grand confort et contrôle technique à jour.',
            ]),
            'image_url' => $choice['image_url'],
        ];
    }
}
