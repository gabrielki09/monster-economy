<?php

namespace App\Repositories\Eloquent\Drink;

use App\Models\Drinks\DrinkMark;
use App\Repositories\Eloquent\BaseEloquent;
use App\Repositories\Interface\Drink\DrinkMarkInterface;

class DrinkMarkEloquent extends BaseEloquent implements DrinkMarkInterface
{
    protected function modelClass(): string
    {
        return DrinkMark::class;
    }
}
