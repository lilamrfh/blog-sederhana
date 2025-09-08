<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn()=>redirect()->route('posts.index'));

Route::resource('posts', PostController::class);
// Admin only: kategori
Route::resource('categories', CategoryController::class)->except('show');

require __DIR__.'/auth.php';

