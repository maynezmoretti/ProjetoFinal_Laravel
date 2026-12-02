<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServicoRequest;
use App\Http\Requests\UpdateServicoRequest;
use App\Models\Categoria;
use App\Models\Servico;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServicoController extends Controller
{
    public function index(): View
    {
        $servicos = Servico::query()->with('categoria')->latest()->paginate(15);

        return view('servicos.index', compact('servicos'));
    }

    public function create(): View
    {
        $categorias = Categoria::query()->orderBy('nome')->get();

        return view('servicos.create', compact('categorias'));
    }

    public function store(StoreServicoRequest $request): RedirectResponse
    {
        Servico::create($request->validated());

        return redirect()->route('servicos.index')
            ->with('success', 'Serviço criado com sucesso.');
    }

    public function edit(Servico $servico): View
    {
        $categorias = Categoria::query()->orderBy('nome')->get();

        return view('servicos.edit', compact('servico', 'categorias'));
    }

    public function update(UpdateServicoRequest $request, Servico $servico): RedirectResponse
    {
        $servico->update($request->validated());

        return redirect()->route('servicos.index')
            ->with('success', 'Serviço atualizado com sucesso.');
    }

    public function destroy(Servico $servico): RedirectResponse
    {
        $servico->delete();

        return redirect()->route('servicos.index')
            ->with('success', 'Serviço removido com sucesso.');
    }
}
