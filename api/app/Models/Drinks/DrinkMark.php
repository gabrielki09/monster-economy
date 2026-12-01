<?php

namespace App\Models\Drinks;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'drink_id',
])]
class DrinkMark extends Model
{
    public function drinkMarkWithDrink(): BelongsTo
    {
        return $this->belongsTo(Drink::class, 'drink_id');
    }
}
