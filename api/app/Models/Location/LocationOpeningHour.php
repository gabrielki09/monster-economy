<?php

namespace App\Models\Location;

use App\Casts\Time\TimeCast;
use App\Enum\Days\WeekDay;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'location_id',
    'opening_day',
    'opens_at',
    'closes_at',
])]
class LocationOpeningHour extends Model
{
    use SoftDeletes;

    protected function casts()
    {
        return [
            'opening_day' => WeekDay::class,
            'opens_at' => TimeCast::class,
            'closes_at' => TimeCast::class,
        ];
    }

    public function locationOpeningHourWithLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}
