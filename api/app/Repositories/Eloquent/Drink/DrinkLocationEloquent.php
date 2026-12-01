<?php

namespace App\Repositories\Eloquent\Drink;

use App\Models\Drinks\DrinkLocation;
use App\Repositories\Eloquent\BaseEloquent;
use App\Repositories\Interface\Drink\DrinkLocationInterface;

class DrinkLocationEloquent extends BaseEloquent implements DrinkLocationInterface
{
    protected function modelClass(): string
    {
        return DrinkLocation::class;
    }
}
