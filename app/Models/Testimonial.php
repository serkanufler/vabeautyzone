<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatableFields;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasTranslatableFields;

    protected $fillable = [
        'photo',
        'name',
        'quote',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'quote' => 'array',
    ];
}
