<?php

namespace App\Support;

class Pricing
{
    /**
     * Moda transportasi pengiriman beserta tarif dan kecepatan perkiraan.
     * Tarif bersifat simulasi untuk keperluan demo sistem.
     */
    public const MODES = [
        'air' => [
            'label' => 'Udara',
            'vehicle' => 'Pesawat',
            'icon' => 'plane',
            'base' => 30000,
            'per_kg_100km' => 900,
            'km_per_day' => 2500,
            'handling_days' => 0,
            'note' => 'Tercepat. Cocok untuk barang kecil atau mendesak.',
        ],
        'sea' => [
            'label' => 'Laut',
            'vehicle' => 'Kapal',
            'icon' => 'ship',
            'base' => 15000,
            'per_kg_100km' => 120,
            'km_per_day' => 350,
            'handling_days' => 2,
            'note' => 'Paling hemat. Cocok untuk barang besar dan berat.',
        ],
        'land' => [
            'label' => 'Darat',
            'vehicle' => 'Truk',
            'icon' => 'truck',
            'base' => 10000,
            'per_kg_100km' => 250,
            'km_per_day' => 450,
            'handling_days' => 1,
            'note' => 'Fleksibel untuk pengiriman antarkota.',
        ],
    ];

    public static function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $r * asin(sqrt($a));
    }

    /**
     * @return array{distance: int, cost: float, days: int}
     */
    public static function estimate(string $mode, float $weightKg, ?float $oLat, ?float $oLng, ?float $dLat, ?float $dLng): array
    {
        $m = self::MODES[$mode] ?? self::MODES['land'];

        $km = ($oLat === null || $oLng === null || $dLat === null || $dLng === null)
            ? 0.0
            : self::distanceKm($oLat, $oLng, $dLat, $dLng);

        $weight = max($weightKg, 1);
        $cost = $m['base'] + $weight * $m['per_kg_100km'] * ($km / 100);
        $cost = ceil($cost / 500) * 500;
        $days = max(1, (int) ceil($km / $m['km_per_day']) + $m['handling_days']);

        return [
            'distance' => (int) round($km),
            'cost' => (float) $cost,
            'days' => $days,
        ];
    }

    /** Data tarif untuk perhitungan langsung di browser (JavaScript). */
    public static function config(): array
    {
        $out = [];
        foreach (self::MODES as $key => $m) {
            $out[$key] = [
                'label' => $m['label'],
                'vehicle' => $m['vehicle'],
                'base' => $m['base'],
                'per_kg_100km' => $m['per_kg_100km'],
                'km_per_day' => $m['km_per_day'],
                'handling_days' => $m['handling_days'],
            ];
        }

        return $out;
    }
}
