<?php

namespace App\Models;

use App\Support\Audit;
use App\Support\Notify;
use App\Support\Pricing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Shipment extends Model
{
    public const STATUSES = [
        'pending' => 'Diproses',
        'in_transit' => 'Dalam Perjalanan',
        'delivered' => 'Terkirim',
        'delayed' => 'Terlambat',
    ];

    public const CSV_HEADINGS = [
        'No. Pengiriman', 'Pelanggan', 'Ekspedisi', 'Asal', 'Tujuan', 'Moda',
        'Berat (kg)', 'Ongkir (Rp)', 'Tanggal Kirim', 'ETA', 'Tanggal Diterima', 'Status',
    ];

    protected $fillable = [
        'shipment_no', 'customer', 'customer_id', 'courier_id', 'carrier_id',
        'origin', 'destination', 'origin_lat', 'origin_lng', 'dest_lat', 'dest_lng',
        'weight_kg', 'description', 'shipped_at', 'eta', 'delivered_at', 'status',
        'transport_mode', 'shipping_cost', 'items_total',
    ];

    protected function casts(): array
    {
        return [
            'shipped_at' => 'date',
            'eta' => 'date',
            'delivered_at' => 'date',
            'weight_kg' => 'float',
            'shipping_cost' => 'float',
            'items_total' => 'float',
            'origin_lat' => 'float',
            'origin_lng' => 'float',
            'dest_lat' => 'float',
            'dest_lng' => 'float',
        ];
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function customerUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderByDesc('event_time')->orderByDesc('id');
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function getModeInfoAttribute(): array
    {
        return Pricing::MODES[$this->transport_mode] ?? Pricing::MODES['land'];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * Batasi data sesuai peran: admin melihat semua, pelanggan hanya miliknya,
     * kurir hanya tugas yang ditugaskan kepadanya.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return match ($user->role) {
            'customer' => $query->where('customer_id', $user->id),
            'courier' => $query->where('courier_id', $user->id),
            default => $query,
        };
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function ($q, $term) {
                $q->where(function ($w) use ($term) {
                    $w->where('shipment_no', 'like', "%{$term}%")
                        ->orWhere('customer', 'like', "%{$term}%")
                        ->orWhere('origin', 'like', "%{$term}%")
                        ->orWhere('destination', 'like', "%{$term}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['carrier_id'] ?? null, fn ($q, $v) => $q->where('carrier_id', $v))
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->whereDate('shipped_at', '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->whereDate('shipped_at', '<=', $v));
    }

    public static function generateNumber(): string
    {
        $next = (int) static::max('id') + 1;

        do {
            $number = sprintf('SHP-%s-%06d', now()->format('Y'), $next++);
        } while (static::where('shipment_no', $number)->exists());

        return $number;
    }

    /**
     * Catat aktivitas pelacakan, perbarui status pengiriman,
     * lalu kirim notifikasi dan catat ke audit log.
     */
    public function recordEvent(string $status, string $location, string $description, $time = null, ?User $by = null): TrackingEvent
    {
        $time = $time ? Carbon::parse($time) : now();

        $event = $this->trackingEvents()->create([
            'status' => $status,
            'location' => $location,
            'description' => $description,
            'event_time' => $time,
        ]);

        $this->status = $status;
        $this->delivered_at = $status === 'delivered' ? $time->toDateString() : null;
        $this->save();

        $label = self::STATUSES[$status] ?? $status;

        if ($this->customer_id && (! $by || $by->id !== $this->customer_id)) {
            Notify::user(
                $this->customer_id,
                'Status pengiriman diperbarui',
                $this->shipment_no.' — '.$label.': '.$description,
                route('tracking.show', $this),
                'status'
            );
        }

        if ($status === 'delayed' && $by && ! $by->isAdmin()) {
            Notify::admins(
                'Pengiriman terlambat',
                $this->shipment_no.' dilaporkan terlambat oleh '.$by->name.'.',
                route('tracking.show', $this),
                'warning'
            );
        }

        Audit::log('status', $this->shipment_no.' diperbarui menjadi '.$label.' di '.$location.'.', $this->shipment_no);

        return $event;
    }

    public function csvRow(): array
    {
        return [
            $this->shipment_no,
            $this->customer,
            $this->carrier?->name,
            $this->origin,
            $this->destination,
            $this->mode_info['label'],
            $this->weight_kg,
            $this->shipping_cost,
            $this->shipped_at?->format('Y-m-d'),
            $this->eta?->format('Y-m-d'),
            $this->delivered_at?->format('Y-m-d'),
            $this->status_label,
        ];
    }
}
