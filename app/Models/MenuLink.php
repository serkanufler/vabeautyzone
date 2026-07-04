<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatableFields;
use Illuminate\Database\Eloquent\Model;

class MenuLink extends Model
{
    use HasTranslatableFields;

    protected $fillable = [
        'label',
        'url',
        'location',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'label' => 'array',
    ];
}
