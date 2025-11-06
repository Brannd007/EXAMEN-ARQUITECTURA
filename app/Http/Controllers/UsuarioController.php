<?php

namespace App\Http\Controllers\Services\Usuarios\Controllers;

use App\Http\Controllers\Controller;
use App\Services\Usuarios\Services\ServicioUsuario;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UsuarioController extends Controller
{

    protected $usuarioService;

    public function __construct(ServicioUsuario $usuarioService)
    {
        $this->usuarioService = $usuarioService;
    }


    public function index()
    {
        
    }

    public function UsuarioCursos(Request $request)
    {
        $usuarioId = $request->user()->id;
        $matriculas = $this->matriculaService->ObtenerMatriculasPorUsuario($usuarioId);

        return Inertia::render('Usuarios/MisCursos', [
            'matriculas' => $matriculas,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
