@extends('layouts.app')

@section('title', 'Detalhes do Equipamento')
@section('page-title', 'Detalhes do Equipamento')

@section('content')

<div class="form-container">

    <h2>{{ $equipamento->nome }}</h2>

    <p><strong>Tag:</strong> {{ $equipamento->tag }}</p>
    <p><strong>Setor:</strong> {{ $equipamento->setor }}</p>
    <p><strong>Criticidade:</strong> {{ $equipamento->criticidade }}</p>
    <p><strong>Status:</strong> {{ $equipamento->status }}</p>

    <p><strong>Descrição:</strong></p>
    <p>{{ $equipamento->descricao ?? 'Nenhuma descrição cadastrada.' }}</p>

    <a href="{{ route('equipamentos.edit', $equipamento->id) }}">
        Editar equipamento
    </a>

    <a href="{{ route('equipamentos.index') }}">
        Voltar
    </a>

</div>

@endsection
