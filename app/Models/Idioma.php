<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Idioma extends Model
{
    protected $table = 'idiomas';

    protected $fillable = [
        'nome',
        'codigo',
        'descricao',
        'imagem',
        'ativo',
    ];

    

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    // Cursos que ensinam este idioma
    public function cursos(): HasMany
    {
        return $this->hasMany(Curso::class);
    }

    // Conteúdos pertencentes a este idioma
    public function conteudos(): HasMany
    {
        return $this->hasMany(Conteudo::class);
    }

    // Cursos que utilizam este idioma como língua de apoio
    public function cursosComoBase(): HasMany
    {
        return $this->hasMany(Curso::class, 'idioma_base_id');
    }
}
