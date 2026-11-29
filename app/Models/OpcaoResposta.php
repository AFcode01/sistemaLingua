<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpcaoResposta extends Model
{
    protected $table = 'opcoes_resposta';

    protected $fillable = [
        'pergunta_id',
        'conteudo_id',
        'texto',
        'correta',
        'ordem',
    ];

    protected function casts(): array
    {
        return [
            'correta' => 'boolean',
            'ordem' => 'integer',
        ];
    }

    public function pergunta(): BelongsTo
    {
        return $this->belongsTo(Pergunta::class);
    }

    public function conteudo(): BelongsTo
    {
        return $this->belongsTo(Conteudo::class);
    }
}
