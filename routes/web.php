<?php

use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/productos', [ShopController::class, 'products'])->name('products');
Route::get('/nosotros', [ShopController::class, 'about'])->name('about');
Route::get('/contacto', [ShopController::class, 'contact'])->name('contact');
Route::get('/pedido', [ShopController::class, 'order'])->name('order');
