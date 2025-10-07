<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;

Route::get('/', [DashboardController::class,'home'])->name('home');
Route::get('/about', [DashboardController::class,'about'])->name('about');

Route::middleware('auth')->group(function () {

    // Categories
    Route::get('/categories/create',[CategoriesController::class,'create'])->name('categories.create');
    Route::post('/categories', [CategoriesController::class,'store'])->name('categories.store');
    Route::get('/categories', [CategoriesController::class,'index'])->name('category.index');
    Route::get('/categories/{id}/edit', [CategoriesController::class,'edit'])->name('category.edit');
    Route::put('/categories/{id}', [CategoriesController::class,'update'])->name('category.update');
    Route::delete('/categories/{id}', [CategoriesController::class,'destroy'])->name('category.destroy');

    // Users (cek role pake if di controller)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/{id}/update-role', [UserController::class, 'updateRole'])->name('users.updateRole');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::put('/profile/{id}', [ProfileController::class,'update'])->name('profile.update');

    // Comment
    Route::post('/comment/{news_id}', [CommentController::class,'store'])->name('comment.store');
});

// Bisa diakses semua role
Route::get('/categories/{id}', [CategoriesController::class,'show'])->name('category.show');
Route::get('/news/detail/{id}', [NewsController::class,'detail'])->name('news.detail');

// News
Route::resource('news', NewsController::class);

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
