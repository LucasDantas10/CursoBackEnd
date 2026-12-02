@extends('layouts.app')

@section('title', 'Detalhes da Ordem')
@section('page-title', 'Detalhes da Ordem de Serviço')

@section('content')

<div class="form-container">

    <h2>{{ $ordem->titulo }}</h2>

    <p><strong>Código:</strong> {{ $ordem->codigo }}</p>

    <p><strong>Equipamento:</strong>
        {{ $ordem->equipamento->nome ?? 'Não encontrado' }}
    </p>

    <p><strong>Tag:</strong>
        {{ $ordem->equipamento->tag ?? 'Não encontrada' }}
    </p>

    <p><strong>Tipo:</strong> {{ ucfirst($ordem->tipo) }}</p>

    <p><strong>Prioridade:</strong> {{ ucfirst($ordem->prioridade) }}</p>

    <p><strong>Status:</strong>
        {{ ucfirst(str_replace('_', ' ', $ordem->status)) }}
    </p>

    <p><strong>Técnico:</strong>
        {{ $ordem->tecnico ?? 'Não definido' }}
    </p>

    <p><strong>Prazo limite:</strong>
        {{ $ordem->prazo_limite ?? 'Não definido' }}
    </p>

    <p><strong>Descrição:</strong></p>

    <p>{{ $ordem->descricao ?? 'Nenhuma descrição cadastrada.' }}</p>

    <a href="{{ route('ordens-servico.edit', $ordem->id) }}">
        Editar ordem
    </a>

    <a href="{{ route('ordens-servico.index') }}">
        Voltar
    </a>

</div>

@endsection
