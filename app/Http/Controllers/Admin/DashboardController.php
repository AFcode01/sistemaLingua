<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Models\Idioma;
use App\Models\Curso;
use App\Models\Modulo;
use App\Models\Licao;
use App\Models\Conteudo;
use App\Models\Exercicio;
use App\Models\Pergunta;

class DashboardController extends Controller
{
    public function index()
    {
        // Estatísticas gerais da plataforma
        $estatisticas = [
            'idiomas' => Idioma::count(),
            'cursos' => Curso::count(),
            'modulos' => Modulo::count(),
            'licoes' => Licao::count(),
            'conteudos' => Conteudo::count(),
            'exercicios' => Exercicio::count(),
            'perguntas' => Pergunta::count(),
        ];

        // Cursos mais recentemente criados
        $cursosRecentes = Curso::with(['idioma', 'idiomaBase'])
            ->latest()
            ->take(5)
            ->get();

        // Idiomas cadastrados
        $idiomas = Idioma::orderBy('nome')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'estatisticas',
            'cursosRecentes',
            'idiomas'
        ));
    }
}
