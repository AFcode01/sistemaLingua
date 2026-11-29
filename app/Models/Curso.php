<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Curso extends Model
{
    protected $table = 'cursos';

    protected $fillable = [
        'idioma_id',
        'idioma_base_id',
        'titulo',
        'descricao',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    // Idioma que será ensinado
    public function idioma(): BelongsTo
    {
        return $this->belongsTo(Idioma::class);
    }

    // Idioma utilizado como apoio
    public function idiomaBase(): BelongsTo
    {
        return $this->belongsTo(Idioma::class, 'idioma_base_id');
    }

    // Módulos pertencentes ao curso
    public function modulos(): HasMany
    {
        return $this->hasMany(Modulo::class);
    }
}
