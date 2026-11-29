<?php

namespace App\Http\Controllers\Aluno;

use App\Http\Controllers\Controller;
use App\Models\Curso;

class DashboardController extends Controller
{
    public function index()
    {
        // Recuperar o último curso escolhido pelo aluno
        $cursoId = session('curso_pretendido');

        // Carregar o curso selecionado e os seus módulos e lições
        $curso = null;

        if ($cursoId) {
            $curso = Curso::with([
                'idioma',
                'idiomaBase',
                'modulos' => function ($query) {
                    $query->where('ativo', true)
                        ->orderBy('ordem')
                        ->with([
                            'licoes' => function ($query) {
                                $query->where('ativo', true)
                                    ->orderBy('ordem');
                            }
                        ]);
                }
            ])
            ->where('ativo', true)
            ->find($cursoId);
        }

        // Buscar outros cursos disponíveis
        $cursos = Curso::with(['idioma', 'idiomaBase'])
            ->where('ativo', true)
            ->orderBy('titulo')
            ->take(6)
            ->get();

        return view('aluno.dashboard', compact('curso', 'cursos'));
    }
}
