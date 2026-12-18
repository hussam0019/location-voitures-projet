<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'category_id',
    'brand_id',
    'agency_id',
    'model',
    'registration_plate',
    'year',
    'color',
    'daily_price',
    'fuel_type',
    'transmission',
    'seats_count',
    'mileage',
    'status',
    'description',
    'image_url',
])]
class Vehicle extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
}
