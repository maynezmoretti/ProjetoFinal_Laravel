@extends('layouts.app')
@section('title', 'Novo agendamento')
@section('content')
<h1>Novo agendamento</h1>
<form method="POST" action="{{ route('agendamentos.store') }}">
    @csrf
    @include('agendamentos.partials.form')
    <p style="margin-top:16px;"><button class="btn btn-primary" type="submit">Salvar</button></p>
</form>
@endsection
