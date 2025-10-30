<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\CardHistoryController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Log::info("auh success");
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/cards', [CardController::class, 'index'])->name('cards.index');

    Route::get('/cards/{card}', [CardController::class, 'show'])->name('cards.show');

    Route::get('/history', [CardHistoryController::class, 'index'])->name('history.index');

    Route::get('get/user', [UserController::class, 'getCurrentUser']);
});

