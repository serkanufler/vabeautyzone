<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatableFields;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasTranslatableFields;

    protected $fillable = [
        'logo',
        'phone',
        'whatsapp_number',
        'address',
        'working_hours_weekday',
        'working_hours_weekend',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'map_embed',
        'footer_text',
    ];

    protected $casts = [
        'footer_text' => 'array',
    ];
}
