<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);

Route::get('/lokasi', [App\Http\Controllers\LokasiController::class, 'index']);
Route::get('/lokasi/create', [App\Http\Controllers\LokasiController::class, 'create']);
Route::post('/lokasi', [App\Http\Controllers\LokasiController::class, 'store']);
Route::get('/lokasi/{id}/edit', [App\Http\Controllers\LokasiController::class, 'edit']);
Route::put('/lokasi/{id}', [App\Http\Controllers\LokasiController::class, 'update']);
Route::delete('/lokasi/{id}', [App\Http\Controllers\LokasiController::class, 'destroy']);

Route::get('/petugas', [App\Http\Controllers\PetugasController::class, 'index']);
Route::get('/petugas/create', [App\Http\Controllers\PetugasController::class, 'create']);
Route::post('/petugas', [App\Http\Controllers\PetugasController::class, 'store']);
Route::get('/petugas/{id}/edit', [App\Http\Controllers\PetugasController::class, 'edit']);
Route::put('/petugas/{id}', [App\Http\Controllers\PetugasController::class, 'update']);
Route::delete('/petugas/{id}', [App\Http\Controllers\PetugasController::class, 'destroy']);

Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index']);
Route::get('/laporan/create', [App\Http\Controllers\LaporanController::class, 'create']);
Route::post('/laporan', [App\Http\Controllers\LaporanController::class, 'store']);
Route::get('/laporan/{id}/edit', [App\Http\Controllers\LaporanController::class, 'edit']);
Route::put('/laporan/{id}', [App\Http\Controllers\LaporanController::class, 'update']);
Route::delete('/laporan/{id}', [App\Http\Controllers\LaporanController::class, 'destroy']);
