<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
Route::get('/', [ArticleController::class, 'index']);
Route::get('/articles/{id}', [ArticleController::class, 'show']);
Route::get('/default_welcome_page_laravel', function () {
    return view('welcome');
});
