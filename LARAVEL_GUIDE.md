# AutoLoc — Complete Step-by-Step Laravel 13 Build Guide

Everything old has been cleared out, leaving:
- Clean **HTML & CSS** in `html/` and `css/` (ready to preview right away and convert to Blade in Step 5).
- Clean **Laravel 13.45** skeleton in `laravel/` (with `vendor/` and `.env` kept intact).
- Your specs untouched in `Adocs/`.

Follow the 6 steps below **in exact order**. All commands run inside the `laravel/` folder:

```bash
cd /Users/macbookpro/Desktop/location-voitures-projet/laravel
```

---

## Step 1 — Connect to the Database

### Option A: MAMP MySQL (recommended — matches your Cahier des Charges)

1. Open **MAMP** (`/Applications/MAMP/MAMP.app`) and click **Start**.
   > Right now MAMP MySQL is stopped, which is why `/Applications/MAMP/tmp/mysql/mysql.sock` does not exist yet.
2. Open **phpMyAdmin** from MAMP's WebStart page and create an empty database named `location` (`utf8mb4_unicode_ci`).
3. Verify `laravel/.env` matches your MAMP settings (you already have these values set — check port/socket if changed):

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=location
DB_USERNAME=root
DB_PASSWORD=root
DB_SOCKET=/Applications/MAMP/tmp/mysql/mysql.sock
```

> If MAMP runs MySQL on port `8889` instead of `3306`, update `DB_PORT=8889`. When `DB_SOCKET` is set, PHP connects through the socket directly once MAMP is started.

4. Test the connection:

```bash
php artisan db:show
```

*(If you see connection refused or socket not found, double-check MAMP is running and `/Applications/MAMP/tmp/mysql/mysql.sock` exists.)*

### Option B: Quick SQLite fallback (if MAMP is not running)

```dotenv
DB_CONNECTION=sqlite
# Comment out DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, DB_SOCKET
```

Then run `touch database/database.sqlite` and verify with `php artisan db:show`.

---

## Step 2 — Create Migrations (in Dependency Order)

All tables match `Adocs/mcd_complet_corrige.md` (Choix A).

### 2.1 Update the existing `users` migration

Open `database/migrations/0001_01_01_000000_create_users_table.php` and update the `users` table schema:

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name', 150);
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->string('phone', 30)->nullable();
    $table->string('driving_license_number', 50)->nullable();
    $table->enum('role', ['client', 'admin'])->default('client');
    $table->boolean('is_active')->default(true);
    $table->rememberToken();
    $table->timestamps();
});
```

### 2.2 Generate the 10 domain migrations

Run these one by one (or all together) so their timestamps stay in exact foreign-key dependency order:

```bash
php artisan make:migration create_agencies_table
php artisan make:migration create_categories_table
php artisan make:migration create_brands_table
php artisan make:migration create_vehicles_table
php artisan make:migration create_maintenances_table
php artisan make:migration create_rentals_table
php artisan make:migration create_options_table
php artisan make:migration create_rental_option_table
php artisan make:migration create_payments_table
php artisan make:migration create_reviews_table
```

*(Note: Laravel runs migrations alphabetically by timestamp. Creating them in this order ensures parent tables exist before foreign keys reference them.)*

### 2.3 Fill each migration's `up()` method

**`create_agencies_table`**
```php
Schema::create('agencies', function (Blueprint $table) {
    $table->id();
    $table->foreignId('owner_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
    $table->string('name', 150);
    $table->string('address');
    $table->string('city', 100);
    $table->string('phone', 30);
    $table->string('email')->nullable();
    $table->timestamps();
});
```

**`create_categories_table`**
```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name', 100)->unique();
    $table->string('slug', 120)->unique();
    $table->text('description')->nullable();
    $table->timestamps();
});
```

**`create_brands_table`**
```php
Schema::create('brands', function (Blueprint $table) {
    $table->id();
    $table->string('name', 100)->unique();
    $table->string('logo')->nullable();
    $table->timestamps();
});
```

