<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class IntelController extends Controller
{
    private const WEATHER_CODES = [
        0 => ['Cerah', 'ok'],
        1 => ['Cerah berawan', 'ok'],
        2 => ['Berawan sebagian', 'ok'],
        3 => ['Berawan', 'ok'],
        45 => ['Berkabut', 'warn'],
        48 => ['Kabut beku', 'warn'],
        51 => ['Gerimis ringan', 'ok'],
        53 => ['Gerimis', 'ok'],
        55 => ['Gerimis lebat', 'warn'],
        61 => ['Hujan ringan', 'ok'],
        63 => ['Hujan sedang', 'warn'],
        65 => ['Hujan lebat', 'bad'],
        80 => ['Hujan lokal ringan', 'ok'],
        81 => ['Hujan lokal sedang', 'warn'],
        82 => ['Hujan lokal deras', 'bad'],
        95 => ['Badai petir', 'bad'],
        96 => ['Badai petir dan hujan es', 'bad'],
        99 => ['Badai petir dan hujan es lebat', 'bad'],
    ];

    public function weather()
    {
        $locations = Location::where('is_active', true)->orderBy('city')->take(12)->get();
        $items = [];
        $error = null;

        if ($locations->isNotEmpty()) {
            try {
                $data = Cache::remember('intel.weather.v1', 1800, function () use ($locations) {
                    $response = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
                        'latitude' => $locations->pluck('latitude')->implode(','),
                        'longitude' => $locations->pluck('longitude')->implode(','),
                        'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                        'timezone' => 'Asia/Jakarta',
                    ]);

                    $response->throw();

                    return $response->json();
                });

                $rows = isset($data['current']) ? [$data] : (array) $data;

                foreach ($locations->values() as $i => $location) {
                    $current = $rows[$i]['current'] ?? null;
                    if (! $current) {
                        continue;
                    }

                    $code = (int) ($current['weather_code'] ?? 0);
                    $info = self::WEATHER_CODES[$code] ?? ['Kondisi tidak diketahui', 'ok'];
                    $wind = (float) ($current['wind_speed_10m'] ?? 0);
                    $level = $info[1];
                    if ($wind >= 40 && $level === 'ok') {
                        $level = 'warn';
                    }

                    $items[] = [
                        'name' => $location->name,
                        'city' => $location->city,
                        'type' => $location->type_label,
                        'temp' => round((float) ($current['temperature_2m'] ?? 0), 1),
                        'humidity' => (int) ($current['relative_humidity_2m'] ?? 0),
                        'wind' => round($wind, 1),
                        'condition' => $info[0],
                        'level' => $level,
                    ];
                }
            } catch (\Throwable $e) {
                Cache::forget('intel.weather.v1');
                $error = 'Data cuaca tidak dapat dimuat. Periksa koneksi internet lalu muat ulang halaman.';
            }
        }

        return view('intel.weather', compact('items', 'error'));
    }

    public function currency()
    {
        $wanted = [
            'USD' => 'Dolar Amerika Serikat',
            'EUR' => 'Euro',
            'SGD' => 'Dolar Singapura',
            'MYR' => 'Ringgit Malaysia',
            'JPY' => 'Yen Jepang',
            'CNY' => 'Yuan Tiongkok',
            'AUD' => 'Dolar Australia',
            'SAR' => 'Riyal Arab Saudi',
            'GBP' => 'Poundsterling Inggris',
            'THB' => 'Baht Thailand',
        ];

        $rates = [];
        $updated = null;
        $error = null;

        try {
            $data = Cache::remember('intel.currency.v1', 3600, function () {
                $response = Http::timeout(10)->get('https://open.er-api.com/v6/latest/USD');
                $response->throw();

                return $response->json();
            });

            if (($data['result'] ?? '') !== 'success' || empty($data['rates']['IDR'])) {
                throw new \RuntimeException('Respons kurs tidak valid.');
            }

            $idrPerUsd = (float) $data['rates']['IDR'];

            foreach ($wanted as $code => $name) {
                $perUsd = (float) ($data['rates'][$code] ?? 0);
                if ($perUsd > 0) {
                    $rates[] = [
                        'code' => $code,
                        'name' => $name,
                        'idr' => $idrPerUsd / $perUsd,
                    ];
                }
            }

            $updated = $data['time_last_update_utc'] ?? null;
        } catch (\Throwable $e) {
            Cache::forget('intel.currency.v1');
            $error = 'Data kurs tidak dapat dimuat. Periksa koneksi internet lalu muat ulang halaman.';
        }

        return view('intel.currency', compact('rates', 'updated', 'error'));
    }
}
