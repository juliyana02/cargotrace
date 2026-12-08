<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    public const TYPES = [
        'port' => 'Pelabuhan',
        'airport' => 'Bandara',
        'hub' => 'Hub Distribusi',
        'warehouse' => 'Gudang',
    ];

    protected $fillable = [
        'name', 'type', 'city', 'country', 'latitude', 'longitude', 'address', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
