<?php

namespace App\Http\Controllers;

use App\Models\Idioma;
use App\Models\Curso;

class HomeController extends Controller
{
    public function index()
    {
        // Buscar idiomas ativos
        $idiomas = Idioma::where('ativo', true)
            ->orderBy('nome')
            ->get();

        // Buscar cursos ativos
        $cursos = Curso::with(['idioma', 'idiomaBase'])
            ->where('ativo', true)
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('idiomas', 'cursos'));
    }
}
