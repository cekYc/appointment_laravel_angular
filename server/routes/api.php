<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\IsletmeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group and the "/api" prefix.
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// Simple health / test endpoint
Route::get('/ping', function () {
    return response()->json(["pong" => true]);
});

// Example: namespace to a controller (Laravel 8+ prefer full class names)
// Route::get('/employees', [\App\Http\Controllers\Api\EmployeeController::class, 'index']);

// Example invokable controller route
// Route::post('/book', [\App\Http\Controllers\Api\BookingController::class, '__invoke']);
// Randevular
Route::get('/randevular', [\App\Http\Controllers\Api\RandevuController::class, 'index']);
Route::post('/randevular', [\App\Http\Controllers\Api\RandevuController::class, 'store']);
Route::patch('/randevular/{id}', [\App\Http\Controllers\Api\RandevuController::class, 'update']);
Route::delete('/randevular/{id}', [\App\Http\Controllers\Api\RandevuController::class, 'destroy']);

// Telefon ile randevu sorgulama
Route::get('/randevu-sorgula', [\App\Http\Controllers\Api\RandevuController::class, 'sorgulaTelefon']);

// İşletmeler - Public
Route::get('/isletmeler', [IsletmeController::class, 'index']);
Route::get('/isletmeler/{id}', [IsletmeController::class, 'show']);
Route::post('/isletmeler', [IsletmeController::class, 'store']);
Route::post('/isletmeler/login', [IsletmeController::class, 'login']);

// İşletmeler - Auth gerektiren (token ile)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/isletmeler/logout', [IsletmeController::class, 'logout']);
    Route::get('/isletmeler/profil', [IsletmeController::class, 'profil']);
    Route::patch('/isletmeler/guncelle', [IsletmeController::class, 'update']);
});

// Çalışanlar
Route::get('/calisanlar', [\App\Http\Controllers\Api\CalisanController::class, 'index']);
Route::post('/calisanlar', [\App\Http\Controllers\Api\CalisanController::class, 'store']);
Route::patch('/isletmeler/{isletme_id}/calisanlar/{id}', [\App\Http\Controllers\Api\CalisanController::class, 'update']);
Route::delete('/isletmeler/{isletme_id}/calisanlar/{id}', [\App\Http\Controllers\Api\CalisanController::class, 'destroy']);
