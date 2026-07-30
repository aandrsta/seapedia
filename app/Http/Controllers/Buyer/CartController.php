<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the buyer's shopping cart grouped by Store.
     */
    public function index()
    {
        $cartItems = CartItem::with(['product.store'])
            ->where('user_id', auth()->id())
            ->get();

        // Group items by store_id
        $groupedCart = $cartItems->groupBy(function ($item) {
            return $item->product->store_id ?? 0;
        });

        return view('cart.index', compact('groupedCart'));
    }

    /**
     * Add a product to the cart or update quantity if it already exists.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::with('store')->findOrFail($request->product_id);

        // Prevent buying products from user's own store
        $userStore = auth()->user()->store;
        if ($userStore && $product->store_id === $userStore->id) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Anda tidak dapat membeli produk dari toko Anda sendiri.'], 403);
            }
            return redirect()->back()->with('error', 'Anda tidak dapat membeli produk dari toko Anda sendiri.');
        }

        // Check stock availability
        if ($request->quantity > $product->stock) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Jumlah melebihi stok produk yang tersedia (' . $product->stock . ').'], 422);
            }
            return redirect()->back()->with('error', 'Jumlah melebihi stok produk yang tersedia (' . $product->stock . ').');
        }

        $cartItem = CartItem::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $newQty = $cartItem->quantity + $request->quantity;
            if ($newQty > $product->stock) {
                return redirect()->back()->with('error', 'Jumlah total di keranjang melebihi stok yang tersedia.');
            }
            $cartItem->update(['quantity' => $newQty]);
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => $request->quantity,
            ]);
        }

        if ($request->wantsJson()) {
            $totalItems = CartItem::where('user_id', auth()->id())->sum('quantity');
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang!',
                'cart_count' => $totalItems,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Update the specified cart item quantity.
     */
    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($request->quantity > $cartItem->product->stock) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok produk yang tersedia.');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'quantity' => $cartItem->quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Jumlah barang berhasil diperbarui!');
    }

    /**
     * Remove the specified item from cart.
     */
    public function destroy(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
