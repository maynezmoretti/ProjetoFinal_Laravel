@extends('layouts.app')

@section('title', 'Contratantes')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;">
    <h1>Contratantes</h1>
    <a class="btn btn-primary" href="{{ route('contratantes.create') }}">Novo contratante</a>
</div>

<table>
    <thead>
    <tr>
        <th>Nome</th>
        <th>CPF/CNPJ</th>
        <th>Telefone</th>
        <th>E-mail</th>
        <th>Convidados</th>
        <th>Ações</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($contratantes as $contratante)
        <tr>
            <td>{{ $contratante->nome }}</td>
            <td>{{ $contratante->cpf_cnpj }}</td>
            <td>{{ $contratante->telefone }}</td>
            <td>{{ $contratante->email }}</td>
            <td>{{ $contratante->numero_convidados }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('contratantes.show', $contratante) }}">Ver</a>
                <a class="btn" href="{{ route('contratantes.edit', $contratante) }}">Editar</a>
                <form method="POST" action="{{ route('contratantes.destroy', $contratante) }}" onsubmit="return confirm('Remover contratante?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn" type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Nenhum contratante cadastrado.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $contratantes->links() }}
@endsection
