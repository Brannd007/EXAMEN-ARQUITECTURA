<?php

namespace App\Repositories;

use App\Interfaces\MatriculaRepoInterface;
use App\Models\Matricula;

class MatriculaRepository implements MatriculaRepoInterface
{
    public function ObtenerMatriculas()
    {
        return Matricula::all();
    }

    public function ObtenerMatricula($id)
    {
        return Matricula::where('id', $id)->findOrFail();
    }

    public function MatriculasPorUsuario($usuarioId)
    {
        return Matricula::where('usuario_id', $usuarioId)->get();
    }

    public function ActualizarMatricula($id, array $data)
    {
        $curso = Matricula::findOrFail($id);
        $curso->update($data);
        return $curso;
    }

    public function CrearMatricula(array $data)
    {
        return Matricula::create($data);
    }

    public function DestruirMatricula($id)
    {
        $curso = Matricula::findOrFail($id);
        $curso->delete();
        return $curso;
    }

}
