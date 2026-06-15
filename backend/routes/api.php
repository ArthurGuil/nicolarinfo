<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques – FrontOffice (sans authentification)
|--------------------------------------------------------------------------
*/
Route::post('/contacts', [ContactController::class, 'store']);
Route::get('/contacts/{contact}', [ContactController::class, 'show']);
Route::put('/contacts/{contact}', [ContactController::class, 'update']);

/*
|--------------------------------------------------------------------------
| Authentification admin
|--------------------------------------------------------------------------
*/
Route::post('/admin/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Routes protégées – BackOffice (Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/contacts', [AdminContactController::class, 'index']);
    Route::get('/contacts/{contact}', [AdminContactController::class, 'show']);
    Route::put('/contacts/{contact}', [AdminContactController::class, 'update']);
    Route::delete('/contacts/{contact}', [AdminContactController::class, 'destroy']);
});
