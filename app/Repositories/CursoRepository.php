<?php

namespace App\Services\Cursos\Repositories;

use App\Models\Services\Cursos\Models\Curso;
use App\Services\Cursos\Repositories\Interfaces\CursoRepoInterface;

class CursoRepository implements CursoRepoInterface
{
    public function ObtenerCursos()
    {
        return Curso::all();
    }

    public function ObtenerCurso($id)
    {
        return Curso::where('id', $id)->findOrFail();
    }

    public function ObtenerCursosPaginados(?string $search = null, int $perPage = 12)
    {
        $query = Curso::with(['instructor:id,Nombre']);

        if ($search) {
            $query->where('Titulo', 'like', "%{$search}%")
            ->orWhere('Descripcion', 'like', "%{$search}%");
        }

        return $query->orderBy('Fecha_creacion', 'desc')->paginate($perPage)->withQueryString();
    }

    public function ObtenerTituloCurso($titulo)
    {
        return Curso::where('Titulo', 'like', "%{$titulo}%")->get();
    }

    public function ObtenerModulosCurso($cursoId)
    {
        $curso = Curso::with('modulos')->findOrFail($cursoId);

        return $curso->modulos;
    }

    public function CrearCurso(array $data)
    {
        return Curso::create($data);
    }

    public function ActualizarCurso($id, array $data)
    {
        $curso = Curso::findOrFail($id);
        $curso->update($data);
        return $curso;
    }

    public function DestruirCurso($id)
    {
        $curso = Curso::findOrFail($id);

        $curso->delete();

        return $curso;
    }
}
