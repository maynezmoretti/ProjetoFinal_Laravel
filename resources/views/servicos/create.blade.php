@extends('layouts.app')
@section('title', 'Novo serviço')
@section('content')
<h1>Novo serviço</h1>
<form method="POST" action="{{ route('servicos.store') }}">
    @csrf
    @include('servicos.partials.form')
    <p style="margin-top:16px;"><button class="btn btn-primary" type="submit">Salvar</button></p>
</form>
@endsection
