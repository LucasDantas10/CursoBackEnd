@extends('layouts.app')

@section('title', 'Editar Equipamento')
@section('page-title', 'Editar Equipamento')

@section('content')

<div class="form-container">

    <h2>Editar equipamento</h2>
    <p>Atualize as informações do equipamento abaixo.</p>

    <form action="{{ route('equipamentos.update', $equipamento->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Tag</label>
        <input type="text" name="tag" value="{{ old('tag', $equipamento->tag) }}" required>

        <label>Nome</label>
        <input type="text" name="nome" value="{{ old('nome', $equipamento->nome) }}" required>

        <label>Setor</label>
        <input type="text" name="setor" value="{{ old('setor', $equipamento->setor) }}" required>

        <label>Criticidade</label>
        <select name="criticidade" required>
            <option value="baixa" {{ old('criticidade', $equipamento->criticidade) == 'baixa' ? 'selected' : '' }}>Baixa</option>
            <option value="media" {{ old('criticidade', $equipamento->criticidade) == 'media' ? 'selected' : '' }}>Média</option>
            <option value="alta" {{ old('criticidade', $equipamento->criticidade) == 'alta' ? 'selected' : '' }}>Alta</option>
        </select>

        <label>Status</label>
        <select name="status" required>
            <option value="operando" {{ old('status', $equipamento->status) == 'operando' ? 'selected' : '' }}>Operando</option>
            <option value="parado" {{ old('status', $equipamento->status) == 'parado' ? 'selected' : '' }}>Parado</option>
            <option value="manutencao" {{ old('status', $equipamento->status) == 'manutencao' ? 'selected' : '' }}>Em manutenção</option>
        </select>

        <label>Descrição</label>
        <textarea name="descricao">{{ old('descricao', $equipamento->descricao) }}</textarea>

        <button type="submit">Salvar alterações</button>

        <a href="{{ route('equipamentos.index') }}">Cancelar</a>
    </form>

</div>

@endsection
