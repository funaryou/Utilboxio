<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashbordController;
use App\Http\Controllers\AccountController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('account')->group(function () {
    Route::post('/sign-up', [AccountController::class, 'register']);
    Route::post('/login', [AccountController::class, 'login']);
});

Route::prefix('dashboard')->group(function () {
    Route::get('/', [DashbordController::class, 'index']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/token', function() {
        return response()->json([
            'success' => true,
        ]);
    });
    Route::prefix('account')->group(function () {
        Route::get('/me', [AccountController::class,'me']);
        Route::post('/update', [AccountController::class,'update']);
        Route::post('/logout', [AccountController::class,'logout']);
    });
});