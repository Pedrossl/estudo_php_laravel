<?php

use Illuminate\Support\Facades\Route;
use App\Models\Alimento;

// Route::get('/', function () {
    // return view('welcome');
// });
Route::get('/', function () {
    return view('home.home');
})->name('home');

Route::get('/listar_alimentos', function () {
    return view('alimentos.listar_alimentos');
})->name('listar_alimentos');

Route::get('/cadastrar_alimento', function () {
    return view('alimentos.cadastrar_alimentos');
})->name('cadastrar_alimento');

Route::get('/editar_alimento/{id}', function ($id) {
    $alimento = \App\Models\Alimentos::findOrFail($id);
    return view('alimentos.ediar_alimentos', compact('alimento'));
})->name('editar_alimento');
