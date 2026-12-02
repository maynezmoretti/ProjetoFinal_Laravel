@extends('layouts.app')
@section('title', 'Novo produto')
@section('content')
<h1>Novo produto</h1>
<form method="POST" action="{{ route('produtos.store') }}">
    @csrf
    @include('produtos.partials.form')
    <p style="margin-top:16px;"><button class="btn btn-primary" type="submit">Salvar</button></p>
</form>
@endsection
