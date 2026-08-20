<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
User::updateOrCreate(

    ['email' => 'a@erebusgear.com'],

    [
        'name' => 'Administrator',

        'password' => Hash::make('Erabusgear@Site'),
    ]

);

// $images = collect(File::files(storage_path('app/public/products')))
//     ->map(fn ($file) => $file->getFilename());

// Product::factory(80)
//     ->create()
//     ->each(function ($product) use ($images) {

//         $image = $images->random();

//         ProductImage::create([
//             'product_id' => $product->id,
//             'image' => $image,
//             'sort_order' => 0,
//         ]);

    //     ProductVariant::create([

    //         'product_id' => $product->id,

    //         'name' => 'DEFAULT',

    //         'cost_price' => fake()->numberBetween(500,4000),

    //         'sell_price' => fake()->numberBetween(1000,8000),

    //         'stock' => fake()->numberBetween(0,50),

    //         'available' => true,

    //     ]);

    // });



    //     Order::factory(150)
    // ->create()
    // ->each(function ($order) {

    //     OrderItem::factory(
    //         fake()->numberBetween(1, 5)
    //     )->create([

    //         'order_id' => $order->id,

    //     ]);

    // });
    }
}
