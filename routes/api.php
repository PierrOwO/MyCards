<?php

use App\Http\Controllers\Api\CardControllerApi;
use App\Http\Controllers\Api\CardHistoryControllerApi;
use Illuminate\Support\Facades\Route;

//Route::middleware(['auth'])->group(function () {
        Route::prefix('card')->group(function () {
            Route::get('/', [CardControllerApi::class, 'index']);
            Route::get('{id}', [CardControllerApi::class, 'show']);
            Route::post('/', [CardControllerApi::class, 'store']);
            Route::put('{id}', [CardControllerApi::class, 'update']);
            Route::put('{id}/balance', [CardControllerApi::class, 'updateBalance']);
            Route::delete('{id}', [CardControllerApi::class, 'destroy']);
        });

        Route::prefix('history')->group(function () {
            Route::get('/', [CardHistoryControllerApi::class, 'indexByUser']);
            Route::get('card/{cardId}', [CardHistoryControllerApi::class, 'indexByCard']);
            Route::post('card/{cardId}', [CardHistoryControllerApi::class, 'store']);
            Route::delete('{id}', [CardHistoryControllerApi::class, 'destroy']);
        });




//});
