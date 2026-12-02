<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\OrdemServico;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEquipamentos = Equipamento::count();

        $equipamentosOperando = Equipamento::where(
            'status',
            'operando'
        )->count();

        $ordensAbertas = OrdemServico::where(
            'status',
            'aberta'
        )->count();

        $ordensCriticas = OrdemServico::where(
            'prioridade',
            'critica'
        )->count();

        $ultimasOrdens = OrdemServico::with('equipamento')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalEquipamentos',
            'equipamentosOperando',
            'ordensAbertas',
            'ordensCriticas',
            'ultimasOrdens'
        ));
    }
}
