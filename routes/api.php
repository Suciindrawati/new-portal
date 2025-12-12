<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\CommentController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    // News Routes
    Route::apiResource('news', NewsController::class);

    // Comment Routes
    Route::apiResource('comments', CommentController::class);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');
