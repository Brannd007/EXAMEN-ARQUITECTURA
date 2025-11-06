<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Services\Cursos\Controllers\CursoController;
use App\Http\Controllers\Services\Usuarios\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

//RUTAS PUBLICAS SIN AUTH-----------------------------------------------------
Route::redirect('/', '/login');

Route::inertia('/login', 'Auth/login')->name('login');
Route::inertia('/registro', 'Auth/registro')->name('registro');

// Acciones (POST)
Route::post('/login', [AuthController::class, 'Login'])->name('login.post');
Route::post('/registro', [AuthController::class, 'Registro'])->name('registro.post');
//---------------------------------------------------------------------------------------

//RUTAS PRIVADAS CON AUTH-----------------------------------------------------------------
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/dashboard', function () {return Inertia::render('Dashboard');})->name('Dashboard');

        //Logout
        Route::post('/logout', [AuthController::class, 'Logout'])->name('logout');

        //Modulo de Usuarios
        Route::prefix('usuarios')->group(function () {
            Route::get('/', [UsuarioController::class, 'index'])->name('usuarios.index');
            Route::get('/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
            Route::post('/', [UsuarioController::class, 'store'])->name('usuarios.store');
            Route::get('/{id}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
            Route::put('/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
            Route::delete('/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
        });

        //Moduo de Cursos
        Route::prefix('cursos')->group(function () {
            Route::get('/', [CursoController::class, 'index'])->name('cursos.index');
            Route::get('/crear', [CursoController::class, 'create'])->name('cursos.create');
            Route::post('/', [CursoController::class, 'store'])->name('cursos.store');
            Route::get('/{id}', [CursoController::class, 'show'])->name('cursos.show');
            Route::get('/{id}/editar', [CursoController::class, 'edit'])->name('cursos.edit');
            Route::put('/{id}', [CursoController::class, 'update'])->name('cursos.update');
            Route::delete('/{id}', [CursoController::class, 'destroy'])->name('cursos.destroy');

        });

        //Modulo de Matriculas
        Route::prefix('matriculas')->group(function () {
            Route::get('/', [MatriculaController::class, 'index'])->name('matriculas.index');
            Route::get('/crear', [MatriculaController::class, 'create'])->name('matriculas.create');
            Route::post('/', [MatriculaController::class, 'store'])->name('matriculas.store');
            Route::get('/{id}/editar', [MatriculaController::class, 'edit'])->name('matriculas.edit');
            Route::put('/{id}', [MatriculaController::class, 'update'])->name('matriculas.update');
            Route::delete('/{id}', [MatriculaController::class, 'destroy'])->name('matriculas.destroy');
        });

    });
//--------------------------------------------------------------------------------------
