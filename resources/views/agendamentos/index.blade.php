@extends('layouts.app')
@section('title', 'Agendamentos')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;">
    <h1>Agendamentos</h1>
    <a class="btn btn-primary" href="{{ route('agendamentos.create') }}">Novo agendamento</a>
</div>
<table>
    <thead><tr><th>Contratante</th><th>Data</th><th>Horário</th><th>Status</th><th>Valor total</th><th>Ações</th></tr></thead>
    <tbody>
    @forelse ($agendamentos as $agendamento)
        <tr>
            <td>{{ $agendamento->contratante?->nome }}</td>
            <td>{{ $agendamento->data_evento?->format('d/m/Y') }}</td>
            <td>{{ $agendamento->horario }}</td>
            <td>{{ $agendamento->status->label() }}</td>
            <td>R$ {{ number_format((float) $agendamento->valor_total, 2, ',', '.') }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('agendamentos.show', $agendamento) }}">Ver</a>
                <a class="btn" href="{{ route('agendamentos.edit', $agendamento) }}">Editar</a>
                <form method="POST" action="{{ route('agendamentos.destroy', $agendamento) }}" onsubmit="return confirm('Remover agendamento?')">
                    @csrf @method('DELETE')
                    <button class="btn" type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Nenhum agendamento cadastrado.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $agendamentos->links() }}
@endsection
