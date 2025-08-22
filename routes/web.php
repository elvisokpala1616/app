<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'edit'])->name('settings.edit');
    Route::patch('/settings', [\App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');

    // Products
    Route::resource('products', \App\Http\Controllers\ProductController::class)->except(['show']);

    // Customers
    Route::resource('customers', \App\Http\Controllers\CustomerController::class)->except(['show']);

    // Categories
    Route::resource('categories', \App\Http\Controllers\CategoryController::class)->except(['show']);

    // Suppliers
    Route::resource('suppliers', \App\Http\Controllers\SupplierController::class)->except(['show']);

    // POS
    Route::get('pos', [\App\Http\Controllers\PosController::class, 'index'])->name('pos.index');
    Route::post('pos/add', [\App\Http\Controllers\PosController::class, 'add'])->name('pos.add');
    Route::put('pos/item/{productId}', [\App\Http\Controllers\PosController::class, 'updateItem'])->name('pos.update');
    Route::get('pos/clear', [\App\Http\Controllers\PosController::class, 'clear'])->name('pos.clear');
    Route::post('pos/checkout', [\App\Http\Controllers\PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('pos/receipt/{sale}', [\App\Http\Controllers\PosController::class, 'receipt'])->name('pos.receipt');

    // Purchases
    Route::resource('purchases', \App\Http\Controllers\PurchaseController::class)->only(['index','create','store']);

    // Inventory
    Route::get('inventory/movements', [\App\Http\Controllers\InventoryController::class, 'movements'])->name('inventory.movements');
});

require __DIR__.'/auth.php';
