<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\StoreProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Store
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::prefix('products')->group(function () {

    Route::get('/', [StoreProductController::class, 'index'])
        ->name('products.store.index');

    Route::get('/{slug}', [StoreProductController::class, 'show'])
        ->name('products.store.show');

});

/*
|--------------------------------------------------------------------------
| Cart
|--------------------------------------------------------------------------
*/

Route::prefix('panier')
    ->name('cart.')
    ->group(function () {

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

/*
|--------------------------------------------------------------------------
| Checkout
|--------------------------------------------------------------------------
*/

Route::prefix('commande')
    ->name('checkout.')
    ->group(function () {

        Route::get('/', [CheckoutController::class, 'index'])
            ->name('index');

        Route::post('/', [CheckoutController::class, 'store'])
            ->middleware('throttle:checkout')
            ->name('store');

        Route::get('/confirmation/{order}', [CheckoutController::class, 'confirmation'])
            ->name('confirmation');

    });

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('guest')
    ->group(function () {

        Route::get('/login', [LoginController::class, 'create'])
            ->name('login');

        Route::post('/login', [LoginController::class, 'store'])
            ->name('login.store');

    });

Route::post('/admin/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware('auth')
    ->group(function () {



    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// USERES


Route::prefix('users')->group(function () {

    Route::get('/', [UserController::class, 'index'])
        ->name('users.index');

    Route::post('/', [UserController::class, 'store'])
        ->name('users.store');

    Route::put('/{user}', [UserController::class, 'update'])
        ->name('users.update');

    Route::delete('/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');

});
        /*
        |--------------------------------------------------------------------------
        | Products
        |--------------------------------------------------------------------------
        */

        Route::prefix('products')->group(function () {

            Route::get('/', [ProductController::class, 'index'])
                ->name('products.index');

            Route::get('/create', function () {
                return view('admin.products.create');
            })->name('products.create');

            Route::post('/', [ProductController::class, 'store'])
                ->name('products.store');

            Route::get('/{product}/edit', [ProductController::class, 'edit'])
                ->name('products.edit');

            Route::put('/{product}', [ProductController::class, 'update'])
                ->name('products.update');

            Route::delete('/{product}', [ProductController::class, 'destroy'])
                ->name('products.destroy');

            Route::delete('/{product}/images/{image}', [ProductController::class, 'deleteImage'])
                ->name('products.images.destroy');

        });

        /*
        |--------------------------------------------------------------------------
        | Orders
        |--------------------------------------------------------------------------
        */

        Route::prefix('orders')->name('admin.')->group(function () {

            Route::get('/', [OrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/{order}', [OrderController::class, 'show'])
                ->name('orders.show');

            Route::put('/{order}/status', [OrderController::class, 'updateStatus'])
                ->name('orders.updateStatus');

            Route::put('/{order}/delivery-fee', [OrderController::class, 'updateDeliveryFee'])
                ->name('orders.updateDeliveryFee');

        });

    });
