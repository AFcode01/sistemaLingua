<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class LicaoConteudo extends Pivot
{
    protected $table = 'licao_conteudos';

    protected $fillable = [
        'licao_id',
        'conteudo_id',
        'ordem',
    ];
}
