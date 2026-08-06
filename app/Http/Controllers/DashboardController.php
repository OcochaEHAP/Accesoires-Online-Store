<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingOrders = Order::where('status', 'pending')->count();

        $confirmedOrders = Order::where('status', 'confirmed')->count();

        $totalRevenue = Order::whereIn('status', [
            'confirmed',
            'shipped',
            'delivered',
        ])->sum('total');

        $productsCount = Product::count();

        $recentOrders = Order::latest()
            ->take(5)
            ->get();

        $outOfStockProducts = Product::with('variants')
            ->get()
            ->filter(fn ($product) => $product->variants->sum('stock') == 0)
            ->take(5);

        return view('admin.dashboard', compact(
            'pendingOrders',
            'confirmedOrders',
            'totalRevenue',
            'productsCount',
            'recentOrders',
            'outOfStockProducts'
        ));
    }
}
