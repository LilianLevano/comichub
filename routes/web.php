<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ComicController;
use App\Http\Controllers\ComicLikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Userzone\DashboardController;
use App\Http\Controllers\Userzone\ProfileController;
use App\Http\Controllers\WelcomeController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

// User zone

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware(IsAdmin::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/comics/create', [ComicController::class, 'create'])->name('comics.create');
    Route::post('/comics/{comic}/comments', [CommentController::class, 'store'])->middleware('throttle:forms');
    Route::delete('/comics/{comic}/comments/{comment}', [CommentController::class, 'destroy']);
    Route::post('/comics', [ComicController::class, 'store'])->name('comics.store')->middleware('throttle:forms');
    Route::post('/comics/{comic}/like', [ComicLikeController::class, 'store'])->name('comics.like');
    Route::delete('/comics/{comic}/like', [ComicLikeController::class, 'destroy'])->name('comics.unlike');
});

// Public zone
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::resource('categories', CategoryController::class)->except(['edit', 'create', 'update']);
Route::resource('comics', ComicController::class)->except(['edit', 'create', 'update', 'store']);
Route::resource('users', UserController::class)->except(['edit', 'create', 'update']);
Route::resource('faqs', FaqController::class)->only(['create', 'store', 'destroy'])->middleware('auth')->middlewareFor('store', 'throttle:forms');
Route::resource('faqs', FaqController::class)->only(['index', 'show']);

Route::resource('tags', TagController::class)->except(['edit', 'create', 'update']);
Route::resource('contact', ContactController::class)->except(['edit', 'update'])->middlewareFor('store', 'throttle:forms');

// Admin zone

Route::prefix('admin')->middleware(IsAdmin::class)->name('admin.')->group(function () {

    Route::resource('categories', Admin\CategoryController::class)->except(['show']);
    Route::resource('comics', Admin\ComicController::class)->except(['show']);
    Route::resource('users', Admin\UserController::class)->except(['show']);
    Route::resource('faqs', Admin\FaqController::class)->except(['show']);
    Route::resource('tags', Admin\TagController::class)->except(['show']);
});

require __DIR__.'/auth.php';
