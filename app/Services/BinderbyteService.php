<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class BinderbyteService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.binderbyte.key') ?? '';
        $this->baseUrl = config('services.binderbyte.url') ?? 'https://api.binderbyte.com';
    }

    /**
     * Get provinces list from Binderbyte API
     */
    public function getProvinces(): array
    {
        return Cache::remember('binderbyte_provinces', 86400, function () {
            if (!empty($this->apiKey)) {
                try {
                    $response = Http::timeout(5)->get("{$this->baseUrl}/wilayah/provinsi", [
                        'api_key' => $this->apiKey,
                    ]);

                    if ($response->successful() && ($response->json('status') == 200 || $response->json('code') == '200')) {
                        $data = $response->json('value') ?? $response->json('data') ?? [];
                        if (!empty($data)) {
                            return array_map(function ($item) {
                                return [
                                    'province_id' => (string) ($item['id'] ?? $item['id_provinsi'] ?? ''),
                                    'province'    => $item['name'] ?? $item['provinsi'] ?? '',
                                ];
                            }, $data);
                        }
                    }
                } catch (\Exception $e) {
                    // Fallback empty
                }
            }

            return [];
        });
    }

    /**
     * Get cities list by province ID from Binderbyte API
     */
    public function getCities(?string $provinceId = null): array
    {
        $cacheKey = "binderbyte_cities_" . ($provinceId ?? 'all');
        return Cache::remember($cacheKey, 86400, function () use ($provinceId) {
            if (!empty($this->apiKey) && $provinceId) {
                try {
                    $response = Http::timeout(5)->get("{$this->baseUrl}/wilayah/kabupaten", [
                        'api_key'     => $this->apiKey,
                        'id_provinsi' => $provinceId,
                    ]);

                    if ($response->successful() && ($response->json('status') == 200 || $response->json('code') == '200')) {
                        $data = $response->json('value') ?? $response->json('data') ?? [];
                        if (!empty($data)) {
                            return array_map(function ($item) {
                                $name = $item['name'] ?? $item['kabupaten'] ?? '';
                                return [
                                    'city_id'     => (string) ($item['id'] ?? $item['id_kabupaten'] ?? ''),
                                    'province_id' => (string) ($item['id_provinsi'] ?? ''),
                                    'city_name'   => $name,
                                    'type'        => \Illuminate\Support\Str::contains(strtoupper($name), 'KOTA') ? 'Kota' : 'Kabupaten',
                                ];
                            }, $data);
                        }
                    }
                } catch (\Exception $e) {
                    // Fallback empty
                }
            }

            return [];
        });
    }

    /**
     * Get districts (Kecamatan) list by regency/city ID from Binderbyte API
     */
    public function getDistricts(string $regencyId): array
    {
        $cacheKey = "binderbyte_districts_{$regencyId}";
        return Cache::remember($cacheKey, 86400, function () use ($regencyId) {
            if (!empty($this->apiKey) && $regencyId) {
                try {
                    $response = Http::timeout(4)->get("{$this->baseUrl}/wilayah/kecamatan", [
                        'api_key'      => $this->apiKey,
                        'id_kabupaten' => $regencyId,
                    ]);

                    if ($response->successful() && ($response->json('status') == 200 || $response->json('code') == '200')) {
                        $data = $response->json('value') ?? $response->json('data') ?? [];
                        if (!empty($data)) {
                            return array_map(function ($item) {
                                return [
                                    'district_id' => (string) ($item['id'] ?? $item['id_kecamatan'] ?? ''),
                                    'regency_id'  => (string) ($item['id_kabupaten'] ?? ''),
                                    'district'    => $item['name'] ?? $item['kecamatan'] ?? '',
                                ];
                            }, $data);
                        }
                    }
                } catch (\Exception $e) {
                    // Fallback
                }
            }

            return [];
        });
    }

    /**
     * Get subdistricts (Kelurahan/Desa) list by district ID from Binderbyte API
     */
    public function getSubdistricts(string $districtId): array
    {
        $cacheKey = "binderbyte_subdistricts_{$districtId}";
        return Cache::remember($cacheKey, 86400, function () use ($districtId) {
            if (!empty($this->apiKey) && $districtId) {
                try {
                    $response = Http::timeout(4)->get("{$this->baseUrl}/wilayah/kelurahan", [
                        'api_key'      => $this->apiKey,
                        'id_kecamatan' => $districtId,
                    ]);

                    if ($response->successful() && ($response->json('status') == 200 || $response->json('code') == '200')) {
                        $data = $response->json('value') ?? $response->json('data') ?? [];
                        if (!empty($data)) {
                            return array_map(function ($item) {
                                return [
                                    'subdistrict_id' => (string) ($item['id'] ?? $item['id_kelurahan'] ?? ''),
                                    'district_id'    => (string) ($item['id_kecamatan'] ?? ''),
                                    'subdistrict'    => $item['name'] ?? $item['kelurahan'] ?? '',
                                ];
                            }, $data);
                        }
                    }
                } catch (\Exception $e) {
                    // Fallback
                }
            }

            return [];
        });
    }

    /**
     * Calculate shipping costs via Binderbyte Shipping API or fallback rate matrix
     */
    public function getShippingCost(string $origin, string $destination, int $weight = 1000, string $courier = 'jne'): array
    {
        $cacheKey = "binderbyte_cost_{$origin}_{$destination}_{$weight}_{$courier}";

        return Cache::remember($cacheKey, 3600, function () use ($origin, $destination, $weight, $courier) {
            if (!empty($this->apiKey)) {
                try {
                    $response = Http::timeout(5)->get("{$this->baseUrl}/v1/cost", [
                        'api_key'     => $this->apiKey,
                        'courier'     => strtolower($courier),
                        'origin'      => $origin,
                        'destination' => $destination,
                        'weight'      => $weight,
                    ]);

                    if ($response->successful() && ($response->json('status') == 200 || $response->json('code') == '200')) {
                        $costs = $response->json('data.costs') ?? $response->json('data.results') ?? $response->json('data') ?? [];
                        if (!empty($costs) && is_array($costs)) {
                            return array_map(function ($item) use ($courier) {
                                return [
                                    'service'     => $item['service'] ?? $item['code'] ?? 'REG',
                                    'description' => $item['description'] ?? $item['name'] ?? 'Layanan Pengiriman',
                                    'cost'        => $item['price'] ?? $item['cost'] ?? $item['value'] ?? 15000,
                                    'etd'         => $item['etd'] ?? '1-3 Hari',
                                    'courier'     => strtoupper($courier),
                                ];
                            }, $costs);
                        }
                    }
                } catch (\Exception $e) {
                    // Fallback
                }
            }

            return $this->calculateFallbackCost($origin, $destination, $weight, $courier);
        });
    }

    protected function calculateFallbackCost(string $origin, string $destination, int $weight, string $courier): array
    {
        $weightKg = max(1, ceil($weight / 1000));
        $isSameCity = ($origin === $destination);
        $courierName = strtoupper($courier);

        if ($isSameCity) {
            $regCost = 9000 * $weightKg;
            $expCost = 15000 * $weightKg;
        } else {
            $regCost = 18000 * $weightKg;
            $expCost = 28000 * $weightKg;
        }

        return [
            [
                'service'     => 'REG',
                'description' => "{$courierName} Layanan Reguler",
                'cost'        => $regCost,
                'etd'         => $isSameCity ? '1 Hari' : '2-3 Hari',
                'courier'     => $courierName,
            ],
            [
                'service'     => 'YES',
                'description' => "{$courierName} Yakin Esok Sampai / Express",
                'cost'        => $expCost,
                'etd'         => '1 Hari',
                'courier'     => $courierName,
            ]
        ];
    }
}

