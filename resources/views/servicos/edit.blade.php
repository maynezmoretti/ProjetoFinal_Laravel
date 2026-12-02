@extends('layouts.app')
@section('title', 'Editar serviço')
@section('content')
<h1>Editar serviço</h1>
<form method="POST" action="{{ route('servicos.update', $servico) }}">
    @csrf
    @method('PUT')
    @include('servicos.partials.form')
    <p style="margin-top:16px;"><button class="btn btn-primary" type="submit">Atualizar</button></p>
</form>
@endsection
