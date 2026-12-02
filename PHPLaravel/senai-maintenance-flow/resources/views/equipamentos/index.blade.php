@extends('layouts.app')

@section('title', 'Equipamentos')

@section('page-title', 'Equipamentos')

@section('content')

<style>
    .topo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .botao {
        padding: 11px 18px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        border-radius: 7px;
        border: none;
        cursor: pointer;
    }

    .tabela {
        width: 100%;
        border-collapse: collapse;
    }

    .tabela th,
    .tabela td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .tabela th {
        background: #f8fafc;
    }

    .acoes {
        display: flex;
        gap: 8px;
    }

    .editar {
        background: #0f766e;
    }

    .excluir {
        background: #dc2626;
    }

    .mensagem {
        padding: 15px;
        background: #dcfce7;
        color: #166534;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .vazio {
        text-align: center;
        padding: 30px;
        color: #64748b;
    }
</style>

<div class="topo">
    <div>
        <h2>Equipamentos cadastrados</h2>
        <p>Gerencie os equipamentos da indústria.</p>
    </div>

    <a href="{{ route('equipamentos.create') }}" class="botao">
        + Novo equipamento
    </a>
</div>

@if (session('success'))
    <div class="mensagem">
        {{ session('success') }}
    </div>
@endif

<table class="tabela">
    <thead>
        <tr>
            <th>Tag</th>
            <th>Nome</th>
            <th>Setor</th>
            <th>Criticidade</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($equipamentos as $equipamento)
            <tr>
                <td>{{ $equipamento->tag }}</td>
                <td>{{ $equipamento->nome }}</td>
                <td>{{ $equipamento->setor }}</td>
                <td>{{ ucfirst($equipamento->criticidade) }}</td>
                <td>{{ ucfirst($equipamento->status) }}</td>

                <td>
                    <div class="acoes">
                        <a
                            href="{{ route('equipamentos.edit', $equipamento) }}"
                            class="botao editar"
                        >
                            Editar
                        </a>

                        <form
                            action="{{ route('equipamentos.destroy', $equipamento) }}"
                            method="POST"
                            onsubmit="return confirm('Deseja realmente excluir este equipamento?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="botao excluir">
                                Excluir
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="vazio">
                    Nenhum equipamento cadastrado ainda.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
