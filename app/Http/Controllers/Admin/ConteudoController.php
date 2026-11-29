<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conteudo;
use App\Models\Idioma;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ConteudoController extends Controller
{
    public function index(Request $request)
    {
        $query = Conteudo::with('idioma');

        if ($request->filled('idioma_id')) {
            $query->where('idioma_id', $request->idioma_id);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('pesquisa')) {
            $query->where('texto', 'like', '%' . $request->pesquisa . '%');
        }

        $conteudos = $query->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $idiomas = Idioma::orderBy('nome')->get();

        return view('admin.conteudos.index', compact(
            'conteudos',
            'idiomas'
        ));
    }

    public function create()
    {
        $idiomas = Idioma::where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view('admin.conteudos.create', compact('idiomas'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'idioma_id' => [
                'required',
                'exists:idiomas,id',
            ],
            'tipo' => [
                'required',
                Rule::in([
                    'letra',
                    'palavra',
                    'numero',
                    'frase',
                    'expressao',
                ]),
            ],
            'texto' => 'required|string|max:255',
            'transcricao_fonetica' => 'nullable|string|max:255',
            'explicacao' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'ativo' => 'nullable|boolean',
        ]);

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')
                ->store('conteudos', 'public');
        }

        $dados['ativo'] = $request->boolean('ativo');

        Conteudo::create($dados);

        return redirect()
            ->route('admin.conteudos.index')
            ->with('sucesso', 'Conteúdo cadastrado com sucesso!');
    }

    public function show(Conteudo $conteudo)
    {
        return redirect()->route('admin.conteudos.edit', $conteudo);
    }

    public function edit(Conteudo $conteudo)
    {
        $idiomas = Idioma::orderBy('nome')->get();

        return view('admin.conteudos.edit', compact(
            'conteudo',
            'idiomas'
        ));
    }

    public function update(Request $request, Conteudo $conteudo)
    {
        $dados = $request->validate([
            'idioma_id' => [
                'required',
                'exists:idiomas,id',
            ],
            'tipo' => [
                'required',
                Rule::in([
                    'letra',
                    'palavra',
                    'numero',
                    'frase',
                    'expressao',
                ]),
            ],
            'texto' => 'required|string|max:255',
            'transcricao_fonetica' => 'nullable|string|max:255',
            'explicacao' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'ativo' => 'nullable|boolean',
        ]);

        if ($request->hasFile('imagem')) {
            if ($conteudo->imagem) {
                Storage::disk('public')->delete($conteudo->imagem);
            }

            $dados['imagem'] = $request->file('imagem')
                ->store('conteudos', 'public');
        }

        $dados['ativo'] = $request->boolean('ativo');

        $conteudo->update($dados);

        return redirect()
            ->route('admin.conteudos.index')
            ->with('sucesso', 'Conteúdo atualizado com sucesso!');
    }

    public function destroy(Conteudo $conteudo)
    {
        if ($conteudo->traducoes()->exists() ||
            $conteudo->audios()->exists() ||
            $conteudo->expressoes()->exists() ||
            $conteudo->licoes()->exists()) {

            return redirect()
                ->route('admin.conteudos.index')
                ->with('erro', 'Este conteúdo está associado a outros registos e não pode ser eliminado.');
        }

        if ($conteudo->imagem) {
            Storage::disk('public')->delete($conteudo->imagem);
        }

        $conteudo->delete();

        return redirect()
            ->route('admin.conteudos.index')
            ->with('sucesso', 'Conteúdo eliminado com sucesso!');
    }
}
