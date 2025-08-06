<?php

use App\Http\Controllers\AnimeController;
use App\Http\Controllers\CoinController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AnimeController::class, 'index'])->name('anime.index');
Route::get('/coins', [CoinController::class, 'index'])->name('coins.index');

Route::get('/genere/dettaglio/{id}', [AnimeController::class, 'detail'])->name('anime.detail');
Route::get('/genere/{id}', [AnimeController::class, 'genre'])->name('anime.genre');
