<?php

namespace App\Services\Cursos\Repositories\Interfaces;

interface CursoRepoInterface
{
    public function ObtenerCursos();

    public function ObtenerCurso($id);

    public function ObtenerCursosPaginados(?string $search = null, int $perPage = 12);

    public function ObtenerTituloCurso($titulo);

    public function ObtenerModulosCurso($cursoId);

    public function CrearCurso(array $data);

    public function ActualizarCurso($id, array $data);

    public function DestruirCurso($id);

}
