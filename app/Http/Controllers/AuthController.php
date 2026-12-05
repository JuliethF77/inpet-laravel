<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Mostrar el formulario de inicio de sesión
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    // Procesar el inicio de sesión
    public function iniciarSesion(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required'
        ]);

        $usuario = Usuario::where('correo', $request->correo)
            ->where('estado', 'A')
            ->first();

        if ($usuario && Hash::check($request->contrasena, $usuario->contrasena)) {

            session([
                'id_usuario' => $usuario->id_usuario,
                'nombre' => $usuario->nombre,
                'rol' => $usuario->rol
            ]);

            $request->session()->regenerate();

            if ($usuario->rol == 'administrador' || $usuario->rol == 'empleado') {
                return redirect('/panel');
            } else {
                return redirect('/');
            }
        }

        // Si los datos son incorrectos
        return back()->withErrors([
            'correo' => 'Correo o contraseña incorrectos.'
        ])->onlyInput('correo');
    }

    // Cerrar sesión
    public function cerrarSesion(Request $request)
    {
        // Eliminar todos los datos de la sesión
        $request->session()->invalidate();

        // Generar un nuevo token de seguridad
        $request->session()->regenerateToken();

        // Regresar al catálogo
        return redirect('/');
    }
}
