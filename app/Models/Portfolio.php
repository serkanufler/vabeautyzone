<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'image',
        'categories',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'categories' => 'array',
    ];

    protected static function booted()
    {
        static::saving(function (Portfolio $portfolio) {
            $names = $portfolio->categories ?? [];

            if (empty($names)) {
                return;
            }

            $portfolio->categories = collect($names)
                ->filter(fn ($name) => trim((string) $name) !== '')
                ->map(fn ($name) => PortfolioCategory::findOrCreateByName($name)->slug)
                ->unique()
                ->values()
                ->toArray();
        });
    }
}
