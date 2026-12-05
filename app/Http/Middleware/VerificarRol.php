<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si el usuario inició sesión
        if (!session()->has('id_usuario')) {
            return redirect('/login');
        }

        // Verificar si tiene permiso para entrar al panel
        if (
            session('rol') != 'administrador' &&
            session('rol') != 'empleado'
        ) {
            return redirect('/');
        }

        // Si cumple las condiciones, permite continuar
        return $next($request);
    }
}
