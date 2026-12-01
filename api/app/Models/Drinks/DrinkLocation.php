<?php

namespace App\Models\Drinks;

use App\Models\Location\Location;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id',
    'drink_id',
    'location_id'
])]
class DrinkLocation extends Model
{
    public function drinkLocationWithDrink(): BelongsTo
    {
        return $this->belongsTo(Drink::class, 'drink_id');
    }

    public function drinkWithLocations(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}
