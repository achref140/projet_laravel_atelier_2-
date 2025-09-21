<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/advisor/{age}/{interet?}', [AdvisorController::class, 'show'])->name('advisor.show');

Route::get('/acces-refuse', function () {
    return view('access-denied');
})->name('access.denied');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');