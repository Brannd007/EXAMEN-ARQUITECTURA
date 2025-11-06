<?php

namespace App\Services\Usuarios\Repositories;

use App\Interfaces\UsuarioInterface;
use App\Models\Services\Cursos\Models\Curso;
use App\Models\Services\Usuarios\Models\Usuario;

class UsuarioRepository implements UsuarioInterface
{
    public function ObtenerUsuarios()
    {
        return Usuario::all();
    }

    public function ObtenerCursos()
    {
        return Curso::all();
    }

    public function ObtenerUsuario($id)
    {
        return Usuario::where('id', $id)->findOrFail();
    }

    public function ObtenerInstructor($id)
    {
        return Usuario::where('id', $id)->where('Rol', 'Instructor')->firstOrFail();
    }

    public function ObtenerEmail($email)
    {
        return Usuario::where('Email', $email)->findOrFail();
    }


    public function CrearUsuario(array $data)
    {
        return Usuario::create($data);
    }

    public function ActualizarUsuario($id, array $data)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->update($data);
        return $usuario;
    }

    public function EliminarUsuario($id)
    {
        $usuario = Usuario::findOrFail($id);

        $usuario->delete();

        return $usuario;
    }
}
