<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    public function index(): View
    {
        $produtos = Produto::query()->with('categoria')->latest()->paginate(15);

        return view('produtos.index', compact('produtos'));
    }

    public function create(): View
    {
        $categorias = Categoria::query()->orderBy('nome')->get();

        return view('produtos.create', compact('categorias'));
    }

    public function store(StoreProdutoRequest $request): RedirectResponse
    {
        Produto::create($request->validated());

        return redirect()->route('produtos.index')
            ->with('success', 'Produto criado com sucesso.');
    }

    public function edit(Produto $produto): View
    {
        $categorias = Categoria::query()->orderBy('nome')->get();

        return view('produtos.edit', compact('produto', 'categorias'));
    }

    public function update(UpdateProdutoRequest $request, Produto $produto): RedirectResponse
    {
        $produto->update($request->validated());

        return redirect()->route('produtos.index')
            ->with('success', 'Produto atualizado com sucesso.');
    }

    public function destroy(Produto $produto): RedirectResponse
    {
        $produto->delete();

        return redirect()->route('produtos.index')
            ->with('success', 'Produto removido com sucesso.');
    }
}
