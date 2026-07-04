<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SepedaController;

Route::get('/', [SepedaController::class,'home']);

Route::get('/list', [SepedaController::class,'list']);

Route::get('/detail/{id}', [SepedaController::class,'detail']);