<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BinderbyteService;

class LocationController extends Controller
{
    protected BinderbyteService $binderbyte;

    public function __construct(BinderbyteService $binderbyte)
    {
        $this->binderbyte = $binderbyte;
    }

    public function provinces()
    {
        return response()->json($this->binderbyte->getProvinces());
    }

    public function regencies($provinceId)
    {
        return response()->json($this->binderbyte->getCities((string)$provinceId));
    }

    public function districts($regencyId)
    {
        return response()->json($this->binderbyte->getDistricts((string)$regencyId));
    }

    public function subdistricts($districtId)
    {
        return response()->json($this->binderbyte->getSubdistricts((string)$districtId));
    }
}
