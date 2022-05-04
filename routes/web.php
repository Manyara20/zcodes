<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;


use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);
Route::get('/dashboard', [App\Http\Controllers\BlogController::class, 'index']);

Route::get('/services', [HomeController::class, 'services']);
Route::get('/contacts', [HomeController::class, 'contacts']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/works', [HomeController::class, 'works']);

Route::get('/blog', [HomeController::class, 'blog']);
Route::get('/blogs', [BlogController::class, 'blogs']);
Route::get('/add-blog', [BlogController::class, 'add_blog']);
Route::post('/add-blog', [BlogController::class, 'storeBlog']);
Route::get('/blog-detail/{id}', [HomeController::class, 'show']);

Route::get('/profile/{id}', [HomeController::class, 'profile']);
Route::get('/users', [HomeController::class, 'users']);

Route::post('/comment/store', [CommentController::class, 'store'])->name('comment.add');
Route::post('/reply/store', [CommentController::class, 'replyStore'])->name('reply.add');

Route::get('/search-blog', [App\Http\Controllers\HomeController::class, 'search'])->name('search');

Auth::routes();