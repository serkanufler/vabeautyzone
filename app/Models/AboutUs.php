<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatableFields;
use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    use HasTranslatableFields;

    protected $table = 'about_us';

    protected $fillable = [
        'image',
        'title',
        'description',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
    ];
}
