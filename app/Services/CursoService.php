<?php

namespace App\Services\Cursos\Services;

use App\Services\Cursos\Repositories\Interfaces\CursoRepoInterface;

class ServicioCurso
{
    protected $cursoRepository;

    public function __construct(CursoRepoInterface $cursoRepository)
    {
        $this->cursoRepository = $cursoRepository;
    }

    public function MostrarCursos()
    {
        return $this->cursoRepository->ObtenerCursos();
    }

    public function MostrarCurso($id)
    {
        return $this->cursoRepository->ObtenerCurso($id);
    }

    public function MostrarCursosPaginados(?string $search = null, int $perPage = 12)
    {
        return $this->cursoRepository->ObtenerCursosPaginados($search, $perPage);
    }

    public function BuscarCursoPorTitulo($titulo)
    {
        return $this->cursoRepository->ObtenerTituloCurso($titulo);
    }

    public function MostrarModulosDeCurso($cursoId)
    {
        return $this->cursoRepository->ObtenerModulosCurso($cursoId);
    }

    public function CrearNuevoCurso(array $data)
    {
        $curso = [
            'Titulo' => $data['Titulo'],
            'Descripcion' => $data['Descripcion'],
            'Instructor_id' => $data['Instructor_id'],
            'Duracion' => $data['Duracion'],
            'Estado' => 'Activo',
            'Fecha_creacion' => now(),
        ];

        return $this->cursoRepository->CrearCurso($curso);
    }

    public function ActualizarCurso($id, array $data)
    {
        $curso = [
            'Titulo' => $data['Titulo'],
            'Descripcion' => $data['Descripcion'],
            // 'Instructor_id' => $data['Instructor_id'],
            'Duracion' => $data['Duracion'],
            'Estado' => $data['Estado'] ?? 'Activo',
            // 'Fecha_creacion' => $data['Fecha_creacion'] ?? now(),
        ];

        return $this->cursoRepository->ActualizarCurso($id, $curso);
    }

    public function EliminarCurso($id)
    {
        return $this->cursoRepository->DestruirCurso($id);
    }

}
