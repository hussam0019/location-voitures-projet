<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'logo'])]
class Brand extends Model
{
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}
