<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'description',
        'price',
        'stock_quantity',
        'category',
        'brand',
        'metadata',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'metadata' => 'array',
        'is_active' => 'boolean'
    ];

    public function images(): HasMany
    {
        return $this->hasMany(Image::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(Image::class)->where('is_primary', true);
    }
}
