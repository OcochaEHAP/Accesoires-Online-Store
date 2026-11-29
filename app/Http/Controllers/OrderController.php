<?php

namespace App\Http\Controllers;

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

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sorting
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

        if ($order->status === $request->status) {
            return back();
        }

        $order->update([
            'status' => $request->status,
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
