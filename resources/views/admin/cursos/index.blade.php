
@extends('layouts.app')

@section('title', 'Gestão de Cursos')

@section('content')
<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Gestão de Cursos</h2>
            <p class="text-muted mb-0">Administra os cursos de aprendizagem.</p>
        </div>

        <a href="{{ route('admin.cursos.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Novo curso
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Curso</th>
                            <th>Idioma ensinado</th>
                            <th>Idioma base</th>
                            <th>Estado</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($cursos as $curso)
                            <tr>
                                <td class="fw-semibold">{{ $curso->titulo }}</td>
                                <td>{{ $curso->idioma->nome }}</td>
                                <td>{{ $curso->idiomaBase->nome }}</td>

                                <td>
                                    @if($curso->ativo)
                                        <span class="badge text-bg-success">Ativo</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inativo</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.cursos.edit', $curso) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.cursos.destroy', $curso) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Tens a certeza de que pretendes eliminar este curso?')">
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
                                <td colspan="5" class="text-center text-muted py-5">
                                    Ainda não existem cursos cadastrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $cursos->links() }}

        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mt-3">
        <i class="bi bi-arrow-left"></i> Voltar ao painel
    </a>

</div>
@endsection
