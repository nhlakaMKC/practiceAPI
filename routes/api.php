<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\AuthController;

Route::middleware('auth:sanctum')->group(function () {
     Route::apiResource('users', UserController::class);
     });
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
