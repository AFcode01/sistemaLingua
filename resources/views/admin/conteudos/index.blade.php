
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">Conteúdos linguísticos</h2>
            <p class="text-muted mb-0">Gere letras, palavras, números, frases e expressões.</p>
        </div>

        <a href="{{ route('admin.conteudos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Novo conteúdo
        </a>
    </div>

    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('sucesso') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('erro'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('erro') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('admin.conteudos.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Pesquisar conteúdo</label>
                        <input type="text" name="pesquisa"
                               class="form-control"
                               value="{{ request('pesquisa') }}"
                               placeholder="Escreva uma palavra...">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Idioma</label>
                        <select name="idioma_id" class="form-select">
                            <option value="">Todos os idiomas</option>
                            @foreach($idiomas as $idioma)
                                <option value="{{ $idioma->id }}"
                                    @selected(request('idioma_id') == $idioma->id)>
                                    {{ $idioma->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select">
                            <option value="">Todos os tipos</option>
                            <option value="letra" @selected(request('tipo') == 'letra')>Letra</option>
                            <option value="palavra" @selected(request('tipo') == 'palavra')>Palavra</option>
                            <option value="numero" @selected(request('tipo') == 'numero')>Número</option>
                            <option value="frase" @selected(request('tipo') == 'frase')>Frase</option>
                            <option value="expressao" @selected(request('tipo') == 'expressao')>Expressão</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-dark flex-grow-1">
                            <i class="bi bi-search"></i> Filtrar
                        </button>
                        <a href="{{ route('admin.conteudos.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Conteúdo</th>
                            <th>Tipo</th>
                            <th>Idioma</th>
                            <th>Estado</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($conteudos as $conteudo)
                            <tr>
                                <td>{{ $conteudo->id }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($conteudo->imagem)
                                            <img src="{{ asset('storage/'.$conteudo->imagem) }}"
                                                 alt="Imagem"
                                                 width="45" height="45"
                                                 class="rounded"
                                                 style="object-fit: cover;">
                                        @endif

                                        <div>
                                            <strong>{{ $conteudo->texto }}</strong>

                                            @if($conteudo->transcricao_fonetica)
                                                <div class="small text-muted">
                                                    {{ $conteudo->transcricao_fonetica }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ ucfirst($conteudo->tipo) }}
                                    </span>
                                </td>

                                <td>{{ $conteudo->idioma->nome ?? '—' }}</td>

                                <td>
                                    @if($conteudo->ativo)
                                        <span class="badge bg-success">Ativo</span>
                                    @else
                                        <span class="badge bg-secondary">Inativo</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.conteudos.edit', $conteudo) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.conteudos.destroy', $conteudo) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Tens a certeza que desejas eliminar este conteúdo?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Nenhum conteúdo encontrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $conteudos->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
