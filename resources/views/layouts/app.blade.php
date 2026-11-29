


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Aprende Línguas de Angola')</title>

    <meta name="description" content="Aprende e preserva as línguas nacionais de Angola.">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #168a55;
            --primary-dark: #106b40;
            --secondary: #f5b942;
            --dark: #263b32;
            --light: #f5f8f5;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: var(--dark);
        }

        .navbar {
            background: #ffffff;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary) !important;
            font-size: 1.5rem;
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px 22px;
            font-weight: 600;
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: white;
        }

        .btn-outline-custom {
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 10px;
            padding: 9px 20px;
            font-weight: 600;
        }

        .btn-outline-custom:hover {
            background: var(--primary);
            color: white;
        }

        .section-padding {
            padding: 70px 0;
        }

        .section-title {
            font-weight: 800;
            color: var(--dark);
        }

        .course-card,
        .language-card {
            border: 1px solid #e8eee9;
            border-radius: 16px;
            overflow: hidden;
            transition: 0.25s;
            height: 100%;
        }

        .course-card:hover,
        .language-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .course-image,
        .language-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .image-placeholder {
            height: 190px;
            background: linear-gradient(135deg, #168a55, #a5d6b8);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 3rem;
        }

        footer {
            background: var(--dark);
            color: white;
        }

        footer a {
            color: #d7e8dd;
            text-decoration: none;
        }

        footer a:hover {
            color: white;
        }

        @media (max-width: 576px) {
            .section-padding {
                padding: 45px 0;
            }

            .navbar-brand {
                font-size: 1.25rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- MENU DE NAVEGAÇÃO -->
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm sticky-top">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-globe-africa"></i>
                Aprende Línguas
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuPrincipal"
                    aria-controls="menuPrincipal"
                    aria-expanded="false"
                    aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            Início
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('idiomas.index') }}">
                            Idiomas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cursos.index') }}">
                            Cursos
                        </a>
                    </li>

                    @auth
                        @if(auth()->user()->role === 'admin')

                            <li>
                                <a href="{{ route('admin.conteudos.index') }}"class="nav-link">
                                    <i class="bi bi-journal-text me-2"></i>
                                    Conteúdos linguísticos
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    Administração
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('aluno.dashboard') }}">
                                    Minha aprendizagem
                                </a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="btn btn-outline-custom btn-sm">
                                    Sair
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                Entrar
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('register') }}"
                               class="btn btn-primary-custom btn-sm">
                                Criar conta
                            </a>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>


    <!-- CONTEÚDO DAS PÁGINAS -->
    <main>
        @yield('content')
    </main>


    <!-- RODAPÉ -->
    <footer class="py-5 mt-5">
        <div class="container">

            <div class="row g-4">

                <div class="col-md-5">
                    <h4 class="fw-bold">
                        <i class="bi bi-globe-africa"></i>
                        Aprende Línguas
                    </h4>

                    <p class="text-white-50">
                        Uma plataforma dedicada à aprendizagem,
                        valorização e preservação das línguas
                        nacionais de Angola.
                    </p>
                </div>

                <div class="col-md-3">
                    <h6 class="fw-bold">Navegação</h6>

                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ route('home') }}">Início</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('idiomas.index') }}">Idiomas</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('cursos.index') }}">Cursos</a>
                        </li>
                    </ul>
                </div>

                <div class="col-md-4">
                    <h6 class="fw-bold">O nosso objetivo</h6>

                    <p class="text-white-50">
                        Aprender uma língua é também conhecer
                        a história e a cultura de um povo.
                    </p>
                </div>

            </div>

            <hr class="border-secondary">

            <div class="text-center text-white-50">
                &copy; {{ date('Y') }} Aprende Línguas de Angola.
                Todos os direitos reservados.
            </div>

        </div>
    </footer>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
