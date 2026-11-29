
@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('admin.conteudos.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Voltar aos conteúdos
        </a>

        <h2 class="fw-bold mt-3">Cadastrar conteúdo</h2>
        <p class="text-muted">Preenche os dados do novo conteúdo linguístico.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.conteudos.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                @include('admin.conteudos._form')

                <hr class="my-4">

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> Guardar conteúdo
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
