<?php

namespace App\Http\Controllers\Services\Matriculas\Controllers;

use App\Http\Controllers\Controller;
use App\Services\Matriculas\Services\ServicioMatricula;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MatriculaController extends Controller
{

    protected $matriculaService;

    public function __construct(ServicioMatricula $matriculaService)
    {
        $this->matriculaService = $matriculaService;
    }


    public function index(Request $request)
    {
        $usuarioId = $request->user()->id;
        $matriculas = $this->matriculaService->ObtenerMatriculasPorUsuario($usuarioId);

        return Inertia::render('Matriculas/Index', [
            'matriculas' => $matriculas,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Matriculas/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'Curso_id' => 'required|integer|exists:cursos,id',
            'Usuario_id' => 'nullable|integer',
        ]);

        // Si no viene usuario_id, se toma del usuario logueado
        $data['Usuario_id'] = $data['Usuario_id'] ?? $request->user()->id;
        $data['Estado'] = 'Activo';
        $data['Progreso'] = 0;


        $this->matriculaService->InscribirUsuario($data);

        return redirect()->route('matriculas.index')->with('success', 'Inscripción realizada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $matricula = $this->matriculaService->MostrarMatricula($id);

        return Inertia::render('Matriculas/Show', [
            'matricula' => $matricula,
        ]);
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
        $data = $request->validate([
            'Curso_id' => 'required|integer|exists:cursos,id',
            'Progreso' => 'required|integer|min:0|max:100',
            'Estado' => 'required|in:Inscrito,En progreso,Completado,Cancelado',
        ]);

        $this->matriculaService->ActualizarMatricula($id, $data);

        return redirect()->route('matriculas.show', $id)->with('success', 'Matrícula actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->matriculaService->EliminarMatricula($id);

        return redirect()->route('matriculas.index')->with('success', 'Matrícula eliminada exitosamente');
    }
}
