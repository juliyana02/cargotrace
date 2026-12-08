<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentException extends Model
{
    protected $table = 'shipment_exceptions';

    public const TYPES = [
        'delay' => 'Keterlambatan',
        'damaged' => 'Barang Rusak',
        'lost' => 'Barang Hilang',
        'address' => 'Alamat Tidak Valid',
        'customs' => 'Kendala Administrasi',
        'weather' => 'Cuaca Buruk',
    ];

    protected $fillable = [
        'shipment_id', 'reported_by', 'type', 'description', 'status',
        'reported_at', 'resolved_at', 'resolution',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
