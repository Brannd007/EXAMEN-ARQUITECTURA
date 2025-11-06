<?php

namespace App\Interfaces;

interface UsuarioInterface {

    public function ObtenerUsuarios();

    public function ObtenerCursos();

    public function ObtenerUsuario($id);

    public function ObtenerInstructor($id);

    public function ObtenerEmail($email);

    public function CrearUsuario(array $data);

    public function ActualizarUsuario($id, array $data);

    public function EliminarUsuario($id);

}
