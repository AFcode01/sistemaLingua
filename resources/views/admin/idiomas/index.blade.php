
@extends('layouts.app')

@section('title', 'Gestão de Idiomas')

@section('content')
<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Gestão de Idiomas</h2>
            <p class="text-muted mb-0">Cadastra e administra os idiomas disponíveis.</p>
        </div>

        <a href="{{ route('admin.idiomas.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Novo idioma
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
                            <th>Imagem</th>
                            <th>Nome</th>
                            <th>Código</th>
                            <th>Estado</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($idiomas as $idioma)
                            <tr>
                                <td>
                                    @if($idioma->imagem)
                                        <img
                                            src="{{ asset('storage/' . $idioma->imagem) }}"
                                            alt="{{ $idioma->nome }}"
                                            width="55"
                                            height="45"
                                            style="object-fit: cover; border-radius: 6px;"
                                        >
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                             style="width:55px;height:45px;">
                                            <i class="bi bi-translate fs-4 text-success"></i>
                                        </div>
                                    @endif
                                </td>

                                <td class="fw-semibold">{{ $idioma->nome }}</td>
                                <td>{{ $idioma->codigo }}</td>

                                <td>
                                    @if($idioma->ativo)
                                        <span class="badge text-bg-success">Ativo</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inativo</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.idiomas.edit', $idioma) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.idiomas.destroy', $idioma) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Tens a certeza de que pretendes eliminar este idioma?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    Ainda não existem idiomas cadastrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $idiomas->links() }}
            </div>

        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mt-3">
        <i class="bi bi-arrow-left"></i> Voltar ao painel
    </a>

</div>
@endsection
