<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description', 'daily_price'])]
class Option extends Model
{
    public function rentals()
    {
        return $this->belongsToMany(Rental::class, 'rental_option')
            ->withPivot(['quantity', 'unit_price']);
    }
}
