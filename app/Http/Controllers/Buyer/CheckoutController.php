<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Internal SEAPEDIA Delivery Services (Handled by SEAPEDIA Drivers)
     * Rules:
     * - Instant: Maksimal 1 Kota/Kabupaten yang sama.
     * - Same Day: Maksimal 1 Provinsi yang sama.
     * - Reguler Logistics: Bebas (Seluruh Indonesia).
     */
    protected function getShippingOptionsForStores($groupedCart, $selectedAddress): array
    {
        $storeOptions = [];

        // Helper helper to extract City/Regency & Province from address or city_id
        $destCityId = $selectedAddress->city_id ?? null;
        $destAddress = strtolower($selectedAddress->address ?? '');

        foreach ($groupedCart as $storeId => $items) {
            $store = $items->first()->product->store ?? null;
            $storeCityId = $store->city_id ?? null;
            $storeAddress = strtolower($store->address ?? '');

            // 1. Determine if Same City / Regency
            $isSameCity = false;
            if ($storeCityId && $destCityId && $storeCityId === $destCityId) {
                $isSameCity = true;
            } else {
                // Parse city name comparison from full address text if city_id is missing/unmatched
                $storeLocation = strtolower($store ? $store->location : '');
                if (!empty($storeLocation) && str_contains($destAddress, $storeLocation)) {
                    $isSameCity = true;
                }
            }

            // 2. Determine if Same Province
            $isSameProvince = $isSameCity;
            if (!$isSameProvince && !empty($destAddress) && !empty($storeAddress)) {
                // Extract last segment (Province) from comma-separated address
                $destParts = array_map('trim', explode(',', $destAddress));
                $storeParts = array_map('trim', explode(',', $storeAddress));
                $destProv = end($destParts);
                $storeProv = end($storeParts);

                if (!empty($destProv) && !empty($storeProv) && ($destProv === $storeProv || str_contains($destAddress, $storeProv))) {
                    $isSameProvince = true;
                }
            }

            // Default fallback if address parsing is minimal
            if (!$destCityId && !$storeCityId && empty($storeAddress)) {
                $isSameCity = true;
                $isSameProvince = true;
            }

            // Calculate total items count & weight (Assume 1 kg / 1000g per item if unspecified)
            $totalItemsCount = $items->sum('quantity');
            $weightKg = max(1, ceil($totalItemsCount)); // Minimum 1 KG, rounded up

            $options = [];

            // Instant Delivery: Hanya jika 1 Kota/Kabupaten (Base: 15.000 / kg)
            if ($isSameCity) {
                $instantFee = 15000 + (($weightKg - 1) * 7000);
                $options['instant'] = [
                    'name' => "Instant",
                    'fee'  => $instantFee,
                ];
            }

            // Same Day: Jika 1 Provinsi (Base: 12.000 / kg)
            if ($isSameProvince) {
                $samedayFee = 12000 + (($weightKg - 1) * 5000);
                $options['sameday'] = [
                    'name' => "Same Day",
                    'fee'  => $samedayFee,
                ];
            }

            // Reguler Logistics: Bebas ke mana saja (Base: 8.000 / kg)
            $regulerFee = 8000 + (($weightKg - 1) * 3000);
            $options['standard'] = [
                'name' => "Reguler",
                'fee'  => $regulerFee,
            ];

            $storeOptions[$storeId] = $options;
        }

        return $storeOptions;
    }

    /**
     * Display checkout summary page.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $selectedItemIds = $request->input('cart_item_ids', []);
        if (is_string($selectedItemIds)) {
            $selectedItemIds = array_filter(explode(',', $selectedItemIds));
        }

        $query = CartItem::with(['product.store'])->where('user_id', $user->id);
        
        if (!empty($selectedItemIds)) {
            $query->whereIn('id', $selectedItemIds);
        }

        $cartItems = $query->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Silakan pilih produk yang ingin di-checkout.');
        }

        // Group items by store
        $groupedCart = $cartItems->groupBy(function ($item) {
            return $item->product->store_id ?? 0;
        });

        // Load delivery addresses
        $addresses = $user->deliveryAddresses()->orderBy('is_default', 'desc')->get();
        $selectedAddress = $addresses->where('is_default', true)->first() ?: $addresses->first();

        // Get buyer wallet
        $wallet = $user->wallet ?: $user->wallet()->create(['balance' => 0.00]);

        $storeCourierOptions = $selectedAddress ? $this->getShippingOptionsForStores($groupedCart, $selectedAddress) : [];

        return view('buyer.checkout.index', compact('groupedCart', 'addresses', 'selectedAddress', 'wallet', 'storeCourierOptions', 'selectedItemIds'));
    }

    /**
     * Process checkout transaction.
     */
    public function process(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'delivery_address_id' => ['required', 'exists:delivery_addresses,id'],
            'couriers' => ['required', 'array'],
        ], [
            'delivery_address_id.required' => 'Silakan pilih alamat pengiriman.',
            'delivery_address_id.exists' => 'Alamat pengiriman tidak valid.',
        ]);

        $selectedItemIds = $request->input('cart_item_ids', []);
        if (is_string($selectedItemIds)) {
            $selectedItemIds = array_filter(explode(',', $selectedItemIds));
        }

        $query = CartItem::with(['product.store'])->where('user_id', $user->id);
        
        if (!empty($selectedItemIds)) {
            $query->whereIn('id', $selectedItemIds);
        }

        $cartItems = $query->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        // Check if any cart item belongs to user's own store
        $userStore = $user->store;
        if ($userStore) {
            foreach ($cartItems as $item) {
                if ($item->product->store_id === $userStore->id) {
                    return redirect()->route('cart.index')->with('error', 'Anda tidak dapat memproses checkout untuk produk dari toko Anda sendiri.');
                }
            }
        }

        // Check product stock for all items
        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                return redirect()->route('cart.index')->with('error', 'Stok produk "' . $item->product->name . '" tidak mencukupi (tersisa ' . $item->product->stock . ').');
            }
        }

        // Group items by store
        $groupedCart = $cartItems->groupBy(function ($item) {
            return $item->product->store_id ?? 0;
        });

        $selectedAddress = $user->deliveryAddresses()->find($request->delivery_address_id);
        $storeCourierOptions = $selectedAddress ? $this->getShippingOptionsForStores($groupedCart, $selectedAddress) : [];

        // Calculate subtotal, delivery fee, PPN (12%), and grand total across all orders
        $totalSubtotal = 0;
        $totalDeliveryFee = 0;

        $storeOrdersData = [];

        foreach ($groupedCart as $storeId => $items) {
            $storeSubtotal = 0;
            foreach ($items as $item) {
                $storeSubtotal += ($item->product->price * $item->quantity);
            }

            $availableOptions = $storeCourierOptions[$storeId] ?? [];
            $selectedCourierKey = $request->input("couriers.{$storeId}");

            if (isset($availableOptions[$selectedCourierKey])) {
                $courier = $availableOptions[$selectedCourierKey];
            } else {
                $courier = reset($availableOptions) ?: ['name' => 'Kurir Reguler', 'fee' => 10000];
            }

            $deliveryFee = $courier['fee'];

            // Map selectedCourierKey to valid DB enum ['instant', 'next_day', 'regular']
            $deliveryMethodEnum = 'regular';
            if ($selectedCourierKey === 'instant') {
                $deliveryMethodEnum = 'instant';
            } elseif (in_array($selectedCourierKey, ['sameday', 'next_day'])) {
                $deliveryMethodEnum = 'next_day';
            }

            $storePpn = round(($storeSubtotal + $deliveryFee) * 0.12, 2);
            $storeTotal = $storeSubtotal + $deliveryFee + $storePpn;

            $totalSubtotal += $storeSubtotal;
            $totalDeliveryFee += $deliveryFee;

            $storeOrdersData[] = [
                'store_id' => $storeId,
                'items' => $items,
                'subtotal' => $storeSubtotal,
                'delivery_fee' => $deliveryFee,
                'delivery_method' => $deliveryMethodEnum,
                'ppn_amount' => $storePpn,
                'total' => $storeTotal,
            ];
        }

        $grandTotalPpn = round(($totalSubtotal + $totalDeliveryFee) * 0.12, 2);
        $grandTotal = $totalSubtotal + $totalDeliveryFee + $grandTotalPpn;

        // Check Wallet Balance
        $wallet = $user->wallet ?: $user->wallet()->create(['balance' => 0.00]);
        if ($wallet->balance < $grandTotal) {
            return redirect()->back()->with('error', 'Saldo Wallet Anda tidak mencukupi. Saldo Anda: Rp ' . number_format($wallet->balance, 0, ',', '.') . ' (Dibutuhkan: Rp ' . number_format($grandTotal, 0, ',', '.') . '). Silakan Top Up terlebih dahulu.');
        }

        // Execute DB Transaction
        $createdOrders = [];

        try {
            DB::transaction(function () use ($user, $request, $wallet, $grandTotal, $storeOrdersData, $cartItems, &$createdOrders) {
                
                // 1. Deduct Wallet Balance
                $wallet->decrement('balance', $grandTotal);

                // 2. Log Wallet Transaction
                WalletTransaction::create([
                    'wallet_id' => $wallet->id,
                    'type' => 'payment',
                    'amount' => $grandTotal,
                    'description' => 'Pembayaran pesanan toko di SEAPEDIA',
                ]);

                foreach ($storeOrdersData as $data) {
                    // Unique order number format: ORD-{timestamp}-{random}
                    $orderNumber = 'ORD-' . time() . '-' . strtoupper(Str::random(5));

                    // Create Order
                    $order = Order::create([
                        'order_number' => $orderNumber,
                        'buyer_id' => $user->id,
                        'store_id' => $data['store_id'],
                        'delivery_address_id' => $request->delivery_address_id,
                        'delivery_method' => $data['delivery_method'],
                        'subtotal' => $data['subtotal'],
                        'discount_amount' => 0,
                        'delivery_fee' => $data['delivery_fee'],
                        'ppn_amount' => $data['ppn_amount'],
                        'total' => $data['total'],
                        'status' => 'sedang_dikemas',
                    ]);

                    // Create OrderItems & Decrease Product Stock
                    foreach ($data['items'] as $item) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $item->product_id,
                            'product_name' => $item->product->name,
                            'product_price' => $item->product->price,
                            'quantity' => $item->quantity,
                            'subtotal' => $item->product->price * $item->quantity,
                        ]);

                        // Decrease product stock
                        $item->product->decrement('stock', $item->quantity);
                    }

                    // Create initial OrderStatusHistory
                    OrderStatusHistory::create([
                        'order_id' => $order->id,
                        'status' => 'sedang_dikemas',
                        'note' => 'Pembayaran berhasil via Wallet. Pesanan sedang diproses oleh penjual.',
                    ]);

                    $createdOrders[] = $order;
                }

                // 3. Clear only purchased cart items
                $purchasedItemIds = $cartItems->pluck('id')->toArray();
                CartItem::whereIn('id', $purchasedItemIds)->delete();
            });
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses transaksi pesanan: ' . $e->getMessage());
        }

        $firstOrder = reset($createdOrders);
        return redirect()->route('buyer.orders.show', $firstOrder->id)
            ->with('payment_success', true)
            ->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses oleh penjual.');
    }

    /**
     * Display checkout success page.
     */
    public function success(Order $order)
    {
        if ($order->buyer_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.product', 'store', 'address']);

        return view('buyer.checkout.success', compact('order'));
    }
}
