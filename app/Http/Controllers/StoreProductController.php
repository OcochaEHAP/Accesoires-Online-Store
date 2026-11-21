<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;



class StoreProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('images');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    public function show($slug)
    {
        $product = Product::with([
            'images',
            'options.values',
        ])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('products.show', compact('product'));
    }
}
