<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekamMedisController;

Route::get('/rekam-medis', [RekamMedisController::class, 'index']);
Route::get('/rekam-medis/{id}', [RekamMedisController::class, 'show']);
Route::post('/rekam-medis', [RekamMedisController::class, 'store']);
Route::put('/rekam-medis/{id}', [RekamMedisController::class, 'update']);
Route::delete('/rekam-medis/{id}', [RekamMedisController::class, 'destroy']);
Route::get('/rekam-medis/nik/{nik}', [RekamMedisController::class, 'findByNIK']);
