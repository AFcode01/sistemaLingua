<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Idioma;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class IdiomaController extends Controller
{
    /**
     * Listar idiomas.
     */
    public function index()
    {
        $idiomas = Idioma::orderBy('nome')
            ->paginate(10);

        return view('admin.idiomas.index', compact('idiomas'));
    }

    /**
     * Apresentar formulário de cadastro.
     */
    public function create()
    {
        return view('admin.idiomas.create');
    }

    /**
     * Guardar novo idioma.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'codigo' => ['required', 'string', 'max:20', 'unique:idiomas,codigo'],
            'descricao' => ['nullable', 'string', 'max:1000'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        // Guardar imagem no disco público.
        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')
                ->store('idiomas', 'public');
        }

        Idioma::create($dados);

        return redirect()
            ->route('admin.idiomas.index')
            ->with('success', 'Idioma cadastrado com sucesso!');
    }

    /**
     * Mostrar um idioma.
     */
    public function show(Idioma $idioma)
    {
        return redirect()->route('admin.idiomas.edit', $idioma);
    }

    /**
     * Apresentar formulário de edição.
     */
    public function edit(Idioma $idioma)
    {
        return view('admin.idiomas.edit', compact('idioma'));
    }

    /**
     * Atualizar idioma.
     */
    public function update(Request $request, Idioma $idioma)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'codigo' => [
                'required',
                'string',
                'max:20',
                Rule::unique('idiomas', 'codigo')->ignore($idioma->id),
            ],
            'descricao' => ['nullable', 'string', 'max:1000'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        // Substituir a imagem antiga, se uma nova for enviada.
        if ($request->hasFile('imagem')) {

            if ($idioma->imagem) {
                Storage::disk('public')->delete($idioma->imagem);
            }

            $dados['imagem'] = $request->file('imagem')
                ->store('idiomas', 'public');
        }

        $idioma->update($dados);

        return redirect()
            ->route('admin.idiomas.index')
            ->with('success', 'Idioma atualizado com sucesso!');
    }

    /**
     * Eliminar idioma.
     */
    public function destroy(Idioma $idioma)
    {
        // Não permitir eliminar idiomas que já estejam associados.
        $temCursos = $idioma->cursos()->exists();
        $temCursosBase = $idioma->cursosComoBase()->exists();
        $temConteudos = $idioma->conteudos()->exists();

        if ($temCursos || $temCursosBase || $temConteudos) {
            return redirect()
                ->route('admin.idiomas.index')
                ->with('error', 'Não é possível eliminar este idioma porque está associado a cursos ou conteúdos. Podes desativá-lo.');
        }

        if ($idioma->imagem) {
            Storage::disk('public')->delete($idioma->imagem);
        }

        $idioma->delete();

        return redirect()
            ->route('admin.idiomas.index')
            ->with('success', 'Idioma eliminado com sucesso!');
    }
}
