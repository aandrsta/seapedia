<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\DeliveryAddress;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()->deliveryAddresses()->orderBy('is_default', 'desc')->get();
        return view('buyer.addresses.index', compact('addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string'],
            'city_id' => ['nullable', 'string', 'max:50'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = auth()->user();
        $isDefault = $request->boolean('is_default');

        // If this is the first address or user checked is_default, make it default
        if ($isDefault || $user->deliveryAddresses()->count() === 0) {
            $user->deliveryAddresses()->update(['is_default' => false]);
            $isDefault = true;
        }

        $user->deliveryAddresses()->create([
            'label' => $request->label,
            'address' => $request->address,
            'city_id' => $request->city_id,
            'is_default' => $isDefault,
        ]);

        return redirect()->route('buyer.addresses.index')->with('success', 'Alamat berhasil ditambahkan!');
    }

    public function update(Request $request, DeliveryAddress $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string'],
            'city_id' => ['nullable', 'string', 'max:50'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $isDefault = $request->boolean('is_default');

        if ($isDefault) {
            auth()->user()->deliveryAddresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update([
            'label' => $request->label,
            'address' => $request->address,
            'city_id' => $request->city_id ?: $address->city_id,
            'is_default' => $isDefault || $address->is_default, // preserve default if it was already default
        ]);

        return redirect()->route('buyer.addresses.index')->with('success', 'Alamat berhasil diperbarui!');
    }

    public function destroy(DeliveryAddress $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $user = auth()->user();

        if ($address->is_default && $user->deliveryAddresses()->count() > 1) {
            // Set another address as default
            $nextAddress = $user->deliveryAddresses()->where('id', '!=', $address->id)->first();
            if ($nextAddress) {
                $nextAddress->update(['is_default' => true]);
            }
        }

        $address->delete();

        return redirect()->route('buyer.addresses.index')->with('success', 'Alamat berhasil dihapus!');
    }

    public function setDefault(DeliveryAddress $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        auth()->user()->deliveryAddresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return redirect()->route('buyer.addresses.index')->with('success', 'Alamat utama berhasil diubah!');
    }
}
