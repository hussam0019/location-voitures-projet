<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Option;
use App\Models\Rental;
use App\Models\Review;
use App\Models\User;
use App\Models\Vehicle;
use Database\Factories\VehicleFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Fixed categories
        foreach (['Économique', 'Berline', 'SUV', 'Utilitaire', 'Luxe'] as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        // 2. Fixed brands
        foreach (['Renault', 'Dacia', 'Peugeot', 'Toyota', 'Mercedes-Benz', 'BMW'] as $name) {
            Brand::firstOrCreate(['name' => $name]);
        }

        // 3. Fixed rental options
        $options = [
            ['name' => 'GPS Navigation', 'daily_price' => 40],
            ['name' => 'Siège bébé', 'daily_price' => 35],
            ['name' => 'Conducteur additionnel', 'daily_price' => 50],
            ['name' => 'Assurance tous risques', 'daily_price' => 90],
        ];
        foreach ($options as $opt) {
            Option::firstOrCreate(['name' => $opt['name']], ['daily_price' => $opt['daily_price']]);
        }

        // 4. Users and owner agencies
        $users = User::factory()->count(5)->create();

        foreach ($users->take(2) as $owner) {
            Agency::factory()->create(['owner_id' => $owner->id]);
        }

        // 5. Guarantee at least one matching car for every model & category, plus 2 extra
        foreach (VehicleFactory::CATALOG as $item) {
            Vehicle::factory()->fromCatalog($item)->create();
        }
        Vehicle::factory()->count(2)->create();

        // 6. Rentals and reviews
        Rental::factory()->count(8)->create();
        Review::factory()->count(10)->create();
    }
}
