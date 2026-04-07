<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeneratorController;

//problem

Route::get('/', [GeneratorController::class, 'index']);
Route::post('/generate', [GeneratorController::class, 'generate']);

//update

Route::get('/update', [GeneratorController::class, 'updateForm']);
Route::post('/update', [GeneratorController::class, 'updateGenerate']);

//selesai

Route::get('/selesai', [GeneratorController::class, 'selesaiForm']);
Route::post('/selesai', [GeneratorController::class, 'selesaiGenerate']);

//selesai

Route::get('/maintenance', [GeneratorController::class, 'maintenanceForm']);
Route::post('/maintenance', [GeneratorController::class, 'maintenanceGenerate']);