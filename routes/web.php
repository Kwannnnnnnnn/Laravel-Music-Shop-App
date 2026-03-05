<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GenreController;

Route::get('/', [SongController::class, 'welcome'])->name('welcome');
Route::get('/songs/user/{id}', [SongController::class, 'showuser'])->name('songs.showuser');

Route::get('/about', function () {
    return 'Halaman About';
});

Route::get('/user/{name}', function ($name) {
    return 'Halo, ' . $name;
});

Route::get('/profile', function () {
    $data = [
        'name' => 'Denny Chandra',
        'age' => 25,
    ];

    return view('profile', compact('data'));//nama saya {{ $data['name'] }} umur saya {{ $data['age'] }} tahun.
});

Route::get('/contact', [ContactController::class, 'index']);

Route::resource('genres', GenreController::class);
Route::resource('songs', SongController::class);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::resource('songs', SongController::class);
    Route::resource('genres', GenreController::class);
});
Route::post('/cart', [CartController::class, 'store'])->name('cart.store'); // Add to cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index'); // View cart
Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy'); // Remove from cart