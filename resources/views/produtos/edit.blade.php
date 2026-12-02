@extends('layouts.app')
@section('title', 'Editar produto')
@section('content')
<h1>Editar produto</h1>
<form method="POST" action="{{ route('produtos.update', $produto) }}">
    @csrf
    @method('PUT')
    @include('produtos.partials.form')
    <p style="margin-top:16px;"><button class="btn btn-primary" type="submit">Atualizar</button></p>
</form>
@endsection
