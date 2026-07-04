<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatableFields;
use Illuminate\Database\Eloquent\Model;

class PriceCategory extends Model
{
    use HasTranslatableFields;

    protected $fillable = [
        'icon',
        'name',
        'sort_order',
    ];

    protected $casts = [
        'name' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(PriceItem::class)->orderBy('sort_order');
    }
}
