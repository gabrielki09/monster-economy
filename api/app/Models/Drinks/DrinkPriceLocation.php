<?php

namespace App\Models\Drinks;

use App\Models\Location\Location;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'price',
    'drink_id',
    'location_id',
])]
class DrinkPriceLocation extends Model
{
    public function drinkPriceLocationWithDrink(): BelongsTo
    {
        return $this->belongsTo(Drink::class, 'drink_id');
    }

    public function drinkPriceLocationWithLocations(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}
