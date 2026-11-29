<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Conteudo extends Model
{
    protected $table = 'conteudos';

    protected $fillable = [
        'idioma_id',
        'tipo',
        'texto',
        'transcricao_fonetica',
        'explicacao',
        'imagem',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    public function idioma(): BelongsTo
    {
        return $this->belongsTo(Idioma::class);
    }

    public function traducoes(): HasMany
    {
        return $this->hasMany(Traducao::class);
    }

    public function audios(): HasMany
    {
        return $this->hasMany(Audio::class);
    }

    public function expressoes(): HasMany
    {
        return $this->hasMany(Expressao::class);
    }

    public function licoes(): BelongsToMany
    {
        return $this->belongsToMany(
            Licao::class,
            'licao_conteudos'
        )->withPivot('ordem')->withTimestamps();
    }
}
