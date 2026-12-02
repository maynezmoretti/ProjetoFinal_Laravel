@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;">
    <h1>Produtos</h1>
    <a class="btn btn-primary" href="{{ route('produtos.create') }}">Novo produto</a>
</div>
<table>
    <thead><tr><th>Nome</th><th>Categoria</th><th>Preço</th><th>Status</th><th>Estoque</th><th>Ações</th></tr></thead>
    <tbody>
    @forelse ($produtos as $produto)
        <tr>
            <td>{{ $produto->nome }}</td>
            <td>{{ $produto->categoria?->nome }}</td>
            <td>R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</td>
            <td>{{ $produto->status }}</td>
            <td>{{ $produto->estoque }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('produtos.edit', $produto) }}">Editar</a>
                <form method="POST" action="{{ route('produtos.destroy', $produto) }}" onsubmit="return confirm('Remover produto?')">
                    @csrf @method('DELETE')
                    <button class="btn" type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Nenhum produto cadastrado.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $produtos->links() }}
@endsection
