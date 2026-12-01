<?php

namespace App\Services\Drinks;

use App\Repositories\Interface\Drink\DrinkInterface;
use App\Repositories\Interface\Drink\DrinkLocationInterface;
use App\Repositories\Interface\Drink\DrinkPriceLocationInterface;
use App\Repositories\Interface\Location\LocationInterface;
use App\Repositories\Interface\Location\LocationOpeningHourInterface;

class DrinksService
{
    public function __construct(
        protected DrinkInterface $drinkRepository,
        protected DrinkLocationInterface $drinkLocationRepository,
        protected DrinkPriceLocationInterface $drinkPriceLocationRepository,
        protected LocationInterface $locationRepository,
        protected LocationOpeningHourInterface $locationOpeningHourRepository
    ){}

    public function all(array $params)
    {

    }
}
