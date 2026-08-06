<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{


public function index()
{
    // $latestProducts = Product::with([
    //     'images',
    //     'variants',
    // ])
    // ->latest()
    // ->take(8)
    // ->get();

    // return view('home', compact('latestProducts'));
    return view('home');
    }
}
