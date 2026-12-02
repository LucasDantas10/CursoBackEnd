@extends('layouts.app')

@section('title', 'Cadastrar Equipamento')

@section('page-title', 'Cadastrar Equipamento')

@section('content')

<style>
    .formulario {
        max-width: 750px;
    }

    .campo {
        margin-bottom: 20px;
    }

    .campo label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }

    .campo input,
    .campo select,
    .campo textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 15px;
    }

    .campo textarea {
        resize: vertical;
    }

    .botoes {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .botao {
        padding: 12px 20px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
    }

    .salvar {
        background: #2563eb;
        color: white;
    }

    .voltar {
        background: #e2e8f0;
        color: #1e293b;
    }

    .erro {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }
</style>

<div class="formulario">

    <h2>Informações do equipamento</h2>

    <p>Preencha os dados para cadastrar um novo equipamento.</p>

    @if ($errors->any())
        <div style="background: #fee2e2; padding: 15px; margin-top: 20px; border-radius: 8px;">
            <strong>Verifique os campos preenchidos.</strong>
        </div>
    @endif

    <form action="{{ route('equipamentos.store') }}" method="POST">
        @csrf

        <div class="campo">
            <label for="tag">Tag do equipamento</label>
            <input
                type="text"
                name="tag"
                id="tag"
                value="{{ old('tag') }}"
                placeholder="Ex: MAQ-001"
                required
            >
            @error('tag')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="nome">Nome do equipamento</label>
            <input
                type="text"
                name="nome"
                id="nome"
                value="{{ old('nome') }}"
                placeholder="Ex: Compressor Industrial"
                required
            >
            @error('nome')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="setor">Setor</label>
            <input
                type="text"
                name="setor"
                id="setor"
                value="{{ old('setor') }}"
                placeholder="Ex: Produção"
                required
            >
            @error('setor')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="criticidade">Criticidade</label>
            <select name="criticidade" id="criticidade" required>
                <option value="">Selecione</option>
                <option value="baixa" {{ old('criticidade') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                <option value="media" {{ old('criticidade') == 'media' ? 'selected' : '' }}>Média</option>
                <option value="alta" {{ old('criticidade') == 'alta' ? 'selected' : '' }}>Alta</option>
            </select>
            @error('criticidade')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="status">Status</label>
            <select name="status" id="status" required>
                <option value="operando" {{ old('status', 'operando') == 'operando' ? 'selected' : '' }}>Operando</option>
                <option value="parado" {{ old('status') == 'parado' ? 'selected' : '' }}>Parado</option>
                <option value="manutencao" {{ old('status') == 'manutencao' ? 'selected' : '' }}>Em manutenção</option>
            </select>
            @error('status')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="descricao">Descrição</label>
            <textarea
                name="descricao"
                id="descricao"
                rows="4"
                placeholder="Descreva o equipamento..."
            >{{ old('descricao') }}</textarea>
            @error('descricao')
                <p class="erro">{{ $message }}</p>
            @enderror
        </div>

        <div class="botoes">
            <button type="submit" class="botao salvar">
                Cadastrar equipamento
            </button>

            <a href="{{ route('equipamentos.index') }}" class="botao voltar">
                Voltar
            </a>
        </div>

    </form>

</div>

@endsection
