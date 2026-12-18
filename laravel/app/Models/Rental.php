<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'vehicle_id',
    'reference',
    'start_date',
    'end_date',
    'actual_return_date',
    'pickup_mileage',
    'return_mileage',
    'total_price',
    'deposit_amount',
    'status',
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
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function options()
    {
        return $this->belongsToMany(Option::class, 'rental_option')
            ->withPivot(['quantity', 'unit_price']);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