**`create_vehicles_table`**
```php
Schema::create('vehicles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->foreignId('brand_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->foreignId('agency_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->string('model', 100);
    $table->string('registration_plate', 30)->unique();
    $table->unsignedSmallInteger('year');
    $table->string('color', 50)->nullable();
    $table->decimal('daily_price', 10, 2);
    $table->enum('fuel_type', ['petrol', 'diesel', 'electric', 'hybrid']);
    $table->enum('transmission', ['manual', 'automatic']);
    $table->unsignedTinyInteger('seats_count');
    $table->unsignedInteger('mileage')->default(0);
    $table->enum('status', ['available', 'rented', 'maintenance'])->default('available');
    $table->text('description')->nullable();
    $table->string('image_url')->nullable();
    $table->timestamps();
});
```

**`create_maintenances_table`**
```php
Schema::create('maintenances', function (Blueprint $table) {
    $table->id();
    $table->foreignId('vehicle_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->string('type', 100);
    $table->text('description')->nullable();
    $table->decimal('cost', 10, 2)->nullable();
    $table->date('start_date');
    $table->date('end_date')->nullable();
    $table->unsignedInteger('mileage_at_service')->nullable();
    $table->enum('status', ['scheduled', 'in_progress', 'completed'])->default('scheduled');
    $table->timestamps();
});
```

**`create_rentals_table`**
```php
Schema::create('rentals', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->foreignId('vehicle_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->string('reference', 40)->unique();
    $table->dateTime('start_date');
    $table->dateTime('end_date');
    $table->dateTime('actual_return_date')->nullable();
    $table->unsignedInteger('pickup_mileage')->nullable();
    $table->unsignedInteger('return_mileage')->nullable();
    $table->decimal('total_price', 10, 2);
    $table->decimal('deposit_amount', 10, 2)->default(0);
    $table->enum('status', ['pending', 'confirmed', 'active', 'completed', 'cancelled'])->default('pending');
    $table->timestamps();

    $table->index(['vehicle_id', 'start_date', 'end_date']);
});
```

**`create_options_table`**
```php
Schema::create('options', function (Blueprint $table) {
    $table->id();
    $table->string('name', 100)->unique();
    $table->text('description')->nullable();
    $table->decimal('daily_price', 10, 2);
    $table->timestamps();
});
```

**`create_rental_option_table`** *(pivot — composite primary key)*
```php
Schema::create('rental_option', function (Blueprint $table) {
    $table->foreignId('rental_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
    $table->foreignId('option_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->unsignedInteger('quantity')->default(1);
    $table->decimal('unit_price', 10, 2);

    $table->primary(['rental_id', 'option_id']);
});
```

**`create_payments_table`**
```php
Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('rental_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->decimal('amount', 10, 2);
    $table->enum('payment_type', ['rental', 'deposit', 'refund', 'penalty'])->default('rental');
    $table->enum('payment_method', ['card', 'cash', 'transfer', 'stripe']);
    $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
    $table->string('transaction_id', 150)->nullable()->unique();
    $table->dateTime('paid_at')->nullable();
    $table->timestamps();
});
```

**`create_reviews_table`**
```php
Schema::create('reviews', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->foreignId('vehicle_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
    $table->unsignedTinyInteger('rating');
    $table->text('comment')->nullable();
    $table->boolean('is_approved')->default(true);
    $table->timestamps();

    $table->unique(['user_id', 'vehicle_id']);
});
```

### 2.4 Push the tables to the database

```bash
php artisan migrate
php artisan migrate:status
```

---

## Step 3 — Create Eloquent Models & Relationships

Generate the 9 new models (`User` already exists):

```bash
php artisan make:model Agency
php artisan make:model Category
php artisan make:model Brand
php artisan make:model Vehicle
php artisan make:model Maintenance
php artisan make:model Rental
php artisan make:model Option
php artisan make:model Payment
php artisan make:model Review
```

> Laravel 13 uses `#[Fillable([...])]` and `#[Hidden([...])]` PHP attributes in `User.php`, and classic `protected $fillable = [...]` also works. Using `#[Fillable]` matches your existing `app/Models/User.php` style.

### `app/Models/User.php`
```php
<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'phone', 'driving_license_number', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function agencies(): HasMany
    {
        return $this->hasMany(Agency::class, 'owner_id');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
```

