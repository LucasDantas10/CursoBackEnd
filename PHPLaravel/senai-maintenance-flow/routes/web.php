
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\OrdemServicoController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('equipamentos', EquipamentoController::class);

Route::resource('ordens-servico', OrdemServicoController::class);
