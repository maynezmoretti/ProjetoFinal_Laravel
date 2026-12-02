<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ContratanteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ServicoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('catalogo.index');
});

Route::resource('contratantes', ContratanteController::class);
Route::resource('agendamentos', AgendamentoController::class);
Route::resource('produtos', ProdutoController::class)->except(['show']);
Route::resource('servicos', ServicoController::class)->except(['show']);
Route::get('catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');
