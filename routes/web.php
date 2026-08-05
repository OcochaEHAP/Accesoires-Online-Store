<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::prefix('admin')->group(function () {
    Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('products.index');


 Route::get('/create', function () {
        return view('admin.products.create');
    })->name('products.create');


    Route::post('/store' , [ProductController::class, 'store'])->name('products.store');




    Route::get('/{product}/edit', [ProductController::class, 'edit'])
    ->name('products.edit');

    Route::put('/{product}/edit', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/{product}/delete', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::delete('/{product}/images/{image}', [ProductController::class, 'deleteImage'])->name('products.images.destroy');
});
});






Route::get('/', function () {
    return view('home');
});

Route::get('/products', [StoreProductController::class, 'index'])->name('products.store.index');
Route::get('/products/{slug}', [StoreProductController::class, 'show'])->name('products.store.show');


Route::prefix('panier')->name('cart.')->group(function () {

    Route::get('/', [CartController::class, 'index'])
        ->name('index');

    Route::post('/ajouter', [CartController::class, 'add'])
        ->name('add');

    Route::put('/{item}', [CartController::class, 'update'])
        ->name('update');

    Route::delete('/{item}', [CartController::class, 'remove'])
        ->name('remove');

    Route::delete('/', [CartController::class, 'clear'])
        ->name('clear');

});




Route::prefix('commande')->name('checkout.')->group(function () {

    Route::get('/', [CheckoutController::class, 'index'])
        ->name('index');

    Route::post('/', [CheckoutController::class, 'store'])
        ->name('store');

    Route::get('/confirmation/{order}', [CheckoutController::class, 'confirmation'])
        ->name('confirmation');

});
