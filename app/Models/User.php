<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const ROLES = [
        'admin' => 'Administrator',
        'warehouse' => 'Staf Gudang',
        'courier' => 'Kurir',
        'customer' => 'Pelanggan',
    ];

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isCourier(): bool
    {
        return $this->role === 'courier';
    }

    public function isWarehouse(): bool
    {
        return $this->role === 'warehouse';
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function getInitialsAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 2));
    }

    public function customerShipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'customer_id');
    }

    public function courierShipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'courier_id');
    }

    public function inbox(): HasMany
    {
        return $this->hasMany(UserNotification::class)->latest();
    }
}
