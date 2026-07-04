<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatableFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    use HasTranslatableFields;

    protected $fillable = [
        'title',
        'slug',
        'image',
        'tag',
        'author',
        'content',
        'published_at',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_at' => 'date',
        'title' => 'array',
        'content' => 'array',
        'tag' => 'array',
    ];

    protected static function booted()
    {
        static::saving(function (BlogPost $post) {
            if (empty($post->slug)) {
                $titleForSlug = is_array($post->title)
                    ? ($post->title['tr'] ?? reset($post->title) ?: 'blog')
                    : ($post->title ?: 'blog');

                $post->slug = Str::slug($titleForSlug) . '-' . uniqid();
            }
        });
    }
}
