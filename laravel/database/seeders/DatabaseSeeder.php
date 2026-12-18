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
        foreach (['Renault', 'Dacia', 'Peugeot', 'Toyota', 'Mercedes-Benz'] as $name) {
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

        // 4. Users, agencies, vehicles, rentals, reviews
        $users = User::factory()->count(5)->create();

        foreach ($users->take(2) as $owner) {
            Agency::factory()->create(['owner_id' => $owner->id]);
        }

        Vehicle::factory()->count(12)->create();
        Rental::factory()->count(8)->create();
        Review::factory()->count(10)->create();
    }
}
