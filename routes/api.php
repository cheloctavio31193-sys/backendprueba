<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post("/v1/auth/register", [AuthController::class, "funRegister"]);
Route::post("/v1/auth/login", [AuthController::class, "funLogin"]);
