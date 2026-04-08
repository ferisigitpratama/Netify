<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeneratorController;

//problem

//Route::get('/', [GeneratorController::class, 'index']);
//Route::post('/generate', [GeneratorController::class, 'generate']);

// Halaman Utama (Dashboard)
Route::get('/', [GeneratorController::class, 'dashboard'])->name('dashboard');

// Menampilkan Form Gangguan
Route::get('/gangguan', [GeneratorController::class, 'index'])->name('gangguan.index');
Route::post('/generate', [GeneratorController::class, 'generate'])->name('gangguan.generate');

//update

Route::get('/update', [GeneratorController::class, 'updateForm']);
Route::post('/update', [GeneratorController::class, 'updateGenerate']);

//selesai

Route::get('/selesai', [GeneratorController::class, 'selesaiForm']);
Route::post('/selesai', [GeneratorController::class, 'selesaiGenerate']);

//selesai

Route::get('/maintenance', [GeneratorController::class, 'maintenanceForm']);
Route::post('/maintenance', [GeneratorController::class, 'maintenanceGenerate']);

//history

Route::get('/history', [GeneratorController::class, 'history'])->name('history.index');