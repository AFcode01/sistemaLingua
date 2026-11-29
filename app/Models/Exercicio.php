<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercicio extends Model
{
    protected $table = 'exercicios';

    protected $fillable = [
        'licao_id',
        'tipo',
        'instrucao',
        'ordem',
        'xp_recompensa',
    ];

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
            'xp_recompensa' => 'integer',
        ];
    }

    public function licao(): BelongsTo
    {
        return $this->belongsTo(Licao::class);
    }

    public function perguntas(): HasMany
    {
        return $this->hasMany(Pergunta::class);
    }
}
