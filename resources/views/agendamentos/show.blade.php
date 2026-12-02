@extends('layouts.app')
@section('title', 'Agendamento')
@section('content')
<h1>Agendamento #{{ $agendamento->id }}</h1>
<p><strong>Contratante:</strong> {{ $agendamento->contratante?->nome }}</p>
<p><strong>Data:</strong> {{ $agendamento->data_evento?->format('d/m/Y') }}</p>
<p><strong>Horário:</strong> {{ $agendamento->horario }}</p>
<p><strong>Status:</strong> {{ $agendamento->status->label() }}</p>
<p><strong>Valor total:</strong> R$ {{ number_format((float) $agendamento->valor_total, 2, ',', '.') }}</p>

<h2>Produtos</h2>
<ul>
@forelse($agendamento->produtos as $produto)
    <li>{{ $produto->nome }} — qtd {{ $produto->pivot->quantidade }} — R$ {{ number_format((float) $produto->pivot->preco_unitario, 2, ',', '.') }}</li>
@empty
    <li>Nenhum produto.</li>
@endforelse
</ul>

<h2>Serviços</h2>
<ul>
@forelse($agendamento->servicos as $servico)
    <li>{{ $servico->nome }} — qtd {{ $servico->pivot->quantidade }} — R$ {{ number_format((float) $servico->pivot->preco_unitario, 2, ',', '.') }}</li>
@empty
    <li>Nenhum serviço.</li>
@endforelse
</ul>
@endsection
