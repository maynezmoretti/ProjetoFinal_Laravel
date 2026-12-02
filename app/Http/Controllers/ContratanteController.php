<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContratanteRequest;
use App\Http\Requests\UpdateContratanteRequest;
use App\Models\Contratante;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContratanteController extends Controller
{
    public function index(): View
    {
        $contratantes = Contratante::query()->latest()->paginate(15);

        return view('contratantes.index', compact('contratantes'));
    }

    public function create(): View
    {
        return view('contratantes.create');
    }

    public function store(StoreContratanteRequest $request): RedirectResponse
    {
        Contratante::create($request->validated());

        return redirect()->route('contratantes.index')
            ->with('success', 'Contratante criado com sucesso.');
    }

    public function show(Contratante $contratante): View
    {
        $contratante->load('agendamentos');

        return view('contratantes.show', compact('contratante'));
    }

    public function edit(Contratante $contratante): View
    {
        return view('contratantes.edit', compact('contratante'));
    }

    public function update(UpdateContratanteRequest $request, Contratante $contratante): RedirectResponse
    {
        $contratante->update($request->validated());

        return redirect()->route('contratantes.index')
            ->with('success', 'Contratante atualizado com sucesso.');
    }

    public function destroy(Contratante $contratante): RedirectResponse
    {
        $contratante->delete();

        return redirect()->route('contratantes.index')
            ->with('success', 'Contratante removido com sucesso.');
    }
}
