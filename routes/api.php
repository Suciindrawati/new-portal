<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\NewsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::get('image/{filename}', [NewsController::class, 'getImage']);

Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('update-profile', [AuthController::class, 'updateProfile']);

    // News Routes
    Route::apiResource('news', NewsController::class);

    // Comment Routes
    Route::apiResource('comments', CommentController::class);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');
