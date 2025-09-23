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

    Route::prefix('dashboard')->group(function () {
        Route::prefix('tools')->group(function () {
            Route::get('/search', [DashbordController::class, 'search']);
            Route::post('/store', [DashbordController::class, 'storedTool']);
            Route::post('/edit/{id}', [DashbordController::class, 'editTool']);
            Route::delete('/delete/{id}', [DashbordController::class, 'deleteTool']);

            
            Route::prefix('toolkit')->group(function () {
                Route::get('/get', [DashbordController::class, 'toolkits']);
                Route::get('/get/{id}', [DashbordController::class, 'toolkit']);
                Route::post('/create', [DashbordController::class, 'createToolkit']);
                Route::post('/addtool/{id}', [DashbordController::class, 'addTool']);
                Route::post('/update/{id}', [DashbordController::class, 'updateToolkit']);
                Route::delete('/delete/{id}', [DashbordController::class, 'deleteToolkit']);
            });
        });
    });
});