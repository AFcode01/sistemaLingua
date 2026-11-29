<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Idioma;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::with(['idioma', 'idiomaBase'])
            ->latest()
            ->paginate(10);

        return view('admin.cursos.index', compact('cursos'));
    }

    public function create()
    {
        $idiomas = Idioma::where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view('admin.cursos.create', compact('idiomas'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string', 'max:2000'],
            'idioma_id' => ['required', 'exists:idiomas,id'],
            'idioma_base_id' => ['required', 'exists:idiomas,id'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        Curso::create($dados);

        return redirect()
            ->route('admin.cursos.index')
            ->with('success', 'Curso cadastrado com sucesso!');
    }

    public function show(Curso $curso)
    {
        return redirect()->route('admin.cursos.edit', $curso);
    }

    public function edit(Curso $curso)
    {
        $idiomas = Idioma::where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view('admin.cursos.edit', compact('curso', 'idiomas'));
    }

    public function update(Request $request, Curso $curso)
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string', 'max:2000'],
            'idioma_id' => ['required', 'exists:idiomas,id'],
            'idioma_base_id' => ['required', 'exists:idiomas,id'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        $curso->update($dados);

        return redirect()
            ->route('admin.cursos.index')
            ->with('success', 'Curso atualizado com sucesso!');
    }

    public function destroy(Curso $curso)
    {
        // Não eliminar cursos que já tenham módulos associados.
        if ($curso->modulos()->exists()) {
            return redirect()
                ->route('admin.cursos.index')
                ->with('error', 'Este curso possui módulos. Elimina ou reorganiza os módulos antes de eliminar o curso.');
        }

        $curso->delete();

        return redirect()
            ->route('admin.cursos.index')
            ->with('success', 'Curso eliminado com sucesso!');
    }
}
