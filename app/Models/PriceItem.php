<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatableFields;
use Illuminate\Database\Eloquent\Model;

class PriceItem extends Model
{
    use HasTranslatableFields;

    protected $fillable = [
        'price_category_id',
        'name',
        'price',
        'sort_order',
    ];

    protected $casts = [
        'name' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(PriceCategory::class, 'price_category_id');
    }
}
