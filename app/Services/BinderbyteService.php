<?php

namespace App\Services;

class BinderbyteService
{
    protected WilayahService $wilayahService;

    public function __construct(WilayahService $wilayahService)
    {
        $this->wilayahService = $wilayahService;
    }

    public function getProvinces(): array
    {
        return $this->wilayahService->getProvinces();
    }

    public function getCities(string $provinceId): array
    {
        return $this->wilayahService->getCities($provinceId);
    }

    public function getDistricts(string $regencyId): array
    {
        return $this->wilayahService->getDistricts($regencyId);
    }

    public function getSubdistricts(string $districtId): array
    {
        return $this->wilayahService->getSubdistricts($districtId);
    }
}
