<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BinderbyteService;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    protected BinderbyteService $binderbyte;

    public function __construct(BinderbyteService $binderbyte)
    {
        $this->binderbyte = $binderbyte;
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'origin'      => 'required|string',
            'destination' => 'required|string',
            'weight'      => 'nullable|integer|min:1',
            'courier'     => 'nullable|string',
        ]);

        $weight = $request->input('weight', 1000);
        $courier = $request->input('courier', 'jne');

        $costs = $this->binderbyte->getShippingCost(
            (string) $request->origin,
            (string) $request->destination,
            $weight,
            $courier
        );

        return response()->json([
            'success' => true,
            'data'    => $costs,
        ]);
    }
}
