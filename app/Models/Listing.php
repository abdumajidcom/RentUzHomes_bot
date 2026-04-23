<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    protected $fillable = [
        'title',
        'description',
        'region',
        'address',
        'deal_type',
        'property_type',
        'price',
        'currency',
        'rooms',
        'area',
        'floor',
        'total_floors',
        'contact_phone',
        'photos',
        'telegram_link',
        'is_active',
    ];

    protected $casts = [
        'photos'    => 'array',
        'is_active' => 'boolean',
    ];

    // Byudjetga mos e'lonlarni topish
    public static function findByBudget(int $min, int $max): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('is_active', true)
            ->whereBetween('price', [$min, $max])
            ->get();
    }
}