### `app/Models/Agency.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['owner_id', 'name', 'address', 'city', 'phone', 'email'])]
class Agency extends Model
{
    use HasFactory;

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }
}
```

### `app/Models/Category.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description'])]
class Category extends Model
{
    use HasFactory;

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }
}
```

### `app/Models/Brand.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'logo'])]
class Brand extends Model
{
    use HasFactory;

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }
}
```

### `app/Models/Vehicle.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id', 'brand_id', 'agency_id', 'model', 'registration_plate',
    'year', 'color', 'daily_price', 'fuel_type', 'transmission',
    'seats_count', 'mileage', 'status', 'description', 'image_url',
])]
class Vehicle extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'daily_price' => 'decimal:2',
            'seats_count' => 'integer',
            'mileage' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Check if vehicle is free between two dates (no overlapping confirmed/active rentals or ongoing maintenances). */
    public function isAvailableBetween(string $startDate, string $endDate): bool
    {
        if ($this->status === 'maintenance') {
            return false;
        }

        $hasRentalConflict = $this->rentals()
            ->whereIn('status', ['confirmed', 'active'])
            ->where('start_date', '<', $endDate)
            ->where('end_date', '>', $startDate)
            ->exists();

        if ($hasRentalConflict) {
            return false;
        }

        return ! $this->maintenances()
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->where('start_date', '<=', $endDate)
            ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $startDate))
            ->exists();
    }
}
```

### `app/Models/Maintenance.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['vehicle_id', 'type', 'description', 'cost', 'start_date', 'end_date', 'mileage_at_service', 'status'])]
class Maintenance extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'cost' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'mileage_at_service' => 'integer',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
```

### `app/Models/Rental.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'vehicle_id', 'reference', 'start_date', 'end_date',
    'actual_return_date', 'pickup_mileage', 'return_mileage',
    'total_price', 'deposit_amount', 'status',
])]
class Rental extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'actual_return_date' => 'datetime',
            'total_price' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'rental_option')
            ->withPivot(['quantity', 'unit_price']);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
