<?php

namespace App\Repositories\Eloquent\Location;

use App\Models\Location\LocationOpeningHour;
use App\Repositories\Eloquent\BaseEloquent;
use App\Repositories\Interface\Location\LocationOpeningHourInterface;

class LocationOpeningHourEloquent extends BaseEloquent implements LocationOpeningHourInterface
{
    protected function modelClass(): string
    {
        return LocationOpeningHour::class;
    }
}
