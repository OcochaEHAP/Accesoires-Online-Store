<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
            'items.product.images',
        ]);

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        // Validate basic product information first.
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::with('options.values')
            ->findOrFail($request->product_id);

        // Build validation rules for the product's options.
        $rules = [];

        if ($product->options->isNotEmpty()) {
            $rules['options'] = [
                'required',
                'array',
                'size:' . $product->options->count(),
            ];

            foreach ($product->options as $option) {
                $rules["options.{$option->id}"] = [
                    'required',
                    'integer',
                    Rule::exists('product_option_values', 'id')
                        ->where('product_option_id', $option->id),
                ];
            }
        } else {
            $rules['options'] = ['prohibited'];
        }

        $validated = $request->validate($rules);

        // Snapshot selected option names and values.
        $selectedOptions = [];

        foreach ($product->options as $option) {
            $selectedValueId = $validated['options'][$option->id];

            $selectedValue = $option->values
                ->firstWhere('id', $selectedValueId);

            $selectedOptions[$option->name] = $selectedValue->value;
        }

        $cart = $this->getCart();

        // Find an existing item with exactly the same selections.
        $item = $cart->items()
            ->where('product_id', $product->id)
            ->get()
            ->first(function ($item) use ($selectedOptions) {
                return ($item->selected_options ?? []) === $selectedOptions;
            });

        if ($item) {
            $item->update([
                'quantity' => $item->quantity + $request->quantity,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->sell_price,
                'selected_options' => $selectedOptions ?: null,
            ]);
        }

        $cart->load('items');

        if ($request->redirect === 'cart') {
            return redirect()->route('cart.index');
        }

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
