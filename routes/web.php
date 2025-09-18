<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman utama diarahkan ke daftar post
Route::get('/', fn() => redirect()->route('posts.index'));

Route::resource('posts', PostController::class);

// Admin only: kategori
Route::resource('categories', CategoryController::class)->except('show');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['create','store','show']);
});

require __DIR__.'/auth.php';
