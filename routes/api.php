<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\AdminMenuController; // <-- Jalur baru

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route Publik / Kasir
Route::get('/menus', [MenuController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders', [OrderController::class, 'index']);

// Route Admin CRUD Menu (KODE BARU)
Route::post('/admin/menus', [AdminMenuController::class, 'store']);
Route::put('/admin/menus/{id}', [AdminMenuController::class, 'update']);
Route::delete('/admin/menus/{id}', [AdminMenuController::class, 'destroy']);
Route::put('/admin/orders/{id}/refund', [OrderController::class, 'refund']);