@extends ('layouts.app')
@section('titulo', 'Editar Evento', $evento->titulo)
@section('conteudo')

<h1>Editar Evento: {{ $evento->titulo }}</h1>

@include('partials.campos')

@endsection

