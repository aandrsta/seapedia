<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WilayahService
{
    protected string $baseUrl = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    public function getProvinces(): array
    {
        return Cache::remember('wilayah_provinces', 86400, function () {
            try {
                $response = Http::withoutVerifying()->get("{$this->baseUrl}/provinces.json");
                if ($response->successful()) {
                    return collect($response->json())->map(function ($item) {
                        return [
                            'province_id' => (string) $item['id'],
                            'province'    => ucwords(strtolower($item['name'])),
                        ];
                    })->toArray();
                }
            } catch (\Exception $e) {
                // Return default fallback
            }

            return [
                ['province_id' => '31', 'province' => 'DKI Jakarta'],
                ['province_id' => '32', 'province' => 'Jawa Barat'],
                ['province_id' => '33', 'province' => 'Jawa Tengah'],
                ['province_id' => '35', 'province' => 'Jawa Timur'],
                ['province_id' => '51', 'province' => 'Bali'],
            ];
        });
    }

    public function getCities(string $provinceId): array
    {
        return Cache::remember("wilayah_cities_{$provinceId}", 86400, function () use ($provinceId) {
            try {
                $response = Http::withoutVerifying()->get("{$this->baseUrl}/regencies/{$provinceId}.json");
                if ($response->successful()) {
                    return collect($response->json())->map(function ($item) use ($provinceId) {
                        $name = ucwords(strtolower($item['name']));
                        return [
                            'city_id'     => (string) $item['id'],
                            'province_id' => (string) $provinceId,
                            'city_name'   => $name,
                            'type'        => str_contains(strtoupper($item['name']), 'KOTA') ? 'Kota' : 'Kabupaten',
                        ];
                    })->toArray();
                }
            } catch (\Exception $e) {
                // Fallback
            }

            return [
                ['city_id' => '3171', 'province_id' => $provinceId, 'city_name' => 'Jakarta Selatan', 'type' => 'Kota'],
                ['city_id' => '3172', 'province_id' => $provinceId, 'city_name' => 'Jakarta Utara', 'type' => 'Kota'],
                ['city_id' => '3173', 'province_id' => $provinceId, 'city_name' => 'Jakarta Barat', 'type' => 'Kota'],
                ['city_id' => '3174', 'province_id' => $provinceId, 'city_name' => 'Jakarta Timur', 'type' => 'Kota'],
                ['city_id' => '3175', 'province_id' => $provinceId, 'city_name' => 'Jakarta Pusat', 'type' => 'Kota'],
            ];
        });
    }

    public function getDistricts(string $regencyId): array
    {
        return Cache::remember("wilayah_districts_{$regencyId}", 86400, function () use ($regencyId) {
            try {
                $response = Http::withoutVerifying()->get("{$this->baseUrl}/districts/{$regencyId}.json");
                if ($response->successful()) {
                    return collect($response->json())->map(function ($item) use ($regencyId) {
                        return [
                            'district_id' => (string) $item['id'],
                            'city_id'     => (string) $regencyId,
                            'district'    => ucwords(strtolower($item['name'])),
                        ];
                    })->toArray();
                }
            } catch (\Exception $e) {
                // Fallback
            }

            return [
                ['district_id' => '317101', 'city_id' => $regencyId, 'district' => 'Kebayoran Baru'],
                ['district_id' => '317102', 'city_id' => $regencyId, 'district' => 'Kebayoran Lama'],
                ['district_id' => '317103', 'city_id' => $regencyId, 'district' => 'Cilandak'],
            ];
        });
    }

    public function getSubdistricts(string $districtId): array
    {
        return Cache::remember("wilayah_subdistricts_{$districtId}", 86400, function () use ($districtId) {
            try {
                $response = Http::withoutVerifying()->get("{$this->baseUrl}/villages/{$districtId}.json");
                if ($response->successful()) {
                    return collect($response->json())->map(function ($item) use ($districtId) {
                        return [
                            'subdistrict_id' => (string) $item['id'],
                            'district_id'    => (string) $districtId,
                            'subdistrict'    => ucwords(strtolower($item['name'])),
                        ];
                    })->toArray();
                }
            } catch (\Exception $e) {
                // Fallback
            }

            return [
                ['subdistrict_id' => '3171011', 'district_id' => $districtId, 'subdistrict' => 'Senayan'],
                ['subdistrict_id' => '3171012', 'district_id' => $districtId, 'subdistrict' => 'Gunung'],
            ];
        });
    }
}
