<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Http\Request;
use App\Models\Product;

Route::get('/', function () { return view('welcome'); });

Route::post('/add-to-cart/{id}', function ($id) {
    $product = Product::findOrFail($id);
    $cart = session()->get('cart', []);
    if(isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $cart[$id] = [
            "name" => $product->name, "quantity" => 1,
            "price" => $product->price, "image" => $product->image
        ];
    }
    session()->put('cart', $cart);
    return redirect()->back()->with('success', 'Produk ditambahkan!');
})->name('add.to.cart');

Route::delete('/remove-from-cart/{id}', function ($id) {
    $cart = session()->get('cart');
    if(isset($cart[$id])) { unset($cart[$id]); session()->put('cart', $cart); }
    return redirect()->back();
})->name('remove.from.cart');

// Route untuk Tambah ke Keranjang
Route::post('/add-to-cart/{id}', function ($id) {
    $product = \App\Models\Product::findOrFail($id);
    $cart = session()->get('cart', []);
    if(isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $cart[$id] = [
            "name" => $product->name,
            "quantity" => 1,
            "price" => $product->price,
            "image" => $product->image
        ];
    }
    session()->put('cart', $cart);
    return redirect()->back()->with('success', 'Produk ditambahkan!');
})->name('add.to.cart');

Route::delete('/remove-from-cart/{id}', function ($id) {
    $cart = session()->get('cart');

    if(isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
    }

    return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang!');
})->name('remove.from.cart');

// Route untuk Hapus dari Keranjang
Route::delete('/remove-from-cart/{id}', function ($id) {
    $cart = session()->get('cart');
    if(isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
    }
    return redirect()->back()->with('success', 'Produk dihapus!');
})->name('remove.from.cart');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Route filament admin biasanya otomatis
    // tapi pastikan kamu protect dashboard dan resource filament
});
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('shop.index');
});
Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/', function () {
    return view('welcome');
});
