<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use Illuminate\Http\Request;

class EquipamentoController extends Controller
{
    public function index()
    {
        $equipamentos = Equipamento::latest()->get();

        return view('equipamentos.index', compact('equipamentos'));
    }

    public function create()
    {
        return view('equipamentos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tag' => 'required|string|max:255|unique:equipamentos,tag',
            'nome' => 'required|string|max:255',
            'setor' => 'required|string|max:255',
            'criticidade' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        Equipamento::create($dados);

        return redirect()
            ->route('equipamentos.index')
            ->with('success', 'Equipamento cadastrado com sucesso!');
    }

    public function show(Equipamento $equipamento)
    {
        return view('equipamentos.show', compact('equipamento'));
    }

    public function edit(Equipamento $equipamento)
    {
        return view('equipamentos.edit', compact('equipamento'));
    }

    public function update(Request $request, Equipamento $equipamento)
    {
        $dados = $request->validate([
            'tag' => 'required|string|max:255|unique:equipamentos,tag,' . $equipamento->id,
            'nome' => 'required|string|max:255',
            'setor' => 'required|string|max:255',
            'criticidade' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        $equipamento->update($dados);

        return redirect()
            ->route('equipamentos.index')
            ->with('success', 'Equipamento atualizado com sucesso!');
    }

    public function destroy(Equipamento $equipamento)
    {
        $equipamento->delete();

        return redirect()
            ->route('equipamentos.index')
            ->with('success', 'Equipamento excluído com sucesso!');
    }
}
