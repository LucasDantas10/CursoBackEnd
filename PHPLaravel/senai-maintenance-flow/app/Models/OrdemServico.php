<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdemServico extends Model
{
    protected $fillable = [
        'codigo',
        'titulo',
        'descricao',
        'equipamento_id',
        'tipo',
        'prioridade',
        'status',
        'tecnico',
        'prazo_limite',
    ];

    public function equipamento(): BelongsTo
    {
        return $this->belongsTo(Equipamento::class);
    }
}
