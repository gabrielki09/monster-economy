<?php

namespace App\Repositories\Eloquent\Location;

use App\Models\Location\Location;
use App\Repositories\Eloquent\BaseEloquent;
use App\Repositories\Interface\Location\LocationInterface;

class LocationEloquent extends BaseEloquent implements LocationInterface
{
    protected function modelClass(): string
    {
        return Location::class;
    }
}
