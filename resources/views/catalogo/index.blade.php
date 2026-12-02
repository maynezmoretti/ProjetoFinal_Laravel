@extends('layouts.app')
@section('title', 'Catálogo')
@section('content')
<h1>Catálogo</h1>
<form method="GET" action="{{ route('catalogo.index') }}" class="grid" style="margin-bottom:16px;">
    <div>
        <label for="categoria">Categoria</label>
        <select id="categoria" name="categoria">
            <option value="">Todas</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected((int) $categoriaId === $categoria->id)>{{ $categoria->nome }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="ordenar">Ordenar por preço</label>
        <select id="ordenar" name="ordenar">
            <option value="preco_asc" @selected($ordenar === 'preco_asc')>Menor preço</option>
            <option value="preco_desc" @selected($ordenar === 'preco_desc')>Maior preço</option>
        </select>
    </div>
    <div style="align-self:end;"><button class="btn btn-primary" type="submit">Filtrar</button></div>
</form>

<h2>Produtos</h2>
<table>
    <thead><tr><th>Nome</th><th>Categoria</th><th>Descrição</th><th>Preço</th></tr></thead>
    <tbody>
    @forelse ($produtos as $produto)
        <tr><td>{{ $produto->nome }}</td><td>{{ $produto->categoria?->nome }}</td><td>{{ $produto->descricao }}</td><td>R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</td></tr>
    @empty
        <tr><td colspan="4">Nenhum produto disponível.</td></tr>
    @endforelse
    </tbody>
</table>

<h2>Serviços</h2>
<table>
    <thead><tr><th>Nome</th><th>Categoria</th><th>Descrição</th><th>Duração</th><th>Preço</th></tr></thead>
    <tbody>
    @forelse ($servicos as $servico)
        <tr><td>{{ $servico->nome }}</td><td>{{ $servico->categoria?->nome }}</td><td>{{ $servico->descricao }}</td><td>{{ $servico->duracao_minutos }} min</td><td>R$ {{ number_format((float) $servico->preco, 2, ',', '.') }}</td></tr>
    @empty
        <tr><td colspan="5">Nenhum serviço disponível.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
