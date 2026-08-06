<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{

public function index(Request $request)
{
    $query = Order::query();

    // Search
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('customer_name', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");

            if (is_numeric($search)) {
                $q->orWhere('id', $search);
            }
        });
    }

    // Status
    if ($request->filled('status')) {

        $query->where('status', $request->status);
    }

    // Sort
    if ($request->sort === 'oldest') {

        $query->oldest();

    } else {

        $query->latest();
    }

    $orders = $query->paginate(15)->withQueryString();

    $pendingOrders = Order::where('status', 'pending')->count();

    return view('admin.orders.index', compact(
        'orders',
        'pendingOrders'
    ));
}


    public function show(Order $order)
    {
        $order->load('items');

        return view('admin.orders.show', compact('order'));
    }


    public function updateStatus(Request $request, Order $order)
{
    $request->validate([
        'status' => [
            'required',
            'in:pending,confirmed,shipped,delivered,cancelled',
        ],
    ]);

    $newStatus = $request->status;
    $oldStatus = $order->status;


    // Nothing changed
    if ($oldStatus === $newStatus) {
        return back();
    }


    /*
    |--------------------------------------------------------------------------
    | CONFIRM ORDER
    |--------------------------------------------------------------------------
    */

    if ($oldStatus === 'pending' && $newStatus === 'confirmed') {
        // dd('till here');
        foreach ($order->items as $item) {
            // dd('till here');
            $variant = $item->variant;
            // dd('till here');
            if (!$variant) {
                return back()->with(
                    'error',
                    'Une variante de produit est introuvable.'
                );
            }

            if ($variant->stock < $item->quantity) {
                return back()->with(
                    'error',
                    'Stock insuffisant pour : ' . $item->product_name
                );
            }
        }


        // Reduce stock
        foreach ($order->items as $item) {
            $variant = $item->variant;

             $variant->update([
            'stock' => $variant->stock - $item->quantity,
        ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | CANCEL CONFIRMED ORDER
    |--------------------------------------------------------------------------
    */

    if (
        $oldStatus === 'confirmed' &&
        $newStatus === 'cancelled'
    ) {

        foreach ($order->items as $item) {

            $variant = $item->variant;

            if ($variant) {

                $variant->update([
            'stock' => $variant->stock + $item->quantity,
        ]);
            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS
    |--------------------------------------------------------------------------
    */

    $order->update([
        'status' => $newStatus,
    ]);


    return back()->with(
        'success',
        'Statut de la commande mis à jour.'
    );
}





public function updateDeliveryFee(Request $request, Order $order)
{
    $request->validate([
        'delivery_fee' => [
            'required',
            'numeric',
            'min:0',
        ],
    ]);

    $deliveryFee = $request->delivery_fee;

    $order->update([
        'delivery_fee' => $deliveryFee,
        'total' => $order->subtotal + $deliveryFee,
    ]);

    return back()->with(
        'success',
        'Frais de livraison mis à jour.'
    );
}
}
