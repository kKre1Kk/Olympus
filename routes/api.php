<?php

use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\GodController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->name('api.')->group(function () {
    Route::apiResource('gods', GodController::class)
        ->only(['index', 'show', 'store', 'update']);

    Route::apiResource('comments', CommentController::class)
        ->only(['index', 'show', 'store', 'update']);
});
