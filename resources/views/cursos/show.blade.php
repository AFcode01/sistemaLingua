
@extends('layouts.app')

@section('title', $curso->titulo . ' | Aprende Línguas de Angola')

@section('content')

<!-- CABEÇALHO DO CURSO -->
<section class="py-5" style="background: #f2f8f3;">

    <div class="container">

        <div class="row align-items-center g-4">

            <div class="col-lg-8">

                <a href="{{ route('cursos.index') }}"
                   class="text-decoration-none text-success mb-4 d-inline-block">

                    <i class="bi bi-arrow-left"></i>
                    Voltar aos cursos

                </a>

                <div class="mb-3">

                    <span class="badge"
                          style="background: #d9f1e2; color: #168a55;">

                        {{ $curso->idioma->nome ?? 'Idioma' }}

                    </span>

                </div>

                <h1 class="display-5 fw-bold mb-3">
                    {{ $curso->titulo }}
                </h1>

                <p class="lead text-secondary">
                    {{ $curso->descricao ?: 'Aprende este idioma através de lições organizadas e exercícios práticos.' }}
                </p>

                <div class="d-flex flex-wrap gap-3 text-secondary mb-4">

                    <span>
                        <i class="bi bi-translate text-success"></i>

                        Idioma:
                        {{ $curso->idioma->nome ?? 'Não definido' }}
                    </span>

                    <span>
                        <i class="bi bi-chat-square-text text-success"></i>

                        Idioma de apoio:
                        {{ $curso->idiomaBase->nome ?? 'Não definido' }}
                    </span>

                </div>

                <a href="{{ route('cursos.comecar', $curso->id) }}"
                   class="btn btn-primary-custom">

                    <i class="bi bi-play-circle"></i>
                    Começar a aprender

                </a>

            </div>


            <div class="col-lg-4 text-center">

                <div class="rounded-4 p-5"
                     style="background: linear-gradient(135deg, #168a55, #0d6039);">

                    <i class="bi bi-mortarboard text-white"
                       style="font-size: 100px;"></i>

                    <h4 class="text-white fw-bold mt-3">
                        Aprende ao teu ritmo
                    </h4>

                    <p class="text-white-50 mb-0">
                        Um passo de cada vez.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- MÓDULOS E LIÇÕES -->
<section class="section-padding">

    <div class="container">

        <div class="mb-5">

            <h2 class="section-title">
                Conteúdo do curso
            </h2>

            <p class="text-secondary">
                Explora os módulos e as lições que compõem este curso.
            </p>

        </div>


        @forelse($curso->modulos as $modulo)

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white border-0 p-4">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-3 d-flex align-items-center
                                    justify-content-center"
                             style="width: 50px; height: 50px;
                                    background: #e8f5ec;">

                            <i class="bi bi-collection text-success fs-4"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">
                                {{ $modulo->nome }}
                            </h5>

                            <p class="text-secondary small mb-0">
                                {{ $modulo->descricao }}
                            </p>

                        </div>

                    </div>

                </div>


                <div class="card-body px-4 pt-0 pb-4">

                    @forelse($modulo->licoes as $licao)

                        <div class="d-flex align-items-center
                                    justify-content-between
                                    border-top py-3 gap-3">

                            <div class="d-flex align-items-center gap-3">

                                <div class="rounded-circle d-flex
                                            align-items-center justify-content-center"
                                     style="width: 40px; height: 40px;
                                            background: #f1f5f2;">

                                    <i class="bi bi-play-circle text-success"></i>

                                </div>

                                <div>

                                    <h6 class="fw-semibold mb-1">
                                        {{ $licao->titulo }}
                                    </h6>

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

                        <p class="text-secondary mb-0">
                            Este módulo ainda não possui lições.
                        </p>

                    @endforelse

                </div>

            </div>

        @empty

            <div class="alert alert-light border text-center p-5">

                <i class="bi bi-journal-x fs-1 text-secondary"></i>

                <h5 class="mt-3">
                    Ainda não existem módulos
                </h5>

                <p class="text-secondary mb-0">
                    Os conteúdos deste curso serão disponibilizados em breve.
                </p>

            </div>

        @endforelse


        <div class="text-center mt-5">

            <a href="{{ route('cursos.comecar', $curso->id) }}"
               class="btn btn-primary-custom btn-lg">

                <i class="bi bi-play-circle"></i>
                Começar este curso

            </a>

        </div>

    </div>

</section>

@endsection
