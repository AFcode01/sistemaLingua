
@extends('layouts.app')

@section('title', 'Área do Aluno | Aprende Línguas')

@section('content')

<!-- CABEÇALHO DO ALUNO -->
<section class="py-5" style="background: #f2f8f3;">

    <div class="container">

        <div class="row align-items-center g-3">

            <div class="col-md-8">

                <span class="badge rounded-pill px-3 py-2 mb-3"
                      style="background: #d9f1e2; color: #168a55;">
                    <i class="bi bi-mortarboard"></i>
                    Área de aprendizagem
                </span>

                <h1 class="fw-bold">
                    Olá, {{ auth()->user()->name }}!
                </h1>

                <p class="text-secondary lead mb-0">
                    Continua a tua jornada de aprendizagem.
                    Cada palavra nova é uma conquista!
                </p>

            </div>

            <div class="col-md-4 text-md-end">

                <div class="rounded-circle d-inline-flex
                            align-items-center justify-content-center"
                     style="width: 90px; height: 90px;
                            background: #168a55;">

                    <i class="bi bi-person-fill text-white"
                       style="font-size: 45px;"></i>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="section-padding">

    <div class="container">

        <!-- MENSAGEM DE SUCESSO -->
        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show"
                 role="alert">

                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Fechar"></button>

            </div>

        @endif


        <!-- CURSO ESCOLHIDO -->
        <div class="mb-5">

            <h3 class="section-title mb-2">
                O teu curso
            </h3>

            <p class="text-secondary">
                Aqui encontras o curso que escolheste começar.
            </p>


            @if($curso)

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    <div class="row g-0">

                        <div class="col-md-4">

                            <div class="h-100 d-flex align-items-center
                                        justify-content-center p-4"
                                 style="min-height: 220px;
                                        background: linear-gradient(135deg, #168a55, #0d6039);">

                                <i class="bi bi-book-half text-white"
                                   style="font-size: 90px;"></i>

                            </div>

                        </div>


                        <div class="col-md-8">

                            <div class="card-body p-4">

                                <span class="badge mb-3"
                                      style="background: #d9f1e2; color: #168a55;">

                                    {{ $curso->idioma->nome ?? 'Idioma' }}

                                </span>

                                <h4 class="fw-bold">
                                    {{ $curso->titulo }}
                                </h4>

                                <p class="text-secondary">
                                    {{ $curso->descricao ?: 'Prepara-te para aprender novas palavras e expressões.' }}
                                </p>

                                <div class="small text-secondary mb-3">

                                    <i class="bi bi-collection"></i>

                                    {{ $curso->modulos->count() }} módulo(s)

                                </div>

                                <a href="{{ route('cursos.show', $curso->id) }}"
                                   class="btn btn-primary-custom">

                                    Consultar curso
                                    <i class="bi bi-arrow-right"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @else

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body text-center p-5">

                        <i class="bi bi-book fs-1 text-success"></i>

                        <h5 class="fw-bold mt-3">
                            Ainda não escolheste um curso
                        </h5>

                        <p class="text-secondary">
                            Explora os cursos disponíveis e escolhe
                            aquele que pretendes aprender.
                        </p>

                        <a href="{{ route('cursos.index') }}"
                           class="btn btn-primary-custom">

                            Explorar cursos

                        </a>

                    </div>

                </div>

            @endif

        </div>


        <!-- MÓDULOS DO CURSO -->
        @if($curso)

            <div class="mb-5">

                <h3 class="section-title mb-2">
                    Módulos e lições
                </h3>

                <p class="text-secondary">
                    Consulta a organização do teu curso.
                </p>


                @forelse($curso->modulos as $modulo)

                    <div class="card border-0 shadow-sm rounded-4 mb-3">

                        <div class="card-body p-4">

                            <div class="d-flex align-items-center gap-3 mb-3">

                                <div class="rounded-3 d-flex
                                            align-items-center justify-content-center"
                                     style="width: 48px; height: 48px;
                                            background: #e8f5ec;">

                                    <i class="bi bi-collection text-success fs-4"></i>

                                </div>

                                <div>

                                    <h5 class="fw-bold mb-1">
                                        {{ $modulo->nome }}
                                    </h5>

                                    <small class="text-secondary">
                                        {{ $modulo->licoes->count() }} lição(ões)
                                    </small>

                                </div>

                            </div>


                            @forelse($modulo->licoes as $licao)

                                <div class="d-flex justify-content-between
                                            align-items-center border-top py-3 gap-3">

                                    <div class="d-flex align-items-center gap-3">

                                        <i class="bi bi-play-circle text-success fs-5"></i>

                                        <div>

                                            <div class="fw-semibold">
                                                {{ $licao->titulo }}
                                            </div>

                                            <small class="text-secondary">
                                                {{ $licao->descricao ?: 'Lição de aprendizagem' }}
                                            </small>

                                        </div>

                                    </div>

                                    <span class="badge bg-light text-secondary">
                                        {{ $licao->xp_recompensa }} XP
                                    </span>

                                </div>

                            @empty

                                <p class="text-secondary mb-0 border-top pt-3">
                                    Este módulo ainda não possui lições.
                                </p>

                            @endforelse

                        </div>

                    </div>

                @empty

                    <div class="alert alert-light border">
                        Este curso ainda não possui módulos disponíveis.
                    </div>

                @endforelse

            </div>

        @endif


        <!-- OUTROS CURSOS -->
        <div>

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3 mb-4">

                <div>

                    <h3 class="section-title mb-1">
                        Descobre outros cursos
                    </h3>

                    <p class="text-secondary mb-0">
                        Continua a explorar as línguas nacionais.
                    </p>

                </div>

                <a href="{{ route('cursos.index') }}"
                   class="btn btn-outline-custom btn-sm">

                    Ver todos

                </a>

            </div>


            <div class="row g-4">

                @forelse($cursos as $outroCurso)

                    <div class="col-12 col-sm-6 col-lg-4">

                        <div class="card course-card">

                            <div class="image-placeholder">
                                <i class="bi bi-book-half"></i>
                            </div>

                            <div class="card-body p-4">

                                <span class="badge mb-3"
                                      style="background: #d9f1e2; color: #168a55;">

                                    {{ $outroCurso->idioma->nome ?? 'Idioma' }}

                                </span>

                                <h5 class="fw-bold">
                                    {{ $outroCurso->titulo }}
                                </h5>

                                <p class="text-secondary">
                                    {{ $outroCurso->descricao ?: 'Descobre este curso e aprende novas expressões.' }}
                                </p>

                                <a href="{{ route('cursos.show', $outroCurso->id) }}"
                                   class="btn btn-outline-custom w-100">

                                    Consultar curso

                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="alert alert-light border text-center">
                            Ainda não existem outros cursos disponíveis.
                        </div>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</section>

@endsection
