<?php

namespace App\Services\Usuarios\Services;

use App\Interfaces\UsuarioInterface;
use Illuminate\Support\Facades\Hash;

class UsuarioService
{
    protected $usuarioRepository;

    public function __construct(UsuarioInterface $usuarioRepository)
    {
        $this->usuarioRepository = $usuarioRepository;
    }


    public function RegistrarUsuario($data)
    {
        $usuario = [
            'Nombre' => $data['Nombre'],
            'Email' => $data['Email'],
            'Password' => Hash::make($data['Password']),
            'Rol' => $data['Rol'] ?? 'Alumno',
            'Estado' => 'Activo',
            'Fecha_registro' => now(),
        ];

        return $this->usuarioRepository->CrearUsuario($usuario);
    }

    public function ObtenerUsuarioEmail($email)
    {
        return $this->usuarioRepository->ObtenerEmail($email);
    }

    // Public function AuntenticarUsuario($email, $password)
    // {
    //     $usuario = $this->usuarioRepository->ObtenerEmail($email);

    //     if (!$usuario || !Hash::check($password, $usuario->Password)) {

    //         throw new \Exception('Credenciales inválidas');
    //     }
    //     return $usuario;
    // }

}
