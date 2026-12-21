<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tariff extends Model
{
    protected $fillable = ['day_type', 'time_type', 'price'];

    public static function priceFor(\Carbon\Carbon $date, int $hour): int
    {
        $isWeekend = $date->isWeekend();
        $timeType = $hour >= 17 ? 'night' : 'day';

        $tariff = static::where('day_type', $isWeekend ? 'weekend' : 'weekday')
            ->where('time_type', $timeType)
            ->first();

        return $tariff?->price ?? 0;
    }
}
