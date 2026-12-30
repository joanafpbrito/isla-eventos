@extends('layouts.app')
@section('titulo', $evento->titulo)
@section('conteudo')
    <h1>{{ $evento->titulo }}</h1>
    <p>Tipo: {{ $evento->tipo->nome }}</p>
    <p>Data: {{ date('d/m/Y', strtotime($evento->data)) }}</p>
    <p>Local: {{ $evento->local }}</p>
    @if ($evento->descricao)
        <p>Descrição: {{ $evento->descricao }}</p>
    @endif
    <p>  Inscritos: {{ $evento->inscritos }} de {{ $evento->vagas }}</p>

    <div class="inline-button">
        <a href="{{ route('eventos.edit', $evento->id) }}" role="button" class="botao">Editar</a>
        <form method="POST" action="{{ route('eventos.destroy', $evento) }}"
        onsubmit="return confirm('Apagar este evento?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="botao">Apagar</button>
        </form>
    </div>
    <a href="{{ route('eventos.index') }}" role="button" class="botao">Voltar</a>
@endsection