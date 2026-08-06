<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(rand(2,4), true);

        return [

            'name' => ucwords($name),

            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100,999),

            'description' => fake()->paragraph(3),

            // 'sku' => strtoupper(fake()->bothify('ERG-####')),

            'has_variants' => false,

        ];
    }
}
