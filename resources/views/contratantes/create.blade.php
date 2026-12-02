@extends('layouts.app')

@section('title', 'Novo contratante')

@section('content')
<h1>Novo contratante</h1>
<form method="POST" action="{{ route('contratantes.store') }}">
    @csrf
    @include('contratantes.partials.form')
    <p style="margin-top:16px;"><button class="btn btn-primary" type="submit">Salvar</button></p>
</form>
@endsection
