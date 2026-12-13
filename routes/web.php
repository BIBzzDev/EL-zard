<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::view('/', 'home')->name('home');
Route::view('/produk', 'produk')->name('produk.index');
Route::view('/produk-detail', 'produk-detail')->name('produk.detail');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');
