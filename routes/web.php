<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeneratorController;
use App\Http\Controllers\RekapController; //

//problem

//Route::get('/', [GeneratorController::class, 'index']);
//Route::post('/generate', [GeneratorController::class, 'generate']);

// Halaman Utama (Dashboard)
Route::get('/', [GeneratorController::class, 'dashboard'])->name('dashboard');
Route::get('/generate', [GeneratorController::class, 'index']);

// Menampilkan Form Gangguan
Route::get('/gangguan', [GeneratorController::class, 'index'])->name('gangguan.index');
Route::post('/generate', [GeneratorController::class, 'generate'])->name('gangguan.generate');

//update

Route::get('/update', [GeneratorController::class, 'updateForm']);
Route::post('/update', [GeneratorController::class, 'updateGenerate']);

//selesai

Route::get('/selesai', [GeneratorController::class, 'selesaiForm']);
Route::post('/selesai', [GeneratorController::class, 'selesaiGenerate']);

//Maintenance

// Menampilkan halaman form
Route::get('/maintenance', [GeneratorController::class, 'maintenanceForm'])->name('maintenance.index');

// Memproses generate dan simpan
Route::post('/maintenance', [GeneratorController::class, 'maintenanceGenerate'])->name('maintenance.generate');

//history

Route::get('/history', [GeneratorController::class, 'history'])->name('history.index')->name('maintenance.generate');;

// Route untuk Hapus
Route::delete('/history/{id}', [GeneratorController::class, 'destroy'])->name('history.destroy');

// Route untuk Edit (Menampilkan form dan Update data)
Route::get('/history/{id}/edit', [GeneratorController::class, 'edit'])->name('history.edit');
Route::put('/history/{id}', [GeneratorController::class, 'updateHistory'])->name('history.update');

// Rekap
Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');