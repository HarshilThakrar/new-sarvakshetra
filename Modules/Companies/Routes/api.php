<?php

use Illuminate\Support\Facades\Route;
use Modules\Companies\Http\Controllers\Api\CompanyApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your Companies module.
| These routes are loaded by the RouteServiceProvider.
|
*/

Route::prefix('api/companies')->group(function () {
    // Public routes (no auth)
    Route::get('/', [CompanyApiController::class, 'index']);
    Route::get('/{id}', [CompanyApiController::class, 'show']);
    
    // Protected routes (auth required)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [CompanyApiController::class, 'store']);
        Route::put('/{id}', [CompanyApiController::class, 'update']);
        Route::delete('/{id}', [CompanyApiController::class, 'destroy']);
    });
});