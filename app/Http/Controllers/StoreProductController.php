<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StoreProductController extends Controller
{
    public function index()
    {
        $products = Product::with([
            'images',
            'variants'
        ])
        ->latest('created_at')
        ->get();

        return view('products.index', compact('products'));
    }
}
