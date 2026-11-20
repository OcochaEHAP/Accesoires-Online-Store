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

        DB::transaction(function () use ($validated, $hasOptions, &$product) {

            $product = Product::create([
                'name' => $validated['name'],
                'slug' => Product::generateUniqueSlug($validated['name']),
                'sku' => $validated['sku'] ?? null,
                'description' => $validated['description'] ?? null,
                'has_options' => $hasOptions,
                'cost_price' => $validated['cost_price'],
                'sell_price' => $validated['sell_price'] ?? null,
            ]);

            if (!$hasOptions) {
                return;
            }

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
        });

        // Store product images
        foreach ($request->file('images', []) as $image) {
            $path = $image->store('products', 'public');

            $product->images()->create([
                'image' => basename($path),
                'sort_order' => $product->images()->count(),
            ]);
        }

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
            $product->load('variants', 'images');

            return view('admin.products.edit', compact('product'));
        }


        public function update(Request $request, Product $product)
        {
            // dd($request->all());
            $validated = $request->validate([
                'name' => 'required|string',
                'description' => 'required|string',
                // 'sku' => 'required|string',
            ]);

            DB::transaction(function () use ($request, $product, $validated) {

                // 1. Update product
               $validated['slug'] = Product::generateUniqueSlug(
                    $validated['name'],
                    $product->id
                );

                $product->update($validated);

                // 2. Delete removed variants
                if ($request->filled('deleted_variants')) {

                        $firstVariant = $product->variants()->orderBy('id')->first();

                        $product->variants()
                            ->whereIn('id', $request->deleted_variants)
                            ->where('id', '!=', $firstVariant->id)
                            ->delete();
                    }

                // 3. Update existing variants / Create new ones
                foreach ($request->variants as $variantData) {

                    if (!empty($variantData['id'])) {

                        $product->variants()
                            ->findOrFail($variantData['id'])
                            ->update([
                                'name'       => $variantData['name'],
                                'cost_price' => $variantData['cost_price'],
                                'sell_price' => $variantData['sell_price'],
                                'stock'      => $variantData['stock'],
                            ]);
                            $product['has_variants'] = 1;
                    } else {

                        $product->variants()->create([
                            'name'       => $variantData['name'],
                            'cost_price' => $variantData['cost_price'],
                            'sell_price' => $variantData['sell_price'],
                            'stock'      => $variantData['stock'],
                        ]);

                    }

                }

            });



            if ($request->hasFile('images')) {

            $lastSortOrder = $product->images()->max('sort_order') ?? -1;

            foreach ($request->file('images') as $image) {

                $lastSortOrder++;

                $filename = $image->store('products', 'public');

                $product->images()->create([
                    'image' => basename($filename),
                    'sort_order' => $lastSortOrder,
                ]);
            }
        }



                $product->update([
                'has_variants' => $product->variants()->count() > 1,
            ]);


            return redirect()
                ->route('products.index')
                ->with('success', 'Product updated successfully.');
        }

        public function deleteImage(Product $product, ProductImage $image) {

        if ($image->product_id != $product->id) {
            abort(404);
        }    else {
            Storage::disk('public')->delete($image->image);

            $image->delete();


            return back()->with('image delted succefully');
        }


        }

        public function destroy(Product $product) {
            $product->delete();
                return redirect()
                ->route('products.index')
                ->with('success', 'Product Deleted successfully.');
        }
        }
