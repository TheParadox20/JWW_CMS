<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/blogs', [ArticleController::class, 'index'])->name('blogs.index');
Route::get('/blog/{article}', [ArticleController::class, 'show'])->name('blog.show');
Route::get('/videos', [VideoController::class, 'index'])->name('videos');
Route::get('/videos/{video:slug}', [VideoController::class, 'show'])->name('videos.show');
Route::post('/blog/{article}/comments', [CommentController::class, 'storeOnArticle'])->name('blog.comments.store');
Route::post('/videos/{video:slug}/comments', [CommentController::class, 'storeOnVideo'])->name('videos.comments.store');
Route::view('/privacy', 'pages.privacy')->name('privacy');
