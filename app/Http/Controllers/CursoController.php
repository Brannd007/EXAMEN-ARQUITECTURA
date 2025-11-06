<?php

namespace App\Http\Controllers\Services\Cursos\Controllers;

use App\Http\Controllers\Controller;
use App\Services\Cursos\Services\ServicioCurso;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CursoController extends Controller
{
    protected $cursoService;

    public function __construct(ServicioCurso $cursoService)
    {
        $this->cursoService = $cursoService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cursos = $this->cursoService->MostrarCursosPaginados(
            $request->input('search'),12);

        return Inertia::render('Cursos/Index', [
            'cursos' => $cursos->items(),
            'pagination' => [
                'total' => $cursos->total(),
                'per_page' => $cursos->perPage(),
                'current_page' => $cursos->currentPage(),
                'last_page' => $cursos->lastPage(),
            ],
            'filters' => [
                'search' => $request->input('search', '')
            ],
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Cursos/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $curso = $request->validate([
            'Titulo' => 'required|string|max:255',
            'Descripcion' => 'required|string',
            'Instructor_id' => 'required|integer|exists:instructores,id',
            'Duracion' => 'required|string|max:100',
            'Estado' => 'nullable|in:Activo,Inactivo',
            'Fecha_creacion' => 'nullable|date',
        ]);

        $nuevocurso = $this ->cursoService->CrearNuevoCurso($curso);

        return redirect()->route('cursos.show', $nuevocurso)->with('success', 'Curso creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $curso = $this->cursoService->MostrarCurso($id);

        return Inertia::render('Cursos/Show', [
            'curso' => $curso,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $curso = $request->validate([
            'Titulo' => 'required|string|max:255',
            'Descripcion' => 'required|string',
            'Instructor_id' => 'required|integer|exists:instructores,id',
            'Duracion' => 'required|string|max:100',
            'Estado' => 'nullable|in:Activo,Inactivo',
            'Fecha_creacion' => 'nullable|date',
        ]);

        $this->cursoService->ActualizarCurso($id, $curso);

        return redirect()->route('cursos.show', $id)->with('success', 'Curso actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $curso = $this->cursoService->EliminarCurso($id);

        return redirect()->route('cursos.show', $curso)->with('success', 'Curso eliminado exitosamente');
    }
}
