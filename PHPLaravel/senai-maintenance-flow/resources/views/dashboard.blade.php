@extends('layouts.app')

@section('title', 'Dashboard | Maintenance Flow')

@section('page-title', 'Dashboard')

@section('content')

<style>
    .cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-top: 25px;
        margin-bottom: 35px;
    }

    .card {
        background: #f8fafc;
        padding: 22px;
        border-radius: 10px;
        border-left: 4px solid #2563eb;
    }

    .card h3 {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 12px;
    }

    .card p {
        font-size: 30px;
        font-weight: bold;
    }

    .tabela {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .tabela th,
    .tabela td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .tabela th {
        background: #f8fafc;
        color: #475569;
    }

    .status {
        padding: 5px 10px;
        border-radius: 20px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 12px;
    }

    @media (max-width: 1000px) {
        .cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .cards {
            grid-template-columns: 1fr;
        }
    }
</style>

<h2>Visão geral da manutenção</h2>

<p>Acompanhe os principais indicadores da indústria.</p>

<div class="cards">

    <div class="card">
        <h3>Total de equipamentos</h3>
        <p>{{ $totalEquipamentos }}</p>
    </div>

    <div class="card">
        <h3>Equipamentos operando</h3>
        <p>{{ $equipamentosOperando }}</p>
    </div>

    <div class="card">
        <h3>Ordens abertas</h3>
        <p>{{ $ordensAbertas }}</p>
    </div>

    <div class="card">
        <h3>Ordens críticas</h3>
        <p>{{ $ordensCriticas }}</p>
    </div>

</div>

<h2>Últimas ordens de serviço</h2>

<table class="tabela">
    <thead>
        <tr>
            <th>Código</th>
            <th>Título</th>
            <th>Equipamento</th>
            <th>Prioridade</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($ultimasOrdens as $ordem)
            <tr>
                <td>{{ $ordem->codigo }}</td>
                <td>{{ $ordem->titulo }}</td>
                <td>{{ $ordem->equipamento->nome }}</td>
                <td>{{ $ordem->prioridade }}</td>
                <td>
                    <span class="status">
                        {{ $ordem->status }}
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">
                    Nenhuma ordem de serviço cadastrada.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
