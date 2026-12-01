<?php

namespace App\Repositories\Eloquent\Drink;

use App\Models\Drinks\DrinkPriceLocation;
use App\Repositories\Eloquent\BaseEloquent;
use App\Repositories\Interface\Drink\DrinkPriceLocationInterface;

class DrinkPriceLocationEloquent extends BaseEloquent implements DrinkPriceLocationInterface
{
    protected function modelClass(): string
    {
        return DrinkPriceLocation::class;
    }
}
