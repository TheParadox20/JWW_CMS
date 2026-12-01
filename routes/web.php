<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/blogs', [ArticleController::class, 'index'])->name('blogs.index');
Route::get('/blog/{article}', [ArticleController::class, 'show'])->name('blog.show');
Route::get('/videos', [VideoController::class, 'index'])->name('videos');
Route::view('/privacy', 'pages.privacy')->name('privacy');
