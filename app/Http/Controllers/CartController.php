<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    private function getCart(): Cart
    {
        $sessionId = session()->getId();

        return Cart::firstOrCreate([
            'session_id' => $sessionId,
        ]);
    }

        public function index()
        {
            $cart = $this->getCart();

            $cart->load([
                'items.variant.product.images'
            ]);

            return view('cart.index', compact('cart'));
        }


    public function add(Request $request)
{
    $request->validate([
        'variant_id' => ['required', 'exists:product_variants,id'],
        'quantity' => ['required', 'integer', 'min:1'],
    ]);

    $cart = $this->getCart();

    $variant = ProductVariant::findOrFail($request->variant_id);

    if ($request->quantity > $variant->stock) {
        return response()->json([
            'message' => 'Stock insuffisant.'
        ], 422);
    }

    $item = $cart->items()
        ->where('product_variant_id', $variant->id)
        ->first();

    if ($item) {

        $newQuantity = $item->quantity + $request->quantity;

        if ($newQuantity > $variant->stock) {
            return response()->json([
                'message' => 'Stock insuffisant.'
            ], 422);
        }

        $item->update([
            'quantity' => $newQuantity,
        ]);

    } else {

        $item = $cart->items()->create([
            'product_variant_id' => $variant->id,
            'quantity' => $request->quantity,
            'price' => $variant->sell_price,
        ]);
    }

    $cart->load('items');

        if ($request->redirect === 'cart') {
    return redirect()->route('cart.index');
}

// return back();







    return response()->json([
        'success' => true,
        'message' => 'Produit ajouté au panier.',
        'cart' => [
            'total_items' => $cart->total_items,
            'subtotal' => $cart->subtotal,
        ],
    ]);
}
    public function update(Request $request, $itemId)
{
    $request->validate([
        'quantity' => ['required', 'integer', 'min:1'],
    ]);

    $cart = $this->getCart();

    $item = $cart->items()
        ->where('id', $itemId)
        ->firstOrFail();

    $variant = $item->variant;

    if ($request->quantity > $variant->stock) {

        return response()->json([
            'message' => 'Stock insuffisant.'
        ], 422);

    }

    $item->update([
        'quantity' => $request->quantity,
    ]);

    $cart->load('items');

    return response()->json([
        'item' => [
            'id' => $item->id,
            'quantity' => $item->quantity,
            'line_total' => $item->line_total,
        ],

        'cart' => [
            'subtotal' => $cart->subtotal,
            'total_items' => $cart->total_items,
        ],
    ]);
    }


        public function remove($itemId)
        {
            $cart = $this->getCart();

            $item = $cart->items()
                ->where('id', $itemId)
                ->firstOrFail();

            $item->delete();

            $cart->load('items');

            return response()->json([
                'success' => true,

                'cart' => [
                    'subtotal' => $cart->subtotal,
                    'total_items' => $cart->total_items,
                ],
            ]);
        }




    public function clear()
    {
        $cart = $this->getCart();

        $cart->items()->delete();

        return back()->with('success', 'Panier vidé.');
    }
}
