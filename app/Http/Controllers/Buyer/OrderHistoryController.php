<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    /**
     * Display buyer's order history with status tabs and search/filter.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $status = $request->query('status');

        $query = Order::with(['store', 'items.product', 'statusHistories'])
            ->where('buyer_id', $user->id)
            ->latest();

        if ($status && in_array($status, ['sedang_dikemas', 'menunggu_pengirim', 'sedang_dikirim', 'pesanan_selesai', 'dikembalikan'])) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10);

        // Counts per status tab
        $counts = [
            'all' => Order::where('buyer_id', $user->id)->count(),
            'sedang_dikemas' => Order::where('buyer_id', $user->id)->where('status', 'sedang_dikemas')->count(),
            'menunggu_pengirim' => Order::where('buyer_id', $user->id)->where('status', 'menunggu_pengirim')->count(),
            'sedang_dikirim' => Order::where('buyer_id', $user->id)->where('status', 'sedang_dikirim')->count(),
            'pesanan_selesai' => Order::where('buyer_id', $user->id)->where('status', 'pesanan_selesai')->count(),
            'dikembalikan' => Order::where('buyer_id', $user->id)->where('status', 'dikembalikan')->count(),
        ];

        return view('buyer.orders.index', compact('orders', 'status', 'counts'));
    }

    /**
     * Display order detail page.
     */
    public function show(Order $order)
    {
        if ($order->buyer_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['store', 'items.product', 'address', 'statusHistories']);

        return view('buyer.orders.show', compact('order'));
    }
}
