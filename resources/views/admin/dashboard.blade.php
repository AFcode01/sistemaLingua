
@extends('layouts.app')

@section('title', 'Painel Administrativo')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Painel Administrativo</h2>

        <p class="text-muted">
            Bem-vindo, {{ auth()->user()->name }}.
            Aqui podes gerir a plataforma de aprendizagem.
        </p>
    </div>

    {{-- Estatísticas --}}
    <div class="row g-3 mb-5">

        @php
            $cartoes = [
                ['titulo' => 'Idiomas', 'valor' => $estatisticas['idiomas'], 'icone' => 'bi-translate'],
                ['titulo' => 'Cursos', 'valor' => $estatisticas['cursos'], 'icone' => 'bi-journal-bookmark'],
                ['titulo' => 'Módulos', 'valor' => $estatisticas['modulos'], 'icone' => 'bi-collection'],
                ['titulo' => 'Lições', 'valor' => $estatisticas['licoes'], 'icone' => 'bi-book'],
                ['titulo' => 'Conteúdos', 'valor' => $estatisticas['conteudos'], 'icone' => 'bi-card-text'],
                ['titulo' => 'Exercícios', 'valor' => $estatisticas['exercicios'], 'icone' => 'bi-controller'],
                ['titulo' => 'Perguntas', 'valor' => $estatisticas['perguntas'], 'icone' => 'bi-question-circle'],
            ];
        @endphp

        @foreach($cartoes as $cartao)
            <div class="col-6 col-md-4 col-xl-3">

                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-1">
                                    {{ $cartao['titulo'] }}
                                </p>

                                <h3 class="fw-bold mb-0">
                                    {{ $cartao['valor'] }}
                                </h3>
                            </div>

                            <i class="bi {{ $cartao['icone'] }} fs-2 text-success"></i>

                        </div>

                    </div>
                </div>

            </div>
        @endforeach

    </div>

    {{-- Menu de gestão --}}
    <h4 class="fw-bold mb-3">Gestão da plataforma</h4>

    <div class="row g-3 mb-5">

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-translate fs-2 text-success"></i>
                    <h5 class="mt-3">Idiomas</h5>
                    <p class="text-muted">
                        Cadastrar e gerir os idiomas disponíveis.
                    </p>
                    <a href="{{ route('admin.idiomas.index') }}"
                       class="btn btn-success">
                        Gerir idiomas
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-journal-bookmark fs-2 text-success"></i>
                    <h5 class="mt-3">Cursos</h5>
                    <p class="text-muted">
                        Criar e organizar os cursos de aprendizagem.
                    </p>
                    <a href="{{ route('admin.cursos.index') }}"
                       class="btn btn-success">
                        Gerir cursos
                    </a>
                </div>
            </div>
        </div>
<!-- 
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-collection fs-2 text-success"></i>
                    <h5 class="mt-3">Módulos e lições</h5>
                    <p class="text-muted">
                        Organizar os módulos e as lições dos cursos.
                    </p>
                    <span class="badge text-bg-secondary">Em preparação</span>
                </div>
            </div>
        </div> -->



        <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <i class="bi bi-collection fs-2 text-success"></i>
                <h5 class="mt-3">Módulos</h5>
                <p class="text-muted">Organiza os módulos dos cursos.</p>
                <a href="{{ route('admin.modulos.index') }}"
                class="btn btn-success">Gerir módulos</a>
            </div>
        </div>
        </div>


        

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-card-text fs-2 text-success"></i>
                    <h5 class="mt-3">Conteúdos</h5>
                    <p class="text-muted">
                        Gerir letras, palavras, números e expressões.
                    </p>
                    <span class="badge text-bg-secondary">Em preparação</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-volume-up fs-2 text-success"></i>
                    <h5 class="mt-3">Áudios</h5>
                    <p class="text-muted">
                        Adicionar gravações de pronúncia.
                    </p>
                    <span class="badge text-bg-secondary">Em preparação</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-controller fs-2 text-success"></i>
                    <h5 class="mt-3">Exercícios</h5>
                    <p class="text-muted">
                        Criar perguntas e opções de resposta.
                    </p>
                    <span class="badge text-bg-secondary">Em preparação</span>
                </div>
            </div>
        </div>

    </div>

    {{-- Cursos recentes --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Cursos recentes</h5>
        </div>

        <div class="card-body">

            @forelse($cursosRecentes as $curso)

                <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                    <div>
                        <h6 class="mb-1">{{ $curso->titulo }}</h6>

                        <small class="text-muted">
                            {{ $curso->idioma->nome }}
                            · Base: {{ $curso->idiomaBase->nome }}
                        </small>
                    </div>

                    <span class="badge {{ $curso->ativo ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ $curso->ativo ? 'Ativo' : 'Inativo' }}
                    </span>

                </div>

            @empty

                <p class="text-muted mb-0">
                    Ainda não existem cursos cadastrados.
                </p>

            @endforelse

        </div>

    </div>

    {{-- Idiomas --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Idiomas cadastrados</h5>
        </div>

        <div class="card-body">

            @forelse($idiomas as $idioma)

                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $idioma->nome }}</span>

                    <span class="badge {{ $idioma->ativo ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ $idioma->ativo ? 'Ativo' : 'Inativo' }}
                    </span>
                </div>

            @empty

                <p class="text-muted mb-0">
                    Ainda não existem idiomas cadastrados.
                </p>

            @endforelse

        </div>

    </div>

</div>

@endsection

