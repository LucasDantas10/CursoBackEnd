@extends('layouts.app')

@section('title', 'Nova Ordem de Serviço')
@section('page-title', 'Nova Ordem de Serviço')

@section('content')

<div class="form-container">

    <h2>Cadastrar Ordem de Serviço</h2>
    <p>Preencha os dados da manutenção.</p>

    <form action="{{ route('ordens-servico.store') }}" method="POST">
        @csrf

        <label>Código</label>
        <input type="text" name="codigo" value="{{ old('codigo') }}" placeholder="Ex: OS-001" required>
        @error('codigo')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <label>Título</label>
        <input type="text" name="titulo" value="{{ old('titulo') }}" placeholder="Ex: Manutenção preventiva" required>

        <label>Equipamento</label>
        <select name="equipamento_id" required>
            <option value="">Selecione um equipamento</option>

            @foreach($equipamentos as $equipamento)
                <option value="{{ $equipamento->id }}" {{ old('equipamento_id') == $equipamento->id ? 'selected' : '' }}>
                    {{ $equipamento->tag }} - {{ $equipamento->nome }}
                </option>
            @endforeach
        </select>

        <label>Tipo de manutenção</label>
        <select name="tipo" required>
            <option value="">Selecione</option>
            <option value="preventiva">Preventiva</option>
            <option value="corretiva">Corretiva</option>
            <option value="preditiva">Preditiva</option>
        </select>

        <label>Prioridade</label>
        <select name="prioridade" required>
            <option value="baixa">Baixa</option>
            <option value="media" selected>Média</option>
            <option value="alta">Alta</option>
            <option value="critica">Crítica</option>
        </select>

        <label>Status</label>
        <select name="status" required>
            <option value="aberta">Aberta</option>
            <option value="em_andamento">Em andamento</option>
            <option value="concluida">Concluída</option>
        </select>

        <label>Técnico responsável</label>
        <input type="text" name="tecnico" value="{{ old('tecnico') }}" placeholder="Nome do técnico">

        <label>Prazo limite</label>
        <input type="date" name="prazo_limite" value="{{ old('prazo_limite') }}">

        <label>Descrição</label>
        <textarea name="descricao" placeholder="Descreva o serviço...">{{ old('descricao') }}</textarea>

        <button type="submit">Cadastrar Ordem</button>

        <a href="{{ route('ordens-servico.index') }}">Cancelar</a>

    </form>

</div>

@endsection
