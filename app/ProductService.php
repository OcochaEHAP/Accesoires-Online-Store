<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Str;
use App\Data\ProductData;

class ProductService
{
    /**
     * Create a new product.
     */
    public function create(ProductData $data): Product
    {
        return Product::create([
            'name' => $data->name,
            'slug' => $this->generateSlug($data->name),
            'description' => $data->description,
            'cost_price' => $data->costPrice,
            'sell_price' => $data->sellPrice,
            'stock' => $data->stock,
            'sku' => $data->sku ?? $this->generateSku(),
            'is_featured' => $data->isFeatured,
            'is_active' => $data->isActive,
        ]);
    }

    /**
     * Update an existing product.
     */
    public function update(Product $product, array $data): Product
    {
        if ($product->name !== $data['name']) {
            $data['slug'] = Str::slug($data['name']);
        }

        $product->update($data);

        return $product;
    }

    /**
     * Delete a product.
     */
    public function delete(Product $product): void
    {
        $product->delete();
    }

    /**
     * Get all products.
     */
    public function getAll()
    {
        return Product::latest()->paginate(10);
    }

    /**
     * Get only active products.
     */
    public function getActive()
    {
        return Product::where('is_active', true)
            ->latest()
            ->get();
    }

    /**
     * Get featured products.
     */
    public function getFeatured()
    {
        return Product::where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->get();
    }
}
