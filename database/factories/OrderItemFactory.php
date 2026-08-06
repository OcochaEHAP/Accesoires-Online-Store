<?php

namespace Database\Factories;

use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        $variant = ProductVariant::inRandomOrder()->first();

        $price = $variant->sell_price;
        $quantity = fake()->numberBetween(1, 4);

        return [

            'product_variant_id' => $variant->id,

            'product_name' => $variant->product->name,

            'variant_name' => $variant->name,

            'quantity' => $quantity,

            'price' => $price,

            'total' => $price * $quantity,

        ];
    }
}
