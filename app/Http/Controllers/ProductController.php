<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use  Illuminate\Validation\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    //

    public function store(Request $request)
    {
        $hasOptions = $request->boolean('has_options');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:255', 'unique:products,sku'],
            'description' => ['nullable', 'string'],

            'cost_price' => ['required', 'numeric', 'min:0'],
            'sell_price' => ['nullable', 'numeric', 'min:0'],

            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:5120'],
        ];

        if ($hasOptions) {
            $rules['options'] = ['required', 'array', 'min:1'];
            $rules['options.*.name'] = [
                'required',
                'string',
                'max:255',
                'distinct:ignore_case',
            ];
            $rules['options.*.values'] = ['required', 'array', 'min:1'];
            $rules['options.*.values.*.value'] = [
                'required',
                'string',
                'max:255',
                'distinct:ignore_case',
            ];
        }

        $validated = $request->validate($rules);

        $product = DB::transaction(function () use ($validated, $hasOptions, $request) {

            $product = Product::create([
                'name' => $validated['name'],
                'slug' => Product::generateUniqueSlug($validated['name']),
                'sku' => $validated['sku'] ?? null,
                'description' => $validated['description'] ?? null,
                'has_options' => $hasOptions,
                'cost_price' => $validated['cost_price'],
                'sell_price' => $validated['sell_price'] ?? null,
            ]);

            if ($hasOptions) {
                foreach ($validated['options'] as $optionPosition => $optionData) {

                    $option = $product->options()->create([
                        'name' => trim($optionData['name']),
                        'position' => $optionPosition,
                    ]);

                    foreach ($optionData['values'] as $valuePosition => $valueData) {
                        $option->values()->create([
                            'value' => trim($valueData['value']),
                            'position' => $valuePosition,
                        ]);
                    }
                }
            }

            // Store product images
            $sortOrder = 0;

            foreach ($request->file('images', []) as $image) {
                if (!$image || !$image->isValid()) {
                    continue;
                }

                $path = $image->store('products', 'public');

                $product->images()->create([
                    'image' => basename($path),
                    'sort_order' => $sortOrder++,
                ]);
            }

            return $product;
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }









    public function index(Request $request)
    {
        $query = Product::query();

        /*
            |--------------------------------------------------------------------------
            | Search
            |--------------------------------------------------------------------------
            */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                    // ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }


        /*
        |--------------------------------------------------------------------------
        | Stock
        |--------------------------------------------------------------------------
        */

        if ($request->filled('stock')) {

            if ($request->stock === 'available') {

                $query->whereHas('variants', function ($q) {
                    $q->where('stock', '>', 0);
                });
            }

            if ($request->stock === 'out') {

                $query->whereDoesntHave('variants', function ($q) {
                    $q->where('stock', '>', 0);
                });
            }
        }

        /*
            |--------------------------------------------------------------------------
            | Sort
            |--------------------------------------------------------------------------
            */

        switch ($request->sort) {

            case 'oldest':
                $query->oldest();
                break;

            case 'name':
                $query->orderBy('name');
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.products.index',
            compact('products')
        );
    }

    public function edit(Product $product)
    {
        $product->load('options.values', 'images');

        return view('admin.products.edit', compact('product'));
    }


    public function update(Request $request, Product $product)
    {
        $hasOptions = $request->boolean('has_options');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'cost_price' => ['required', 'numeric', 'min:0'],
            'sell_price' => ['nullable', 'numeric', 'min:0'],

            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:5120'],
        ];

        if ($hasOptions) {
            $rules['options'] = ['required', 'array', 'min:1'];
            $rules['options.*.name'] = [
                'required',
                'string',
                'max:255',
                'distinct:ignore_case',
            ];
            $rules['options.*.values'] = ['required', 'array', 'min:1'];
            $rules['options.*.values.*.value'] = [
                'required',
                'string',
                'max:255',
                'distinct:ignore_case',
            ];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $hasOptions, $product) {

            $product->update([
                'name' => $validated['name'],
                'slug' => Product::generateUniqueSlug(
                    $validated['name'],
                    $product->id
                ),
                'sku' => $validated['sku'] ?? null,
                'description' => $validated['description'] ?? null,
                'has_options' => $hasOptions,
                'cost_price' => $validated['cost_price'],
                'sell_price' => $validated['sell_price'] ?? null,
            ]);

            // Remove previous options and their values
            $product->options()->delete();

            // Recreate options if this is a configurable product
            if ($hasOptions) {
                foreach ($validated['options'] as $optionPosition => $optionData) {

                    $option = $product->options()->create([
                        'name' => trim($optionData['name']),
                        'position' => $optionPosition,
                    ]);

                    foreach ($optionData['values'] as $valuePosition => $valueData) {
                        $option->values()->create([
                            'value' => trim($valueData['value']),
                            'position' => $valuePosition,
                        ]);
                    }
                }
            }
        });

        // Append newly uploaded images
        foreach ($request->file('images', []) as $image) {
            $path = $image->store('products', 'public');

            $product->images()->create([
                'image' => basename($path),
                'sort_order' => ($product->images()->max('sort_order') ?? -1) + 1,
            ]);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function deleteImage(Product $product, ProductImage $image)
    {

        if ($image->product_id != $product->id) {
            abort(404);
        } else {
            Storage::disk('public')->delete($image->image);

            $image->delete();


            return back()->with('image delted succefully');
        }
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()
            ->route('products.index')
            ->with('success', 'Product Deleted successfully.');
    }
}
