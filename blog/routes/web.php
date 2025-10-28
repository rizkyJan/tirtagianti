<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RegisterController;

// 1. Rute Publik (Untuk semua pengguna)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blogss', [BlogController::class, 'blog'])->name('blogs.index');
Route::get('/users/{user:username}', [AuthorController::class, 'show'])->name('authors.show');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

// 2. Rute Otentikasi (Untuk login dan logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// 3. Rute Blog Utama & CRUD (terkelola oleh Route::resource)
Route::middleware('auth')->group(function () {
    // Rute utama admin
    Route::get('/admin/blogs', [BlogController::class, 'adminIndex'])->middleware('is_admin')->name('admin.blogs.index');
     Route::get('/admin/blogs', [BlogController::class, 'adminIndex'])->middleware('is_admin')->name('admin.blogs.index');

    // Route::resource untuk mengelola CRUD blog
    Route::resource('blogs', BlogController::class)->parameters(['blogs' => 'blog:slug']);
    Route::get('/dashboard/posts', [BlogController::class, 'userPosts'])->name('user.posts');

});

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);