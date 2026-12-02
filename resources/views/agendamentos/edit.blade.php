@extends('layouts.app')
@section('title', 'Editar agendamento')
@section('content')
<h1>Editar agendamento</h1>
<form method="POST" action="{{ route('agendamentos.update', $agendamento) }}">
    @csrf
    @method('PUT')
    @include('agendamentos.partials.form')
    <p style="margin-top:16px;"><button class="btn btn-primary" type="submit">Atualizar</button></p>
</form>
@endsection
