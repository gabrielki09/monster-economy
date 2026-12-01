<?php

namespace App\Models\Location;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'road',
    'address',
    'cep',
    'latitude',
    'longitude',
    'notes',
    'shares_more_than_one_location',
])]
class Location extends Model
{
    use SoftDeletes;

    protected function casts()
    {
        return [
            'shares_more_than_one_location' => 'boolean'
        ];
    }
}
