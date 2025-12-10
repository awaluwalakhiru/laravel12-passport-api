<?php

use App\Http\Controllers\API\AuthenticationController;
use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthenticationController::class, 'register']);
Route::post('/login', [AuthenticationController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/user', [AuthenticationController::class, 'userDetail']);
    Route::post('/logout', [AuthenticationController::class, 'logout']);
    Route::apiResource('/posts', PostController::class);
});
