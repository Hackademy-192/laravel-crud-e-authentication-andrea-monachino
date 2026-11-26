<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
Route::get('/articles/index', [ArticleController::class, 'index'])->name('articles_index');
Route::get('/article/show/{article}', [ArticleController::class, 'show'])->name('article_show');

// solo per utenti autenticati
Route::middleware('auth')->group(function () {
    Route::get('/article/create', [ArticleController::class, 'create'])->name('article_create');
    Route::post('/article/store', [ArticleController::class, 'store'])->name('article_store');
    Route::get('/article/edit/{article}', [ArticleController::class, 'edit'])->name('article_edit');
    Route::put('/article/update/{article}', [ArticleController::class, 'update'])->name('article_update');
    Route::delete('/article/destroy/{article}', [ArticleController::class, 'destroy'])->name('article_destroy');
    Route::get('/user/profile', [UserController::class, 'profile'])->name('user_profile');
    Route::delete('/user/delete', [UserController::class, 'deleteUser'])->name('user_delete');
});
