<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Modulo;
use Illuminate\Http\Request;

class ModuloController extends Controller
{
    /**
     * Listar módulos.
     */
    public function index(Request $request)
    {
        $query = Modulo::with('curso');

        if ($request->filled('curso')) {
            $query->where('curso_id', $request->curso);
        }

        $modulos = $query->orderBy('curso_id')
            ->orderBy('ordem')
            ->paginate(10)
            ->withQueryString();

        $cursos = Curso::orderBy('titulo')->get();

        return view('admin.modulos.index', compact(
            'modulos',
            'cursos'
        ));
    }

    /**
     * Formulário de cadastro.
     */
    public function create()
    {
        $cursos = Curso::where('ativo', true)
            ->orderBy('titulo')
            ->get();

        return view('admin.modulos.create', compact('cursos'));
    }

    /**
     * Guardar módulo.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'curso_id' => ['required', 'exists:cursos,id'],
            'nome' => ['required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string', 'max:1000'],
            'icone' => ['nullable', 'string', 'max:100'],
            'ordem' => ['required', 'integer', 'min:1'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        Modulo::create($dados);

        return redirect()
            ->route('admin.modulos.index')
            ->with('success', 'Módulo cadastrado com sucesso!');
    }

    /**
     * Consultar módulo.
     */
    public function show(Modulo $modulo)
    {
        return redirect()->route('admin.modulos.edit', $modulo);
    }

    /**
     * Formulário de edição.
     */
    public function edit(Modulo $modulo)
    {
        $cursos = Curso::where('ativo', true)
            ->orderBy('titulo')
            ->get();

        return view('admin.modulos.edit', compact(
            'modulo',
            'cursos'
        ));
    }

    /**
     * Atualizar módulo.
     */
    public function update(Request $request, Modulo $modulo)
    {
        $dados = $request->validate([
            'curso_id' => ['required', 'exists:cursos,id'],
            'nome' => ['required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string', 'max:1000'],
            'icone' => ['nullable', 'string', 'max:100'],
            'ordem' => ['required', 'integer', 'min:1'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        $modulo->update($dados);

        return redirect()
            ->route('admin.modulos.index')
            ->with('success', 'Módulo atualizado com sucesso!');
    }

    /**
     * Eliminar módulo.
     */
    public function destroy(Modulo $modulo)
    {
        if ($modulo->licoes()->exists()) {
            return redirect()
                ->route('admin.modulos.index')
                ->with('error', 'Este módulo possui lições. Elimina primeiro as lições associadas.');
        }

        $modulo->delete();

        return redirect()
            ->route('admin.modulos.index')
            ->with('success', 'Módulo eliminado com sucesso!');
    }
}
