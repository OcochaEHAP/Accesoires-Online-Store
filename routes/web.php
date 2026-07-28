<?php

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
    Route::get('/', function () {
        return view('admin.products.index');
    });
 Route::get('/create', function () {
        return view('admin.products.create');
    });

        });

});

// Route::get('/', function () {
//     return view('admin.products.index');
// });
