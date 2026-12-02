<?php

namespace App\Http\Controllers;

use App\Models\OrdemServico;
use App\Models\Equipamento;
use Illuminate\Http\Request;

class OrdemServicoController extends Controller
{
    public function index()
    {
        $ordens = OrdemServico::with('equipamento')->latest()->get();

        return view('ordens-servico.index', compact('ordens'));
    }

    public function create()
    {
        $equipamentos = Equipamento::all();

        return view('ordens-servico.create', compact('equipamentos'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'codigo' => 'required|string|max:255|unique:ordem_servicos,codigo',
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'equipamento_id' => 'required|exists:equipamentos,id',
            'tipo' => 'required|string|max:255',
            'prioridade' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'tecnico' => 'nullable|string|max:255',
            'prazo_limite' => 'nullable|date',
        ]);

        OrdemServico::create($dados);

        return redirect()->route('ordens-servico.index')
            ->with('success', 'Ordem de serviço cadastrada com sucesso!');
    }

    public function show(OrdemServico $ordens_servico)
    {
        return view('ordens-servico.show', [
            'ordem' => $ordens_servico
        ]);
    }

    public function edit(OrdemServico $ordens_servico)
    {
        $equipamentos = Equipamento::all();

        return view('ordens-servico.edit', [
            'ordem' => $ordens_servico,
            'equipamentos' => $equipamentos
        ]);
    }

    public function update(Request $request, OrdemServico $ordens_servico)
    {
        $dados = $request->validate([
            'codigo' => 'required|string|max:255|unique:ordem_servicos,codigo,' . $ordens_servico->id,
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'equipamento_id' => 'required|exists:equipamentos,id',
            'tipo' => 'required|string|max:255',
            'prioridade' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'tecnico' => 'nullable|string|max:255',
            'prazo_limite' => 'nullable|date',
        ]);

        $ordens_servico->update($dados);

        return redirect()->route('ordens-servico.index')
            ->with('success', 'Ordem de serviço atualizada com sucesso!');
    }

    public function destroy(OrdemServico $ordens_servico)
    {
        $ordens_servico->delete();

        return redirect()->route('ordens-servico.index')
            ->with('success', 'Ordem de serviço excluída com sucesso!');
    }
}
