<?php

namespace App\Repositories\Eloquent\Drink;

use App\Models\Drinks\Drink;
use App\Repositories\Eloquent\BaseEloquent;
use App\Repositories\Interface\Drink\DrinkInterface;

class DrinkEloquent extends BaseEloquent implements DrinkInterface
{
    protected function modelClass(): string
    {
        return Drink::class;
    }
}
