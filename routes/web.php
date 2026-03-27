<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', function () {
    return redirect()->route('pc');
})->middleware(['auth', 'verified']);

Route::get('/pc', function () {
    return view('products', ['section' => 'PC']);
})->middleware(['auth', 'verified'])->name('pc');

Route::get('/mobile', function () {
    return view('products', ['section' => 'Mobile']);
})->middleware(['auth', 'verified'])->name('mobile');

Route::get('/console', function () {
    return view('products', ['section' => 'Console']);
})->middleware(['auth', 'verified'])->name('console');

Route::get('/product/{id}', function ($id) {
    return view('product-details', ['id' => $id]);
})->middleware(['auth', 'verified'])->name('product.details');

Route::get('/checkout', function () {
    return view('checkout');
})->middleware(['auth', 'verified'])->name('checkout');

Route::get('/cart', function () {
    return view('cart');
})->middleware(['auth', 'verified'])->name('cart');

Route::get('/about', function () {
    return view('about');
})->middleware(['auth', 'verified'])->name('about');

Route::get('/contact', function () {
    return view('contact');
})->middleware(['auth', 'verified'])->name('contact');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
