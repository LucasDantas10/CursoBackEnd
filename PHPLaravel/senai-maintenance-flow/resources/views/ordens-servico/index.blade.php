@extends('layouts.app')

@section('title', 'Ordens de Serviço')
@section('page-title', 'Ordens de Serviço')

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2>Ordens de Serviço</h2>
        <p>Gerencie as manutenções dos equipamentos.</p>
    </div>

    <a href="{{ route('ordens-servico.create') }}"
       style="background: #2563eb; color: white; padding: 12px 18px; border-radius: 8px; text-decoration: none;">
        + Nova Ordem
    </a>
</div>

@if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<div style="background: white; padding: 20px; border-radius: 12px; overflow-x: auto;">

    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 2px solid #e5e7eb;">
                <th style="padding: 12px;">Código</th>
                <th style="padding: 12px;">Título</th>
                <th style="padding: 12px;">Equipamento</th>
                <th style="padding: 12px;">Prioridade</th>
                <th style="padding: 12px;">Status</th>
                <th style="padding: 12px;">Técnico</th>
                <th style="padding: 12px;">Ações</th>
            </tr>
        </thead>

        <tbody>
            @forelse($ordens as $ordem)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 12px;">{{ $ordem->codigo }}</td>
                    <td style="padding: 12px;">{{ $ordem->titulo }}</td>
                    <td style="padding: 12px;">{{ $ordem->equipamento->nome }}</td>
                    <td style="padding: 12px;">{{ ucfirst($ordem->prioridade) }}</td>
                    <td style="padding: 12px;">{{ ucfirst($ordem->status) }}</td>
                    <td style="padding: 12px;">{{ $ordem->tecnico ?? 'Não definido' }}</td>

                    <td style="padding: 12px; white-space: nowrap;">
                        <a href="{{ route('ordens-servico.show', $ordem->id) }}">Ver</a>

                        <a href="{{ route('ordens-servico.edit', $ordem->id) }}"
                           style="margin-left: 8px;">Editar</a>

                        <form action="{{ route('ordens-servico.destroy', $ordem->id) }}"
                              method="POST"
                              style="display: inline;"
                              onsubmit="return confirm('Deseja realmente excluir esta ordem?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    style="border: none; background: none; color: red; cursor: pointer; margin-left: 8px;">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding: 25px; text-align: center; color: #64748b;">
                        Nenhuma ordem de serviço cadastrada.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
