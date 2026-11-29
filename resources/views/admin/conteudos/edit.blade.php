
@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('admin.conteudos.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Voltar aos conteúdos
        </a>

        <h2 class="fw-bold mt-3">Editar conteúdo</h2>
        <p class="text-muted">
            Estás a editar: <strong>{{ $conteudo->texto }}</strong>
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.conteudos.update', $conteudo) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('admin.conteudos._form')

                <hr class="my-4">

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Atualizar conteúdo
                    </button>

                    <a href="{{ route('admin.conteudos.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
