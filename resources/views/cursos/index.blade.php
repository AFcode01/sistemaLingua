
@extends('layouts.app')

@section('title', 'Cursos | Aprende Línguas de Angola')

@section('content')

<!-- CABEÇALHO -->
<section class="py-5" style="background: #f2f8f3;">
    <div class="container text-center">

        <span class="badge rounded-pill px-3 py-2 mb-3"
              style="background: #d9f1e2; color: #168a55;">
            <i class="bi bi-book"></i>
            Área de aprendizagem
        </span>

        <h1 class="display-5 fw-bold">
            Descobre os nossos cursos
        </h1>

        <p class="lead text-secondary">
            Escolhe um curso e começa a aprender uma língua nacional.
        </p>

    </div>
</section>


<!-- CONTEÚDO -->
<section class="section-padding">
    <div class="container">

        <!-- FILTRO -->
        <div class="card border-0 shadow-sm rounded-4 mb-5">

            <div class="card-body p-4">

                <form method="GET" action="{{ route('cursos.index') }}">

                    <div class="row g-3 align-items-end">

                        <div class="col-12 col-md-8">

                            <label for="idioma" class="form-label fw-semibold">
                                Filtrar por idioma
                            </label>

                            <select name="idioma" id="idioma"
                                    class="form-select form-select-lg">

                                <option value="">
                                    Todos os idiomas
                                </option>

                                @foreach($idiomas as $idioma)

                                    <option value="{{ $idioma->id }}"
                                        {{ request('idioma') == $idioma->id ? 'selected' : '' }}>

                                        {{ $idioma->nome }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-12 col-md-4">

                            <button type="submit"
                                    class="btn btn-primary-custom w-100">

                                <i class="bi bi-search"></i>
                                Filtrar cursos

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        <!-- RESULTADOS -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4 class="fw-bold mb-0">
                Cursos disponíveis
            </h4>

            <span class="text-secondary small">
                {{ $cursos->total() }} curso(s)
            </span>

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
                                {{ $curso->descricao ?: 'Aprende este idioma através de conteúdos e atividades práticas.' }}
                            </p>

                            <div class="small text-secondary mb-3">

                                <i class="bi bi-translate"></i>

                                Idioma de apoio:

                                {{ $curso->idiomaBase->nome ?? 'Não definido' }}

                            </div>

                            <a href="{{ route('cursos.show', $curso->id) }}"
                               class="btn btn-primary-custom w-100">

                                Consultar curso
                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-light border text-center p-5">

                        <i class="bi bi-search fs-1 text-secondary"></i>

                        <h5 class="mt-3">
                            Nenhum curso encontrado
                        </h5>

                        <p class="text-secondary">
                            Não existem cursos disponíveis para este filtro.
                        </p>

                        <a href="{{ route('cursos.index') }}"
                           class="btn btn-outline-custom">

                            Ver todos os cursos

                        </a>

                    </div>

                </div>

            @endforelse

        </div>


        <!-- PAGINAÇÃO -->
        <div class="mt-5 d-flex justify-content-center">

            {{ $cursos->links() }}

        </div>

    </div>
</section>

@endsection
