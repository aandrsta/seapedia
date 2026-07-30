<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Delivery;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected function ensureHasStore()
    {
        if (!auth()->user() || !auth()->user()->store) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException(
                redirect()->route('seller.store.create')->with('info', 'Buat profil toko terlebih dahulu.')
            );
        }
    }

    public function index(Request $request)
    {
        $this->ensureHasStore();
        $store = auth()->user()->store;

        $statusFilter = $request->query('status', 'all');

        $query = Order::with(['buyer', 'items.product', 'address'])
            ->where('store_id', $store->id)
            ->latest();

        if ($statusFilter === 'perlu_diproses' || $statusFilter === 'sedang_dikemas') {
            $query->where('status', 'sedang_dikemas');
        } elseif ($statusFilter === 'menunggu_pengirim') {
            $query->where('status', 'menunggu_pengirim');
        } elseif ($statusFilter === 'sedang_dikirim') {
            $query->where('status', 'sedang_dikirim');
        } elseif ($statusFilter === 'pesanan_selesai') {
            $query->where('status', 'pesanan_selesai');
        }

        $orders = $query->paginate(10)->withQueryString();

        // Calculate counts for tab badges
        $pendingCount = Order::where('store_id', $store->id)->where('status', 'sedang_dikemas')->count();
        $readyCount   = Order::where('store_id', $store->id)->where('status', 'menunggu_pengirim')->count();
        $shippingCount = Order::where('store_id', $store->id)->where('status', 'sedang_dikirim')->count();
        $completedCount = Order::where('store_id', $store->id)->where('status', 'pesanan_selesai')->count();
        $totalCount    = Order::where('store_id', $store->id)->count();

        return view('dashboard.seller.orders.index', compact(
            'orders', 'statusFilter', 'pendingCount', 'readyCount', 'shippingCount', 'completedCount', 'totalCount'
        ));
    }

    public function show(Order $order)
    {
        $this->ensureHasStore();
        $store = auth()->user()->store;

        if ($order->store_id !== $store->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan toko lain.');
        }

        $order->load(['buyer', 'items.product', 'address', 'statusHistories', 'delivery.driver']);

        return view('dashboard.seller.orders.show', compact('order'));
    }

    public function process(Request $request, Order $order)
    {
        $this->ensureHasStore();
        $store = auth()->user()->store;

        if ($order->store_id !== $store->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan toko lain.');
        }

        if ($order->status !== 'sedang_dikemas') {
            return redirect()->back()->with('error', 'Pesanan ini sudah diproses atau berada pada status ' . $order->status);
        }

        // Update status to waiting for driver/courier
        $order->update([
            'status' => 'menunggu_pengirim',
        ]);

        // Create Status History
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status'   => 'menunggu_pengirim',
            'note'     => $request->input('note', 'Penjual telah memproses pesanan dan siap dikirim oleh Kurir SEAPEDIA.'),
        ]);

        // Create Delivery entry for Driver pickup
        Delivery::firstOrCreate(
            ['order_id' => $order->id],
            [
                'status'  => 'available',
                'earning' => $order->delivery_fee,
            ]
        );

        return redirect()->back()->with('success', 'Pesanan ' . $order->order_number . ' berhasil diproses! Pesanan kini siap diambil oleh Kurir SEAPEDIA.');
    }
}
