<?php

namespace App\Models\Drinks;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'id',
    'name'
])]
class Drink extends Model
{
    public function drinkWithLocations(): HasMany
    {
        return $this->hasMany(DrinkLocation::class);
    }

    public function drinkWithPricesLocation(): HasMany
    {
        return $this->hasMany(DrinkPriceLocation::class);
    }

    public function drinkWithMark(): HasMany
    {
        return $this->hasMany(DrinkMark::class);
    }
}
