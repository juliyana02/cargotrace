<?php

namespace App\Support;

class Cities
{
    /**
     * Daftar kota beserta koordinat [lat, lng] untuk peta rute pengiriman.
     */
    public static function all(): array
    {
        return [
            'Banda Aceh' => [5.5483, 95.3238],
            'Lhokseumawe' => [5.1801, 97.1507],
            'Medan' => [3.5952, 98.6722],
            'Pekanbaru' => [0.5071, 101.4478],
            'Batam' => [1.0456, 104.0305],
            'Padang' => [-0.9471, 100.4172],
            'Palembang' => [-2.9761, 104.7754],
            'Jakarta' => [-6.2088, 106.8456],
            'Bandung' => [-6.9175, 107.6191],
            'Semarang' => [-6.9667, 110.4167],
            'Yogyakarta' => [-7.7956, 110.3695],
            'Surabaya' => [-7.2575, 112.7521],
            'Denpasar' => [-8.6500, 115.2167],
            'Pontianak' => [-0.0263, 109.3425],
            'Balikpapan' => [-1.2379, 116.8529],
            'Makassar' => [-5.1477, 119.4327],
            'Manado' => [1.4748, 124.8421],
            'Jayapura' => [-2.5337, 140.7181],
        ];
    }

    public static function names(): array
    {
        return array_keys(self::all());
    }

    public static function coords(string $city): array
    {
        return self::all()[$city] ?? [null, null];
    }
}
