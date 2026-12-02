@extends('layouts.app')

@section('title', 'Contratante')

@section('content')
<h1>{{ $contratante->nome }}</h1>
<p><strong>CPF/CNPJ:</strong> {{ $contratante->cpf_cnpj }}</p>
<p><strong>Telefone:</strong> {{ $contratante->telefone }}</p>
<p><strong>E-mail:</strong> {{ $contratante->email }}</p>
<p><strong>Nº de convidados:</strong> {{ $contratante->numero_convidados }}</p>

<h2>Agendamentos</h2>
<ul>
    @forelse ($contratante->agendamentos as $agendamento)
        <li>{{ $agendamento->data_evento?->format('d/m/Y') }} - {{ $agendamento->status->label() }} - R$ {{ number_format((float) $agendamento->valor_total, 2, ',', '.') }}</li>
    @empty
        <li>Nenhum agendamento.</li>
    @endforelse
</ul>
@endsection
