@extends('layouts.app')

@section('title', 'Editar contratante')

@section('content')
<h1>Editar contratante</h1>
<form method="POST" action="{{ route('contratantes.update', $contratante) }}">
    @csrf
    @method('PUT')
    @include('contratantes.partials.form')
    <p style="margin-top:16px;"><button class="btn btn-primary" type="submit">Atualizar</button></p>
</form>
@endsection
