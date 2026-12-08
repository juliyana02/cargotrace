<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentItem extends Model
{
    protected $fillable = ['shipment_id', 'product_id', 'name', 'price', 'quantity', 'weight_kg'];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'quantity' => 'integer',
            'weight_kg' => 'float',
        ];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getLineTotalAttribute(): float
    {
        return $this->price * $this->quantity;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->product?->image_url ?? asset('images/products/placeholder.svg');
    }
}
