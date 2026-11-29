
@extends('layouts.app')

@section('title', 'Início | Aprende Línguas de Angola')

@section('content')

<!-- SECÇÃO PRINCIPAL -->
<section class="py-5" style="background: #f2f8f3;">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <span class="badge rounded-pill mb-3 px-3 py-2"
                      style="background: #d9f1e2; color: #168a55;">
                    <i class="bi bi-stars"></i>
                    Aprende. Pratica. Preserva.
                </span>

                <h1 class="display-4 fw-bold mb-4">
                    Descobre a riqueza das
                    <span style="color: #168a55;">
                        línguas nacionais de Angola.
                    </span>
                </h1>

                <p class="lead text-secondary mb-4">
                    Aprende novas palavras, expressões e frases.
                    Conhece melhor a nossa cultura através das
                    línguas que fazem parte da nossa identidade.
                </p>

                <div class="d-flex flex-wrap gap-3">

                    <a href="{{ route('idiomas.index') }}"
                       class="btn btn-primary-custom">
                        Explorar idiomas
                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="{{ route('cursos.index') }}"
                       class="btn btn-outline-custom">
                        Ver cursos
                    </a>

                </div>

                <div class="mt-4 text-secondary small">
                    <i class="bi bi-check-circle-fill text-success"></i>
                    Acesso público para conhecer a plataforma.
                </div>

            </div>


            <div class="col-lg-6">
                <div class="rounded-4 p-4 p-md-5 text-center"
                     style="background: linear-gradient(135deg, #168a55, #0d6039);">

                    <i class="bi bi-globe-africa text-white"
                       style="font-size: 100px;"></i>

                    <h2 class="text-white fw-bold mt-4">
                        A nossa língua,
                        a nossa identidade.
                    </h2>

                    <p class="text-white-50 mb-0">
                        Aprende hoje uma palavra.
                        Preserva amanhã uma cultura.
                    </p>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- SECÇÃO DOS IDIOMAS -->
<section class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Explora os nossos idiomas</h2>

            <p class="text-secondary">
                Descobre as línguas nacionais disponíveis na plataforma.
            </p>
        </div>

        <div class="row g-4">

            @forelse($idiomas as $idioma)

                <div class="col-12 col-sm-6 col-lg-4">

                    <div class="card language-card">

                        @if($idioma->imagem)
                            <img src="{{ asset('storage/' . $idioma->imagem) }}"
                                 class="language-image"
                                 alt="{{ $idioma->nome }}">
                        @else
                            <div class="image-placeholder">
                                <i class="bi bi-translate"></i>
                            </div>
                        @endif

                        <div class="card-body p-4">

                            <h5 class="fw-bold">
                                {{ $idioma->nome }}
                            </h5>

                            <p class="text-secondary">
                                {{ $idioma->descricao ?: 'Descobre e aprende este idioma nacional.' }}
                            </p>

                            <a href="{{ route('cursos.index', ['idioma' => $idioma->id]) }}"
                               class="btn btn-outline-custom btn-sm">
                                Ver cursos
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>
                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-light text-center border">
                        Ainda não existem idiomas disponíveis.
                    </div>
                </div>

            @endforelse

        </div>
    </div>
</section>


<!-- SECÇÃO DOS CURSOS -->
<section class="section-padding" style="background: #f5f8f5;">
    <div class="container">

        <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-3 mb-5">

            <div>
                <h2 class="section-title">Cursos em destaque</h2>

                <p class="text-secondary mb-0">
                    Começa a aprender ao teu próprio ritmo.
                </p>
            </div>

            <a href="{{ route('cursos.index') }}"
               class="btn btn-outline-custom">
                Todos os cursos
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>


        <div class="row g-4">

            @forelse($cursos as $curso)

                <div class="col-12 col-sm-6 col-lg-4">

                    <div class="card course-card">

                        <div class="image-placeholder">
                            <i class="bi bi-book-half"></i>
                        </div>

                        <div class="card-body p-4">

                            <span class="badge mb-3"
                                  style="background: #d9f1e2; color: #168a55;">
                                {{ $curso->idioma->nome ?? 'Idioma' }}
                            </span>

                            <h5 class="fw-bold">
                                {{ $curso->titulo }}
                            </h5>

                            <p class="text-secondary">
                                {{ $curso->descricao ?: 'Começa a aprender este idioma através de lições práticas.' }}
                            </p>

                            <div class="small text-secondary mb-3">
                                <i class="bi bi-translate"></i>
                                Idioma de apoio:
                                {{ $curso->idiomaBase->nome ?? 'Não definido' }}
                            </div>

                            <a href="{{ route('cursos.show', $curso->id) }}"
                               class="btn btn-primary-custom w-100">
                                Consultar curso
                            </a>

                        </div>
                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-light text-center border">
                        Ainda não existem cursos publicados.
                    </div>
                </div>

            @endforelse

        </div>

    </div>
</section>


<!-- CHAMADA FINAL -->
<section class="section-padding">
    <div class="container">

        <div class="rounded-4 p-4 p-md-5 text-center"
             style="background: #e8f5ec;">

            <h2 class="section-title mb-3">
                A tua aprendizagem começa aqui!
            </h2>

            <p class="text-secondary mb-4">
                Explora os cursos e dá os primeiros passos
                na aprendizagem de uma língua nacional.
            </p>

            <a href="{{ route('cursos.index') }}"
               class="btn btn-primary-custom">
                Começar a aprender
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </div>
</section>

@endsection
