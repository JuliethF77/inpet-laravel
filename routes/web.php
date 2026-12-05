<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\EspecieController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\AuthController;

// Página principal
Route::get('/', [CatalogoController::class, 'index']);

// Inicio de sesión
Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [AuthController::class, 'iniciarSesion'])->name('login.procesar');

// Cerrar sesión
Route::post('/logout', [AuthController::class, 'cerrarSesion'])->name('logout');

// Rutas protegidas para administradores y empleados
Route::middleware(['rol'])->group(function () {

// Panel administrativo
Route::get('/panel', function () {
    return view('admin.panel');
});

    // Usuarios
    Route::get('/usuarios', [UsuarioController::class, 'index']);

    // Productos
    Route::get('/productos', [ProductoController::class, 'index']);
    Route::get('/productos/crear', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/productos/{id}/editar', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');

    // Proveedores
    Route::get('/proveedores', [ProveedorController::class, 'index']);

    // Categorías
    Route::get('/categorias', [CategoriaController::class, 'index']);

    // Especies
    Route::get('/especies', [EspecieController::class, 'index']);

    // Servicios
    Route::get('/servicios', [ServicioController::class, 'index']);

    // Ventas
    Route::get('/ventas', [VentaController::class, 'index']);

});
