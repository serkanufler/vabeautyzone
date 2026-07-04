<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatableFields;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasTranslatableFields;

    protected $fillable = [
        'photo',
        'name',
        'title',
        'bio',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'title' => 'array',
        'bio' => 'array',
    ];
}
