@extends('layouts.app')
@section('title', 'Serviços')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;">
    <h1>Serviços</h1>
    <a class="btn btn-primary" href="{{ route('servicos.create') }}">Novo serviço</a>
</div>
<table>
    <thead><tr><th>Nome</th><th>Categoria</th><th>Preço</th><th>Status</th><th>Duração (min)</th><th>Ações</th></tr></thead>
    <tbody>
    @forelse ($servicos as $servico)
        <tr>
            <td>{{ $servico->nome }}</td>
            <td>{{ $servico->categoria?->nome }}</td>
            <td>R$ {{ number_format((float) $servico->preco, 2, ',', '.') }}</td>
            <td>{{ $servico->status }}</td>
            <td>{{ $servico->duracao_minutos }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('servicos.edit', $servico) }}">Editar</a>
                <form method="POST" action="{{ route('servicos.destroy', $servico) }}" onsubmit="return confirm('Remover serviço?')">
                    @csrf @method('DELETE')
                    <button class="btn" type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Nenhum serviço cadastrado.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $servicos->links() }}
@endsection
