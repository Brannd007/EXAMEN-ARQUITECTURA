<?php

namespace App\Services\Matriculas\Services\Repositories\Interfaces;

interface MatriculaRepoInterface
{
    public function MatriculasPorUsuario($usuarioId);

    public function CrearMatricula(array $data);

    public function ActualizarMatricula($id, array $data);

    public function ObtenerMatricula($id);

    public function DestruirMatricula($id);

    public function ObtenerMatriculas();

}
