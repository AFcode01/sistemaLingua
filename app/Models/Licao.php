<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Licao extends Model
{
    protected $table = 'licoes';

    protected $fillable = [
        'modulo_id',
        'titulo',
        'descricao',
        'ordem',
        'xp_recompensa',
        'pontuacao_minima',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
            'xp_recompensa' => 'integer',
            'pontuacao_minima' => 'integer',
            'ativo' => 'boolean',
        ];
    }

    public function modulo(): BelongsTo
    {
        return $this->belongsTo(Modulo::class);
    }

    public function exercicios(): HasMany
    {
        return $this->hasMany(Exercicio::class);
    }

    // Conteúdos apresentados nesta lição
    public function conteudos(): BelongsToMany
    {
        return $this->belongsToMany(
            Conteudo::class,
            'licao_conteudos'
        )->withPivot('ordem')->withTimestamps();
    }
}
