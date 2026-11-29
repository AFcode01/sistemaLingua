
@extends('layouts.app')

@section('title', 'Gestão de Lições')

@section('content')
<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Gestão de Lições</h2>
            <p class="text-muted mb-0">Organiza as lições de cada módulo.</p>
        </div>

        <a href="{{ route('admin.licoes.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Nova lição
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.licoes.index') }}">
                <div class="row g-2 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label">Filtrar por módulo</label>

                        <select name="modulo" class="form-select">
                            <option value="">Todos os módulos</option>

                            @foreach($modulos as $modulo)
                                <option value="{{ $modulo->id }}"
                                    {{ request('modulo') == $modulo->id ? 'selected' : '' }}>
                                    {{ $modulo->curso->titulo }} — {{ $modulo->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button class="btn btn-success">Filtrar</button>
                        <a href="{{ route('admin.licoes.index') }}"
                           class="btn btn-outline-secondary">Limpar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Ordem</th>
                            <th>Lição</th>
                            <th>Módulo / Curso</th>
                            <th>XP</th>
                            <th>Estado</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($licoes as $licao)
                            <tr>
                                <td>{{ $licao->ordem }}</td>
                                <td class="fw-semibold">{{ $licao->titulo }}</td>

                                <td>
                                    {{ $licao->modulo->nome }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $licao->modulo->curso->titulo }}
                                    </small>
                                </td>

                                <td>{{ $licao->xp_recompensa }} XP</td>

                                <td>
                                    @if($licao->ativo)
                                        <span class="badge text-bg-success">Ativa</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inativa</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.licoes.edit', $licao) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.licoes.destroy', $licao) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Eliminar esta lição?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Nenhuma lição cadastrada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $licoes->links() }}
        </div>
    </div>

</div>
@endsection
