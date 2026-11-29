<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Audio extends Model
{
    protected $table = 'audios';

    protected $fillable = [
        'conteudo_id',
        'arquivo',
        'variante',
        'locutor',
        'velocidade',
        'principal',
    ];

    protected function casts(): array
    {
        return [
            'velocidade' => 'decimal:2',
            'principal' => 'boolean',
        ];
    }

    public function conteudo(): BelongsTo
    {
        return $this->belongsTo(Conteudo::class);
    }
}
