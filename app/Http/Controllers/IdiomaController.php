<?php

namespace App\Http\Controllers;

use App\Models\Idioma;

class IdiomaController extends Controller
{
    public function index()
    {
        // Buscar idiomas ativos
        $idiomas = Idioma::where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view('idiomas.index', compact('idiomas'));
    }
}
