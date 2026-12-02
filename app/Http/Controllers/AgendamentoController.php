<?php

namespace App\Http\Controllers;

use App\Enums\StatusAgendamento;
use App\Http\Requests\StoreAgendamentoRequest;
use App\Http\Requests\UpdateAgendamentoRequest;
use App\Models\Agendamento;
use App\Models\Contratante;
use App\Models\Produto;
use App\Models\Servico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AgendamentoController extends Controller
{
    public function index(): View
    {
        $agendamentos = Agendamento::query()
            ->with('contratante')
            ->latest('data_evento')
            ->paginate(15);

        return view('agendamentos.index', compact('agendamentos'));
    }

    public function create(): View
    {
        return view('agendamentos.create', $this->formData());
    }

    public function store(StoreAgendamentoRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $agendamento = Agendamento::create([
                'contratante_id' => $validated['contratante_id'],
                'data_evento' => $validated['data_evento'],
                'horario' => $validated['horario'],
                'status' => $validated['status'],
                'valor_total' => 0,
            ]);

            $this->syncItens($agendamento, $validated);
            $agendamento->load(['produtos', 'servicos']);
            $agendamento->calcularValorTotal();
            $agendamento->save();
        });

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento criado com sucesso.');
    }

    public function show(Agendamento $agendamento): View
    {
        $agendamento->load(['contratante', 'produtos.categoria', 'servicos.categoria']);

        return view('agendamentos.show', compact('agendamento'));
    }

    public function edit(Agendamento $agendamento): View
    {
        $agendamento->load(['produtos', 'servicos']);

        return view('agendamentos.edit', array_merge(
            ['agendamento' => $agendamento],
            $this->formData(),
        ));
    }

    public function update(UpdateAgendamentoRequest $request, Agendamento $agendamento): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($agendamento, $validated): void {
            $agendamento->update([
                'contratante_id' => $validated['contratante_id'],
                'data_evento' => $validated['data_evento'],
                'horario' => $validated['horario'],
                'status' => $validated['status'],
            ]);

            $this->syncItens($agendamento, $validated);
            $agendamento->load(['produtos', 'servicos']);
            $agendamento->calcularValorTotal();
            $agendamento->save();
        });

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento atualizado com sucesso.');
    }

    public function destroy(Agendamento $agendamento): RedirectResponse
    {
        $agendamento->delete();

        return redirect()->route('agendamentos.index')
            ->with('success', 'Agendamento removido com sucesso.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'contratantes' => Contratante::query()->orderBy('nome')->get(),
            'produtos' => Produto::query()->where('status', 'disponivel')->with('categoria')->orderBy('nome')->get(),
            'servicos' => Servico::query()->where('status', 'disponivel')->with('categoria')->orderBy('nome')->get(),
            'statusOptions' => StatusAgendamento::cases(),
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function syncItens(Agendamento $agendamento, array $validated): void
    {
        $produtoSync = [];
        foreach ($validated['produtos'] ?? [] as $item) {
            $produto = Produto::query()->find($item['id']);
            if ($produto === null || $produto->status !== 'disponivel') {
                continue;
            }
            $produtoSync[$produto->id] = [
                'quantidade' => (int) $item['quantidade'],
                'preco_unitario' => $produto->preco,
            ];
        }

        $servicoSync = [];
        foreach ($validated['servicos'] ?? [] as $item) {
            $servico = Servico::query()->find($item['id']);
            if ($servico === null || $servico->status !== 'disponivel') {
                continue;
            }
            $servicoSync[$servico->id] = [
                'quantidade' => (int) $item['quantidade'],
                'preco_unitario' => $servico->preco,
            ];
        }

        $agendamento->produtos()->sync($produtoSync);
        $agendamento->servicos()->sync($servicoSync);
    }
}
