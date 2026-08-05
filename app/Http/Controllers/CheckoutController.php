<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    private function getCart()
    {
        return \App\Models\Cart::firstOrCreate([
            'session_id' => session()->getId(),
        ]);
    }


    public function index()
    {
        $cart = $this->getCart();

        $cart->load([
            'items.variant.product.images'
        ]);

        if ($cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Votre panier est vide.');
        }

        return view('checkout.index', compact('cart'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'wilaya' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);


        $cart = $this->getCart();

        $cart->load([
            'items.variant.product'
        ]);


        if ($cart->items->isEmpty()) {
            return back()->with('error', 'Votre panier est vide.');
        }


        $order = DB::transaction(function () use ($request, $cart) {

            // Calculate subtotal
            $subtotal = 0;

            foreach ($cart->items as $item) {

                $variant = $item->variant;

                if (!$variant) {
                    throw new \Exception('Une variante du panier est introuvable.');
                }

                if ($item->quantity > $variant->stock) {
                    throw new \Exception(
                        'Stock insuffisant pour : ' . $variant->product->name
                    );
                }

                $subtotal += $item->price * $item->quantity;
            }


            // For now delivery is free
            $deliveryFee = 0;

            $total = $subtotal + $deliveryFee;


            // Create order
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'phone' => $request->phone,
                'wilaya' => $request->wilaya,
                'address' => $request->address,
                'note' => $request->note,

                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $total,

                'status' => 'pending',
            ]);


            // Create order items
            foreach ($cart->items as $item) {

                $variant = $item->variant;

                $order->items()->create([
                    'product_variant_id' => $variant->id,

                    'product_name' => $variant->product->name,
                    'variant_name' => $variant->name,

                    'quantity' => $item->quantity,

                    'price' => $item->price,

                    'total' => $item->price * $item->quantity,
                ]);


                

            }


            // Empty cart
            $cart->items()->delete();


            return $order;
        });


        return redirect()
            ->route('checkout.confirmation', $order)
            ->with('success', 'Votre commande a été enregistrée.');
    }


    public function confirmation(Order $order)
    {
        return view('checkout.confirmation', compact('order'));
    }
}
