<?php

use App\Http\Controllers\DextakUsersController;
use App\Http\Controllers\CepController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DextakUsersController::class, 'index']);
Route::get('/create', [DextakUsersController::class, 'create']);
Route::get('/cep/{cep}', [CepController::class, 'buscar']);
Route::post('/enderecos', [DextakUsersController::class, 'store']);
Route::delete('/enderecos/{id}', [DextakUsersController::class, 'destroy']);
Route::put('/enderecos/{id}', [DextakUsersController::class, 'update']);
