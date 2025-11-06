<?php

namespace App\Http\Controllers;

use App\Services\UsuarioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AuthController extends Controller
{
    protected $usuarioService;

    public function __construct(UsuarioService $usuarioService)
    {
        $this->usuarioService = $usuarioService;

    }

    public function Registro(Request $request)
    {
        // dd($request->all());

        $usuario = $request->validate([
            'Nombre' => 'required|string|max:255',
            'Email' => 'required|email|unique:usuarios,Email',
            'Password' => 'required|string|min:8',
            'Rol' => 'nullable|in:Alumno,Profesor,Administrador',
            'Estado' => 'nullable|in:Activo,Inactivo',
            'Fecha_registro' => 'nullable|date',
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

        // Obtener usuario por email usando el servicio (Repository)
        try {
            $user = $this->usuarioService->ObtenerUsuarioEmail($credenciales['Email']);
        } catch (\Throwable $e) {
            return back()->withErrors(['Email' => 'Credenciales inválidas.'])->withInput();
        }

        // Verificar contraseña (Hash::check contra la columna Password)
        if ($user && Hash::check($credenciales['Password'], $user->Password)) {
            Auth::login($user);
            $request->session()->regenerate();

            if ($request->header('X-Inertia')) {
                return Inertia::location(route('home'));
            }

            return redirect()->intended(route('home'));
        }

        return back()->withErrors(['Email' => 'Credenciales inválidas.'])->withInput();
    }


    public function Logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('Auth/login')->with('success', 'Sesión cerrada exitosamente');
    }


}
