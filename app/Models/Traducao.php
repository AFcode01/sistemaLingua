<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Traducao extends Model
{
    protected $table = 'traducoes';

    protected $fillable = [
        'conteudo_id',
        'idioma_destino_id',
        'texto',
        'observacao',
    ];

    public function conteudo(): BelongsTo
    {
        return $this->belongsTo(Conteudo::class);
    }

    public function idiomaDestino(): BelongsTo
    {
        return $this->belongsTo(
            Idioma::class,
            'idioma_destino_id'
        );
    }
}
