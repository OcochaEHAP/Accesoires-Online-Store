<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use  Illuminate\Validation\Validator;
use Illuminate\Support\Str;


class ProductController extends Controller
{
    //
    public function store(Request $request) {


                    $validated = request()->validate([
                        'name' => 'required|string',
                        'description' => 'required|string',
                        'sku' => 'required|string',
                        'has_variants' => 'sometimes|boolean'
                    ]);

                $validated['slug'] = Str::slug($validated['name']);
                $product = Product::create($validated);

                if ($request->filled('variants')) {

                foreach ($request->variants as $variant) {

                    $product->variants()->create([
                        'name'       => $variant['name'],
                        'cost_price' => $variant['cost_price'],
                        'sell_price' => $variant['sell_price'],
                        'stock'      => $variant['stock'],
                    ]);
                }

                } else {

                    $product->variants()->create([

                        'name' => 'DEFAULT',

                        'cost_price' => $request->cost_price,

                        'sell_price' => $request->sell_price,

                        'stock' => $request->stock,

                    ]);

                }

        }


    public function index(Request $request) {

    $products = Product::all();

    return view('admin.products.index', compact('products'));


    }



    public function destroy(Request $request) {

    // $product = 
    }



        }
