
@extends('layouts.app')

@section('title', 'Gestão de Módulos')

@section('content')
<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Gestão de Módulos</h2>
            <p class="text-muted mb-0">Organiza os conteúdos dos cursos por módulos.</p>
        </div>

        <a href="{{ route('admin.modulos.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Novo módulo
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
            <form method="GET" action="{{ route('admin.modulos.index') }}">
                <div class="row g-2 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label">Filtrar por curso</label>

                        <select name="curso" class="form-select">
                            <option value="">Todos os cursos</option>

                            @foreach($cursos as $curso)
                                <option value="{{ $curso->id }}"
                                    {{ request('curso') == $curso->id ? 'selected' : '' }}>
                                    {{ $curso->titulo }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button class="btn btn-success">Filtrar</button>
                        <a href="{{ route('admin.modulos.index') }}"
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
                            <th>Módulo</th>
                            <th>Curso</th>
                            <th>Lições</th>
                            <th>Estado</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($modulos as $modulo)
                            <tr>
                                <td>{{ $modulo->ordem }}</td>

                                <td class="fw-semibold">
                                    {{ $modulo->nome }}
                                </td>

                                <td>{{ $modulo->curso->titulo }}</td>

                                <td>{{ $modulo->licoes()->count() }}</td>

                                <td>
                                    @if($modulo->ativo)
                                        <span class="badge text-bg-success">Ativo</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inativo</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.modulos.edit', $modulo) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.modulos.destroy', $modulo) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Eliminar este módulo?')">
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
                                    Nenhum módulo cadastrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $modulos->links() }}
        </div>
    </div>

</div>
@endsection
