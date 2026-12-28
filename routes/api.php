<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\WorkOrderApiController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/ping', function () {
    return response()->json(['message' => 'API hidup']);
});

Route::get('/suppliers', [SupplierController::class, 'index']);
Route::get('/suppliers/{supplier}', [SupplierController::class, 'show']);
Route::post('/suppliers', [SupplierController::class, 'store']);
Route::put('/suppliers/{supplier}', [SupplierController::class, 'update']);
Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy']);

// API Work Order Bengkel (Ferro)
Route::post('/login', [WorkOrderApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/work-orders', [WorkOrderApiController::class, 'index']);
    Route::get('/work-orders/{id}', [WorkOrderApiController::class, 'show']);
});