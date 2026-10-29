<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PoliklinikController;

Route::get('/', [PoliklinikController::class, 'index']);
Route::get('/poliklinik', [PoliklinikController::class, 'index']);
Route::get('/poliklinik/edit/{id}', [PoliklinikController::class, 'edit']);