```

### `app/Models/Option.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'description', 'daily_price'])]
class Option extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'daily_price' => 'decimal:2',
        ];
    }

    public function rentals(): BelongsToMany
    {
        return $this->belongsToMany(Rental::class, 'rental_option')
            ->withPivot(['quantity', 'unit_price']);
    }
}
```

### `app/Models/Payment.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'rental_id', 'amount', 'payment_type', 'payment_method',
    'payment_status', 'transaction_id', 'paid_at',
])]
class Payment extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }
}
```

### `app/Models/Review.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'vehicle_id', 'rating', 'comment', 'is_approved'])]
class Review extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_approved' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
```

---

## Step 4 — Create Factories & Seed Fake Data Into the DB

Generate the factories:

```bash
php artisan make:factory AgencyFactory --model=Agency
php artisan make:factory VehicleFactory --model=Vehicle
php artisan make:factory MaintenanceFactory --model=Maintenance
php artisan make:factory RentalFactory --model=Rental
php artisan make:factory PaymentFactory --model=Payment
php artisan make:factory ReviewFactory --model=Review
```

*(Categories, brands, and options are small reference tables — seed those directly in `DatabaseSeeder` so they stay clean and unique.)*

### 4.1 Update `database/factories/UserFactory.php`

Inside `definition()`, add the extra columns:

```php
return [
    'name' => fake()->name(),
    'email' => fake()->unique()->safeEmail(),
    'email_verified_at' => now(),
    'password' => static::$password ??= Hash::make('password'),
    'phone' => '+212 6'.fake()->numerify('########'),
    'driving_license_number' => 'MA-'.fake()->unique()->numerify('######'),
    'role' => 'client',
    'is_active' => true,
    'remember_token' => Str::random(10),
];
```

Add an `admin()` state helper right below `unverified()`:

```php
public function admin(): static
{
    return $this->state(fn () => [
        'role' => 'admin',
    ]);
}
```

### 4.2 Fill the other factories

**`AgencyFactory.php`**
```php
public function definition(): array
{
    return [
        'owner_id' => User::factory()->admin(),
        'name' => 'Agence '.fake()->city(),
        'address' => fake()->streetAddress(),
        'city' => fake()->randomElement(['Marrakech', 'Casablanca', 'Rabat']),
        'phone' => '+212 5'.fake()->numerify('########'),
        'email' => fake()->unique()->companyEmail(),
    ];
}
```

**`VehicleFactory.php`**
```php
public function definition(): array
{
    $models = ['Clio V', 'Duster', '508', 'Yaris Hybride', 'Classe C', 'Kangoo Express', '208', 'Tucson'];
    $colors = ['Blanc Glacier', 'Gris Schiste', 'Noir Perla', 'Gris Graphite', 'Bleu Orage', 'Blanc Utile'];

    return [
        'category_id' => Category::inRandomOrder()->value('id'),
        'brand_id' => Brand::inRandomOrder()->value('id'),
        'agency_id' => Agency::inRandomOrder()->value('id'),
        'model' => fake()->randomElement($models),
        'registration_plate' => fake()->unique()->numerify('#####').'-'.fake()->randomElement(['A', 'B', 'D', 'E', 'K']).'-'.fake()->numberBetween(1, 26),
        'year' => fake()->numberBetween(2020, 2025),
        'color' => fake()->randomElement($colors),
        'daily_price' => fake()->randomElement([250, 320, 400, 450, 550, 750, 1050]),
        'fuel_type' => fake()->randomElement(['petrol', 'diesel', 'hybrid', 'electric']),
        'transmission' => fake()->randomElement(['manual', 'automatic']),
        'seats_count' => fake()->randomElement([2, 5, 5, 5, 7]),
        'mileage' => fake()->numberBetween(5000, 75000),
        'status' => 'available',
        'description' => 'Véhicule vérifié, climatisé et entretenu régulièrement.',
        'image_url' => null,
    ];
}
```

**`MaintenanceFactory.php`**
```php
public function definition(): array
{
    $start = fake()->dateTimeBetween('-2 months', '+1 month');
    $status = $start < now() ? 'completed' : fake()->randomElement(['scheduled', 'in_progress']);

    return [
        'vehicle_id' => Vehicle::inRandomOrder()->value('id'),
        'type' => fake()->randomElement(['Vidange', 'Pneus', 'Freins', 'Contrôle technique']),
        'description' => 'Intervention d\'entretien périodique.',
        'cost' => fake()->randomFloat(2, 400, 2800),
        'start_date' => $start->format('Y-m-d'),
        'end_date' => $status === 'completed' ? $start->format('Y-m-d') : null,
        'mileage_at_service' => fake()->numberBetween(10000, 60000),
        'status' => $status,
    ];
}
```

**`RentalFactory.php`**
```php
public function definition(): array
{
    $start = fake()->dateTimeBetween('-40 days', '+20 days');
    $days = fake()->numberBetween(1, 6);
    $end = (clone $start)->modify("+{$days} days");

    return [
        'user_id' => User::factory(),
        'vehicle_id' => Vehicle::inRandomOrder()->value('id'),
        'reference' => 'LOC-2026-'.fake()->unique()->numerify('####'),
        'start_date' => $start,
        'end_date' => $end,
        'actual_return_date' => null,
        'pickup_mileage' => null,
        'return_mileage' => null,
        'total_price' => $days * fake()->randomElement([250, 400, 550]),
        'deposit_amount' => fake()->randomElement([500, 1500, 3000]),
        'status' => fake()->randomElement(['pending', 'confirmed', 'completed']),
    ];
}
```

**`PaymentFactory.php`**
```php
public function definition(): array
{
    return [
        'rental_id' => Rental::inRandomOrder()->value('id'),
        'amount' => fake()->randomFloat(2, 500, 3500),
        'payment_type' => fake()->randomElement(['rental', 'deposit']),
        'payment_method' => fake()->randomElement(['card', 'cash', 'transfer', 'stripe']),
        'payment_status' => 'paid',
        'transaction_id' => 'TXN-'.fake()->unique()->bothify('????-####'),
        'paid_at' => now(),
    ];
}
```

**`ReviewFactory.php`**
```php
public function definition(): array
{
    return [
        'user_id' => User::factory(),
        'vehicle_id' => Vehicle::inRandomOrder()->value('id'),
        'rating' => fake()->numberBetween(3, 5),
        'comment' => fake()->randomElement([
            'Véhicule très propre et conforme à l\'annonce.',
            'Remise des clés rapide, consommation raisonnable.',
            'Bon confort sur autoroute, agence ponctuelle.',
        ]),
        'is_approved' => true,
    ];
}
```

*(Remember to import `App\Models\...` at the top of each factory!)*

### 4.3 Fill `database/seeders/DatabaseSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Maintenance;
use App\Models\Option;
use App\Models\Payment;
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
        // 1. Demo accounts (password = "password")
        $admin = User::factory()->admin()->create([
            'name' => 'Amine El Mansouri',
            'email' => 'admin@autoloc.test',
            'phone' => '+212 6 00 00 00 01',
            'driving_license_number' => null,
        ]);

        $sara = User::factory()->create([
            'name' => 'Sara Benali',
            'email' => 'sara@autoloc.test',
            'phone' => '+212 6 00 00 00 02',
            'driving_license_number' => 'MA-TEST-1001',
        ]);

        $clients = User::factory(6)->create()->prepend($sara);

        // 2. Agencies
        $marrakech = Agency::create([
            'owner_id' => $admin->id,
            'name' => 'Agence Centre',
            'address' => 'Avenue Mohammed V',
            'city' => 'Marrakech',
            'phone' => '+212 5 24 00 00 01',
            'email' => 'centre@autoloc.test',
        ]);

        $casa = Agency::create([
            'owner_id' => $admin->id,
            'name' => 'Maârif Mobility',
            'address' => 'Boulevard Al Massira',
            'city' => 'Casablanca',
            'phone' => '+212 5 22 00 00 02',
            'email' => 'maarif@autoloc.test',
        ]);

        // 3. Categories
        $categories = collect(['Économique', 'Berline', 'SUV', 'Utilitaire', 'Luxe'])
            ->mapWithKeys(fn (string $name) => [
                Str::slug($name) => Category::create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'description' => "Véhicules de catégorie {$name}.",
                ]),
            ]);

        // 4. Brands
        $brands = collect(['Renault', 'Dacia', 'Peugeot', 'Toyota', 'Mercedes-Benz'])
            ->mapWithKeys(fn (string $name) => [
                $name => Brand::create(['name' => $name]),
            ]);

        // 5. Options
        $options = collect([
            ['name' => 'GPS Navigation', 'description' => 'Système de navigation intégré.', 'daily_price' => 50],
            ['name' => 'Siège bébé', 'description' => 'Siège enfant homologué.', 'daily_price' => 40],
            ['name' => 'Conducteur additionnel', 'description' => 'Deuxième conducteur autorisé.', 'daily_price' => 60],
            ['name' => 'Assurance tous risques', 'description' => 'Réduction de franchise.', 'daily_price' => 100],
        ])->map(fn (array $data) => Option::create($data));

        // 6. Signature fleet + 8 extra fake vehicles
        $clio = Vehicle::create([
            'category_id' => $categories['economique']->id,
            'brand_id' => $brands['Renault']->id,
            'agency_id' => $marrakech->id,
            'model' => 'Clio V',
            'registration_plate' => '12345-A-26',
            'year' => 2024,
            'color' => 'Blanc Glacier',
            'daily_price' => 250,
            'fuel_type' => 'diesel',
            'transmission' => 'manual',
            'seats_count' => 5,
            'mileage' => 18000,
            'status' => 'available',
            'description' => 'Citadine sobre et maniable.',
        ]);

        $duster = Vehicle::create([
            'category_id' => $categories['suv']->id,
            'brand_id' => $brands['Dacia']->id,
            'agency_id' => $marrakech->id,
            'model' => 'Duster',
            'registration_plate' => '44120-B-26',
            'year' => 2023,
            'color' => 'Gris Schiste',
            'daily_price' => 400,
            'fuel_type' => 'diesel',
            'transmission' => 'manual',
            'seats_count' => 5,
            'mileage' => 32000,
            'status' => 'available',
            'description' => 'SUV confortable pour ville et piste.',
        ]);

        $p508 = Vehicle::create([
            'category_id' => $categories['berline']->id,
            'brand_id' => $brands['Peugeot']->id,
            'agency_id' => $casa->id,
            'model' => '508',
            'registration_plate' => '55912-A-6',
            'year' => 2024,
            'color' => 'Noir Perla',
            'daily_price' => 550,
            'fuel_type' => 'diesel',
            'transmission' => 'automatic',
            'seats_count' => 5,
            'mileage' => 12000,
            'status' => 'available',
            'description' => 'Berline routière silencieuse.',
        ]);

        Vehicle::create([
            'category_id' => $categories['luxe']->id,
            'brand_id' => $brands['Mercedes-Benz']->id,
            'agency_id' => $marrakech->id,
            'model' => 'Classe C',
            'registration_plate' => '99001-K-26',
            'year' => 2025,
            'color' => 'Gris Graphite',
            'daily_price' => 1050,
            'fuel_type' => 'hybrid',
            'transmission' => 'automatic',
            'seats_count' => 5,
            'mileage' => 8000,
            'status' => 'available',
            'description' => 'Berline hybride haut de gamme.',
        ]);

        Vehicle::factory(8)->create();

        // 7. Maintenances
        Maintenance::factory(5)->create();

        // 8. Completed rental + pivot options + payments + verified review
        $completedRental = Rental::create([
            'user_id' => $sara->id,
            'vehicle_id' => $clio->id,
            'reference' => 'LOC-2026-0001',
            'start_date' => '2026-11-01 09:00:00',
            'end_date' => '2026-11-04 09:00:00',
            'actual_return_date' => '2026-11-04 08:45:00',
            'pickup_mileage' => 17500,
            'return_mileage' => 17820,
            'total_price' => 1020,
            'deposit_amount' => 500,
            'status' => 'completed',
        ]);

        $completedRental->options()->attach([
            $options[0]->id => ['quantity' => 1, 'unit_price' => $options[0]->daily_price],
            $options[1]->id => ['quantity' => 1, 'unit_price' => $options[1]->daily_price],
        ]);

        Payment::create([
            'rental_id' => $completedRental->id,
            'amount' => 1020,
            'payment_type' => 'rental',
            'payment_method' => 'card',
            'payment_status' => 'paid',
            'transaction_id' => 'TEST-TXN-0001',
            'paid_at' => '2026-11-01 08:30:00',
        ]);

        Review::create([
            'user_id' => $sara->id,
            'vehicle_id' => $clio->id,
            'rating' => 5,
            'comment' => 'Véhicule propre et remise des clés rapide.',
            'is_approved' => true,
        ]);

        // 9. Extra fake rentals & payments
        foreach ([$duster, $p508] as $idx => $vehicle) {
            $rental = Rental::factory()->create([
                'user_id' => $clients->skip($idx + 1)->first()->id,
                'vehicle_id' => $vehicle->id,
                'status' => $idx === 0 ? 'confirmed' : 'pending',
                'start_date' => now()->addDays(2 + ($idx * 5)),
                'end_date' => now()->addDays(5 + ($idx * 5)),
            ]);

            Payment::factory()->create([
                'rental_id' => $rental->id,
                'amount' => $rental->deposit_amount,
                'payment_type' => 'deposit',
                'payment_status' => $idx === 0 ? 'paid' : 'pending',
            ]);
        }
    }
}
```

### 4.4 Push everything to the database & verify

```bash
php artisan migrate:fresh --seed
```

Quick sanity check with Tinker:

```bash
php artisan tinker
>>> App\Models\Vehicle::count();
>>> App\Models\Rental::with('options', 'payments', 'vehicle.brand')->first()->toArray();
>>> exit
```

---

## Step 5 — Views (Blade), Controllers & `routes/web.php`

### 5.1 Copy the CSS (and future images) into `laravel/public/`

Run from the **project root** (`/Users/macbookpro/Desktop/location-voitures-projet`):

```bash
mkdir -p laravel/public/css laravel/public/images
cp css/*.css laravel/public/css/
```

*(When you later add real vehicle photos into `laravel/public/images/`, replace `.vehicle-swatch` divs in your Blade views with `<img src="{{ asset($vehicle->image_url) }}" alt="{{ $vehicle->model }}">`.)*

### 5.2 Create Controllers & Admin Middleware

```bash
php artisan make:controller HomeController
php artisan make:controller VehicleController
php artisan make:controller AuthController
php artisan make:controller RentalController
php artisan make:controller ReviewController
php artisan make:controller AdminController
php artisan make:middleware AdminMiddleware
```

Register the `admin` alias inside `laravel/bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

In `app/Http/Middleware/AdminMiddleware.php`:

```php
public function handle(Request $request, Closure $next): Response
{
    if (! $request->user() || ! $request->user()->isAdmin()) {
        abort(403, 'Accès réservé aux administrateurs.');
    }

    return $next($request);
}
```

### 5.3 Define `routes/web.php`

```php
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalogue', [VehicleController::class, 'index'])->name('catalogue');
Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');

// Auth (guest only for forms)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated client routes
Route::middleware('auth')->group(function () {
    Route::get('/my-rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::patch('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// Admin / Agency back-office
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/vehicles', [AdminController::class, 'storeVehicle'])->name('vehicles.store');
    Route::put('/vehicles/{vehicle}', [AdminController::class, 'updateVehicle'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [AdminController::class, 'destroyVehicle'])->name('vehicles.destroy');
    Route::patch('/rentals/{rental}/status', [AdminController::class, 'updateRentalStatus'])->name('rentals.status');
});
```

### 5.4 Key Business Rules to Put in Your Controllers (from MCD Section 5)

1. **`VehicleController@index`** — Use eager loading (`Vehicle::with(['brand', 'category', 'agency', 'reviews'])`) to prevent N+1 queries, filter with `->when($request->category, ...)`, and paginate (`->paginate(6)->withQueryString()`).
2. **`RentalController@store`** — Validate with `start_date >= today` and `end_date > start_date`, then check:
   - User is active and has `driving_license_number` filled.
   - Anti self-rental: `$rental->user_id !== $vehicle->agency->owner_id`.
   - Overlap check: `$vehicle->isAvailableBetween($start, $end)`.
   - Compute `total_price` **server-side** (`days * daily_price + sum(option->daily_price * days)`), never trust a client-supplied total!
   - Generate unique `reference` (`'LOC-'.now()->year.'-'.str_pad(...)`), save pivot rows with frozen `unit_price`.
3. **`ReviewController@store`** — Enforce the rule that replaces Merise `(I)`:
   ```php
   $hasCompletedRental = Rental::where('user_id', $request->user()->id)
       ->where('vehicle_id', $data['vehicle_id'])
       ->where('status', 'completed')
       ->exists();

   abort_unless($hasCompletedRental, 403, 'Vous devez avoir terminé une location pour ce véhicule.');
   ```
   Also validate `rating` as `integer|min:1|max:5` and handle unique `(user_id, vehicle_id)`.
4. **`AdminController`** — Scope fleet/requests to agencies owned by `$request->user()->id` so each owner manages only their own vehicles and rentals.

### 5.5 Convert `html/*.html` into Blade Views

Create this layout structure inside `laravel/resources/views/`:

```text
resources/views/
├── layouts/
│   ├── app.blade.php        ← Navbar + @yield('content') + Footer (uses asset('css/style.css') & @stack('styles'))
│   └── admin.blade.php      ← Sidebar + Topbar + @yield('content') (uses style.css + admin.css)
├── home.blade.php           ← from html/index.html
├── catalogue.blade.php      ← from html/catalogue.html
├── vehicle-details.blade.php← from html/vehicle-details.html
├── my-rentals.blade.php     ← from html/my-rentals.html
├── auth/
│   ├── login.blade.php      ← from html/login.html
│   └── register.blade.php   ← from html/register.html
└── admin/
    └── dashboard.blade.php  ← from html/admin-dashboard.html
```

Checklist when converting each HTML file to Blade:
- Replace `href="catalogue.html"` with `href="{{ route('catalogue') }}"` (and same for every route).
- Replace `href="../css/style.css"` with `href="{{ asset('css/style.css') }}"`.
- Add `@csrf` inside every `<form method="POST">` (and `@method('PATCH')` / `@method('DELETE')` where needed).
- Add `@error('field') <span class="form-hint" style="color:var(--danger)">{{ $message }}</span> @enderror` and `value="{{ old('field') }}"` on inputs.
- Wrap login/register links in `@guest ... @else ... @endguest` in the navbar (and use a POST `<form>` with `@csrf` for logout).
- Add `@stack('scripts')` right before `</body>` in both layouts so Step 6 JS plugs in cleanly.

Run the dev server to test:

```bash
php artisan serve
# Visit http://127.0.0.1:8000
```

---

## Step 6 — Add JavaScript (Last Step)

Create `laravel/public/js/` and add 4 focused vanilla JS files. Every DOM `id` and `data-*` hook is **already built into the HTML**.

### 6.1 `public/js/main.js` (load on all pages)
- Set `min` attribute on `#search-start`, `#filter-start`, and `#start_date` to today's ISO date (`YYYY-MM-DD`).
- Whenever a start date changes, enforce `endDate.min = startDate.value`.
- Ask `confirm(...)` on buttons/forms with `data-confirm="Supprimer ce véhicule ?"`.

### 6.2 `public/js/booking-calculator.js` (load on `vehicle-details.blade.php`)
Hooks already present in `html/vehicle-details.html`:
- Daily rate: `#daily-price` with `data-price="..."`
- Dates: `#start_date`, `#end_date`
- Option checkboxes: `input[name="options[]"]` with `data-option-price="..."`
- Error box: `#booking-error`
- Outputs: `#summary-days`, `#summary-base`, `#summary-options`, `#summary-total`

Minimal calculation formula:
```js
const days = Math.ceil((new Date(end.value) - new Date(start.value)) / 86400000);
if (days <= 0) {
  errorBox.textContent = 'La date de retour doit être postérieure au départ.';
  errorBox.style.display = 'block';
  return;
}
const base = days * dailyPrice;
const optionsPerDay = [...optionInputs]
  .filter(el => el.checked)
  .reduce((sum, el) => sum + Number(el.dataset.optionPrice || 0), 0);
const optionsTotal = days * optionsPerDay;
const total = base + optionsTotal;
```
*(Remember: this JS calculation is only for instant UX feedback — Laravel MUST always recalculate `total_price` on the server in `RentalController@store`.)*

### 6.3 `public/js/catalogue-filter.js` (load on `catalogue.blade.php`)
Hooks already present in `html/catalogue.html`:
- Filter controls: `#filter-category`, `#filter-brand`, `#filter-fuel`, `#filter-transmission`, `#filter-max-price`, `#sort-vehicles`, `#reset-filters`
- Cards inside `#vehicles-list`: `.vehicle-card` with `data-category`, `data-brand`, `data-fuel`, `data-transmission`, `data-price`, `data-year`
- Result counters: `#results-count` and `#header-results-count`

Filter visible cards live on `change`/`input`, sort DOM nodes inside `#vehicles-list` by `data-price` or `data-year`, and update the counters. (Keep normal form submit wired to Laravel GET filtering too so pagination works!)

### 6.4 `public/js/admin.js` (load on `admin/dashboard.blade.php`)
- Auto-uppercase the registration plate input (`#v-plate`).
- Attach confirmation prompts to `Supprimer` / `Refuser` forms.
- Add an optional quick search input above `#fleet` table to filter vehicle rows live by plate or model.

### 6.5 Demo Credentials (after Step 4 seeding)

| Role | Email | Password |
|---|---|---|
| Admin / Agency owner | `admin@autoloc.test` | `password` |
| Client | `sara@autoloc.test` | `password` |

---

## Quick Troubleshooting

- **`SQLSTATE[HY000] [2002] No such file or directory`** → MAMP MySQL isn't running. Start MAMP first so `mysql.sock` exists.
- **`Class ... not found` in factories/seeders** → Add the `use App\Models\...;` imports at the top of the file.
- **`Foreign key constraint fails` during migrate** → Check migration timestamps run in the exact order listed in Step 2.2 (`agencies` → `categories` → `brands` → `vehicles` → ...).
- **419 Page Expired on POST forms** → Missing `@csrf` inside the `<form>`.
- **403 on `/admin/dashboard`** → You're logged in as a `client`. Log in with `admin@autoloc.test` / `password`.
