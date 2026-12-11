<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PriceController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\PolicyController;
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/Me', [AuthController::class, 'Me']);

    Route::post('/logout', [AuthController::class, 'logout']);
  Route::get('/manager-test', function () {
            return response()->json(['message' => 'Welcome Manager']);});
     Route::get('/prices', [PriceController::class, 'index']);
     Route::get('/addresses', [AddressController::class, 'index']);
     Route::post('/policies', [PolicyController::class, 'store']);
});