<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public const CATEGORIES = [
        'Kecantikan',
        'Elektronik',
        'Fashion',
        'Rumah Tangga',
        'Makanan & Minuman',
    ];

    protected $fillable = [
        'name', 'sku', 'category', 'description', 'price', 'weight_kg', 'stock', 'image_path', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'weight_kg' => 'float',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->image_path ?: 'images/products/placeholder.svg');
    }
}
