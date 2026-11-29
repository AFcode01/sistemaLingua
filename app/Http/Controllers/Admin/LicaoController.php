<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Licao;
use App\Models\Modulo;
use Illuminate\Http\Request;

class LicaoController extends Controller
{
    /**
     * Listar lições.
     */
    public function index(Request $request)
    {
        $query = Licao::with('modulo.curso');

        if ($request->filled('modulo')) {
            $query->where('modulo_id', $request->modulo);
        }

        $licoes = $query->orderBy('modulo_id')
            ->orderBy('ordem')
            ->paginate(10)
            ->withQueryString();

        $modulos = Modulo::with('curso')
            ->orderBy('nome')
            ->get();

        return view('admin.licoes.index', compact(
            'licoes',
            'modulos'
        ));
    }

    /**
     * Formulário de cadastro.
     */
    public function create()
    {
        $modulos = Modulo::with('curso')
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view('admin.licoes.create', compact('modulos'));
    }

    /**
     * Guardar lição.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'modulo_id' => ['required', 'exists:modulos,id'],
            'titulo' => ['required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string', 'max:2000'],
            'ordem' => ['required', 'integer', 'min:1'],
            'xp_recompensa' => ['required', 'integer', 'min:0'],
            'pontuacao_minima' => ['required', 'integer', 'min:0', 'max:100'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        Licao::create($dados);

        return redirect()
            ->route('admin.licoes.index')
            ->with('success', 'Lição cadastrada com sucesso!');
    }

    /**
     * Consultar lição.
     */
    public function show(Licao $licao)
    {
        return redirect()->route('admin.licoes.edit', $licao);
    }

    /**
     * Formulário de edição.
     */
    public function edit(Licao $licao)
    {
        $modulos = Modulo::with('curso')
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view('admin.licoes.edit', compact(
            'licao',
            'modulos'
        ));
    }

    /**
     * Atualizar lição.
     */
    public function update(Request $request, Licao $licao)
    {
        $dados = $request->validate([
            'modulo_id' => ['required', 'exists:modulos,id'],
            'titulo' => ['required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string', 'max:2000'],
            'ordem' => ['required', 'integer', 'min:1'],
            'xp_recompensa' => ['required', 'integer', 'min:0'],
            'pontuacao_minima' => ['required', 'integer', 'min:0', 'max:100'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        $licao->update($dados);

        return redirect()
            ->route('admin.licoes.index')
            ->with('success', 'Lição atualizada com sucesso!');
    }

    /**
     * Eliminar lição.
     */
    public function destroy(Licao $licao)
    {
        if ($licao->exercicios()->exists()) {
            return redirect()
                ->route('admin.licoes.index')
                ->with('error', 'Esta lição possui exercícios. Elimina primeiro os exercícios associados.');
        }

        $licao->delete();

        return redirect()
            ->route('admin.licoes.index')
            ->with('success', 'Lição eliminada com sucesso!');
    }
}
