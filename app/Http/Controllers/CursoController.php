<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Idioma;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    /**
     * Listar cursos e permitir filtragem por idioma.
     */
    public function index(Request $request)
    {
        $query = Curso::with(['idioma', 'idiomaBase'])
            ->where('ativo', true);

        // Filtrar pelo idioma selecionado
        if ($request->filled('idioma')) {
            $query->where('idioma_id', $request->idioma);
        }

        $cursos = $query->latest()->paginate(12)->withQueryString();

        // Listar idiomas ativos para o filtro
        $idiomas = Idioma::where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view('cursos.index', compact('cursos', 'idiomas'));
    }


    /**
     * Apresentar os detalhes de um curso.
     */
    public function show(Curso $curso)
    {
        abort_unless($curso->ativo, 404);

        $curso->load([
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
        ]);

        return view('cursos.show', compact('curso'));
    }


    /**
     * Iniciar um curso.
     */
    public function comecar(Curso $curso)
    {
        abort_unless($curso->ativo, 404);

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        abort_unless(Auth::user()->role === 'aluno', 403);

        // Guardar o curso que o aluno pretende iniciar
        session(['curso_pretendido' => $curso->id]);

        return redirect()
            ->route('aluno.dashboard')
            ->with('success', 'Estás pronto para começar a aprender!');
    }
}
