<?php

namespace App\Services\Matriculas\Services;

use App\Services\Matriculas\Services\Repositories\Interfaces\MatriculaRepoInterface;

class ServicioMatricula
{
    protected $matriculaRepository;

    public function __construct(MatriculaRepoInterface $matriculaRepository)
    {
        $this->matriculaRepository = $matriculaRepository;
    }

    public function MostrarMatriculas()
    {
        return $this->matriculaRepository->ObtenerMatriculas();
    }

    public function InscribirUsuario(array $data)
    {
        $matricula = [
            'Usuario_id' => $data['usuario_id'],
            'Curso_id' => $data['curso_id'],
            'Fecha_inscripcion' => now(),
            'Progreso' => 0,
            'Estado' => 'Inscrito',
        ];

        return $this->matriculaRepository->CrearMatricula($matricula);
    }

    public function ActualizarMatricula($id, array $data)
    {
        $matricula = [
            // 'Usuario_id' => $data['usuario_id'],
            'Curso_id' => $data['curso_id'],
            // 'Fecha_inscripcion' => $data['fecha_inscripcion'],
            'Progreso' => $data['Progreso'],
            'Estado' => $data['Estado'],
        ];

        return $this->matriculaRepository->ActualizarMatricula($id, $matricula);
    }

    public function ObtenerMatriculasPorUsuario($usuarioId)
    {
        return $this->matriculaRepository->MatriculasPorUsuario($usuarioId);
    }

    public function MostrarMatricula($id)
    {
        return $this->matriculaRepository->ObtenerMatricula($id);
    }

    public function EliminarMatricula($id)
    {
        return $this->matriculaRepository->DestruirMatricula($id);
    }
}
