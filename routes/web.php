<?php

use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::prefix('admin')->group(function () {
    Route::prefix('products')->group(function () {
        // Route::get('/', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.index');
        // Route::get('/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
        // Route::post('/', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
        // Route::get('/{product}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.edit');
        // Route::put('/{product}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
        // Route::delete('/{product}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/', [ProductController::class, 'index'])->name('products.index');


 Route::get('/create', function () {
        return view('admin.products.create');
    })->name('products.create');


    Route::post('/store' , [ProductController::class, 'store'])->name('products.store');

        });


    Route::get('/{product}/edit', [ProductController::class, 'edit'])
    ->name('products.edit');

    Route::put('/{product}/edit', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/{product}/delete', [ProductController::class, 'destroy'])->name('products.destroy');

});

// Route::get('/', function () {
//     return view('admin.products.index');
// });
