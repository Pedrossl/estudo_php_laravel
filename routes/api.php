<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlimentosController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/alimentos', [AlimentosController::class, 'criarAlimento'])->name('alimentos.criar');
Route::get('/alimentos', [AlimentosController::class, 'listarAlimentos'])->name('alimentos.listar');
Route::put('/alimentos/{id}', [AlimentosController::class, 'atualizarAlimento'])->name('alimentos.atualizar');
Route::delete('/alimentos/{id}', [AlimentosController::class, 'deletarAlimento'])->name('alimentos.deletar') ;
