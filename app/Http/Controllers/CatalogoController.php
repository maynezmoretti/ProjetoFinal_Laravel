<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Servico;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(Request $request): View
    {
        $categoriaId = $request->integer('categoria') ?: null;
        $ordenar = $request->string('ordenar')->toString() === 'preco_desc' ? 'preco_desc' : 'preco_asc';
        $direcao = $ordenar === 'preco_desc' ? 'desc' : 'asc';

        $produtos = Produto::query()
            ->with('categoria')
            ->where('status', 'disponivel')
            ->when($categoriaId, fn ($query) => $query->where('categoria_id', $categoriaId))
            ->orderBy('preco', $direcao)
            ->get();

        $servicos = Servico::query()
            ->with('categoria')
            ->where('status', 'disponivel')
            ->when($categoriaId, fn ($query) => $query->where('categoria_id', $categoriaId))
            ->orderBy('preco', $direcao)
            ->get();

        $categorias = Categoria::query()->orderBy('nome')->get();

        return view('catalogo.index', compact('produtos', 'servicos', 'categorias', 'categoriaId', 'ordenar'));
    }
}
