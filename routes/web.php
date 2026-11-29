<?php

use Illuminate\Support\Facades\Route;

// Controllers públicos
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IdiomaController;
use App\Http\Controllers\CursoController;


// Controllers do aluno
use App\Http\Controllers\Aluno\DashboardController as AlunoDashboardController;

// Controllers do administrador

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\IdiomaController as AdminIdiomaController;
use App\Http\Controllers\Admin\CursoController as AdminCursoController;
use App\Http\Controllers\Admin\ModuloController as AdminModuloController;
use App\Http\Controllers\Admin\LicaoController as AdminLicaoController;
use App\Http\Controllers\Admin\ConteudoController;




/*
|--------------------------------------------------------------------------
| ROTAS PÚBLICAS
|--------------------------------------------------------------------------
| Qualquer visitante pode consultar estas páginas sem iniciar sessão.
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/idiomas', [IdiomaController::class, 'index'])
    ->name('idiomas.index');

Route::get('/cursos', [CursoController::class, 'index'])
    ->name('cursos.index');

// Rota para iniciar um curso (colocada antes da rota de detalhes)
Route::get('/cursos/{curso}/comecar', [CursoController::class, 'comecar'])
    ->middleware(['auth', 'role:aluno'])
    ->name('cursos.comecar');

Route::get('/cursos/{curso}', [CursoController::class, 'show'])
    ->name('cursos.show');


/*
|--------------------------------------------------------------------------
| ROTA PADRÃO DO JETSTREAM
|--------------------------------------------------------------------------
| Rota original de dashboard do Jetstream.
*/

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

});


/*
|--------------------------------------------------------------------------
| ROTAS DO ALUNO
|--------------------------------------------------------------------------
| Exigem autenticação e perfil de aluno.
*/

Route::middleware(['auth', 'role:aluno'])
    ->prefix('aluno')
    ->name('aluno.')
    ->group(function () {

        Route::get('/dashboard', [AlunoDashboardController::class, 'index'])
            ->name('dashboard');

        // Futuramente:
        // Consultar cursos iniciados
        // Realizar exercícios
        // Consultar progresso
        // Consultar conquistas
    });


/*
|--------------------------------------------------------------------------
| ROTAS DO ADMINISTRADOR
|--------------------------------------------------------------------------
| Exigem autenticação e perfil de administrador.
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        // Route::get('/dashboard', [DashboardController::class, 'index'])
        //     ->name('dashboard');

        Route::resource('idiomas', AdminIdiomaController::class);

        Route::resource('cursos', AdminCursoController::class);

        Route::resource('modulos', AdminModuloController::class);

        Route::resource('licoes', AdminLicaoController::class);

        Route::resource('conteudos', ConteudoController::class);

        

        // Futuramente:
        // Gerir idiomas
        // Gerir cursos
        // Gerir módulos
        // Gerir lições
        // Gerir conteúdos
        // Gerir traduções
        // Gerir áudios
        // Gerir exercícios
    });




    // Route::middleware(['auth', 'role:admin'])
    // ->prefix('admin')
    // ->name('admin.')
    // ->group(function () {

    //     Route::get('/dashboard', [DashboardController::class, 'index'])
    //         ->name('dashboard');

    //     Route::resource('idiomas', AdminIdiomaController::class);

    //     Route::resource('cursos', AdminCursoController::class);
    // });
