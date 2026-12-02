@extends('layouts.app')

@section('title', 'Editar Ordem de Serviço')
@section('page-title', 'Editar Ordem de Serviço')

@section('content')

<div class="form-container">

    <h2>Editar Ordem de Serviço</h2>
    <p>Atualize as informações da manutenção.</p>

    <form action="{{ route('ordens-servico.update', $ordem->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Código</label>
        <input type="text" name="codigo"
            value="{{ old('codigo', $ordem->codigo) }}" required>

        <label>Título</label>
        <input type="text" name="titulo"
            value="{{ old('titulo', $ordem->titulo) }}" required>

        <label>Equipamento</label>
        <select name="equipamento_id" required>
            @foreach($equipamentos as $equipamento)
                <option value="{{ $equipamento->id }}"
                    {{ old('equipamento_id', $ordem->equipamento_id) == $equipamento->id ? 'selected' : '' }}>
                    {{ $equipamento->tag }} - {{ $equipamento->nome }}
                </option>
            @endforeach
        </select>

        <label>Tipo de manutenção</label>
        <select name="tipo" required>
            @foreach(['preventiva', 'corretiva', 'preditiva'] as $tipo)
                <option value="{{ $tipo }}"
                    {{ old('tipo', $ordem->tipo) == $tipo ? 'selected' : '' }}>
                    {{ ucfirst($tipo) }}
                </option>
            @endforeach
        </select>

        <label>Prioridade</label>
        <select name="prioridade" required>
            @foreach(['baixa', 'media', 'alta', 'critica'] as $prioridade)
                <option value="{{ $prioridade }}"
                    {{ old('prioridade', $ordem->prioridade) == $prioridade ? 'selected' : '' }}>
                    {{ ucfirst($prioridade) }}
                </option>
            @endforeach
        </select>

        <label>Status</label>
        <select name="status" required>
            @foreach(['aberta', 'em_andamento', 'concluida'] as $status)
                <option value="{{ $status }}"
                    {{ old('status', $ordem->status) == $status ? 'selected' : '' }}>
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>

        <label>Técnico responsável</label>
        <input type="text" name="tecnico"
            value="{{ old('tecnico', $ordem->tecnico) }}">

        <label>Prazo limite</label>
        <input type="date" name="prazo_limite"
            value="{{ old('prazo_limite', $ordem->prazo_limite) }}">

        <label>Descrição</label>
        <textarea name="descricao">{{ old('descricao', $ordem->descricao) }}</textarea>

        <button type="submit">Salvar alterações</button>

        <a href="{{ route('ordens-servico.index') }}">Cancelar</a>

    </form>

</div>

@endsection
