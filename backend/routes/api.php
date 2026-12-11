<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PriceController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\PolicyController;
use App\Http\Controllers\Api\ReportController;
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/Me', [AuthController::class, 'Me']);

    Route::post('/logout', [AuthController::class, 'logout']);
  Route::get('/manager-test', function () {
            return response()->json(['message' => 'Welcome Manager']);});
     Route::get('/prices', [PriceController::class, 'index']);
     Route::get('/addresses', [AddressController::class, 'index']);
     Route::post('/policies', [PolicyController::class, 'store']);
     Route::get('/policies', [PolicyController::class, 'index']);
     Route::get('/policies/{policy}', [PolicyController::class, 'show']);
     Route::post('/policies/{policy}/refresh', [PolicyController::class, 'refresh']);
     Route::get('/reports', [ReportController::class, 'index'])
    ->middleware('manager');
Route::post('/policies/payment-results/{yasminaId}', [
    PolicyController::class, 'paymentResult'
]);


});