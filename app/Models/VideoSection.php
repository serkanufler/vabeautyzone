<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatableFields;
use Illuminate\Database\Eloquent\Model;

class VideoSection extends Model
{
    use HasTranslatableFields;

    protected $table = 'video_section';

    protected $fillable = [
        'title',
        'description',
        'video_url',
        'background_image',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
    ];
}
