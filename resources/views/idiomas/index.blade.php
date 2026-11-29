
@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Aprende as Línguas Nacionais</h1>
        <p class="text-muted">
            Descobre e aprende as línguas de Angola.
        </p>
    </div>

    <div class="row g-4">

        @forelse($idiomas as $idioma)

            <div class="col-12 col-sm-6 col-lg-4">

                <div class="card h-100 border-0 shadow-sm">

                    @if($idioma->imagem)
                        <img src="{{ asset('storage/'.$idioma->imagem) }}"
                             class="card-img-top"
                             alt="{{ $idioma->nome }}"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 200px;">
                            <i class="bi bi-translate display-1 text-secondary"></i>
                        </div>
                    @endif

                    <div class="card-body text-center">

                        <h4 class="fw-bold">{{ $idioma->nome }}</h4>

                        <p class="text-muted">
                            {{ $idioma->descricao ?? 'Descobre esta língua nacional e começa a aprender.' }}
                        </p>

                        <a href="{{ route('cursos.index', ['idioma_id' => $idioma->id]) }}"
                           class="btn btn-primary">
                            Ver cursos
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info text-center">
                    Ainda não existem idiomas disponíveis.
                </div>
            </div>

        @endforelse

    </div>

</div>

@endsection
