<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlatShippingRate extends Model
{
    protected $guarded = [];

    public static function costFor(string $province, int $weightGram): ?int
    {
        $rate = static::where('province', $province)->where('is_active', true)->first();

        return $rate ? $rate->cost * max(1, (int) ceil($weightGram / 1000)) : null;
    }
}
