<?php

namespace App\Http\Controllers;

use App\Services\Usuarios\Services\ServicioUsuario;
use App\Services\Usuarios\Services\UsuarioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected $usuarioService;

    public function __construct(UsuarioService $usuarioService)
    {
        $this->usuarioService = $usuarioService;

    }

    public function Registro(Request $request)
    {
        $usuario = $request->validate([
            'Nombre' => 'required|string|max:255',
            'Email' => 'required|email|unique:usuarios,Email',
            'Password' => 'required|string|min:8|confirmed',
            'Rol' => 'nullable|in:Alumno,Instructor,Administrador',
            // 'Estado' => 'nullable|in:Activo,Inactivo',
            // 'Fecha_registro' => 'nullable|date',
        ]);

        $nuevousuario = $this->usuarioService->RegistrarUsuario($usuario);

        return redirect()->route('login', $nuevousuario)->with('success', 'Usuario registrado exitosamente');
    }


    public function Login(Request $request)
    {
        $credenciales = $request->validate([
            'Email' => 'required|email',
            'Password' => 'required|string|min:8',
        ]);

        if (Auth::attempt(['Email' => $credenciales['Email'], 'password' => $credenciales['Password']])) {
            $request->session()->regenerate();

            return redirect()->route('Dashboard')->with('success', 'Inicio de sesión exitoso');
        }

        return back()->withErrors(['Email' => 'Credenciales inválidas.']);
    }


    public function Logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('Auth/login')->with('success', 'Sesión cerrada exitosamente');
    }


}
