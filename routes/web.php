<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Aquí registramos las rutas de la aplicación.
| Cada ruta devuelve la vista correspondiente.
|--------------------------------------------------------------------------
*/

// Página principal
Route::get('/', function () {
    return view('index');
})->name('home');

// Productos
Route::get('/productos', function () {
    return view('productos');
})->name('productos');

// Carrito
Route::get('/carrito', function () {
    return view('carrito');
})->name('carrito');

// Contacto
Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

// Perfil
Route::get('/perfil', function () {
    return view('perfil');
})->name('perfil');

// Registro
Route::get('/registro', function () {
    return view('registro');
})->name('registro');

// Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Pago
Route::get('/pago', function () {
    return view('pago');
})->name('pago');

// Método de pago
Route::get('/metodo-pago', function () {
    return view('metodo_pago');
})->name('metodo_pago');

// Historial de compras
Route::get('/historial-compras', function () {
    return view('historial_compras');
})->name('historial_compras');

// Administración de productos
Route::get('/admin/productos', function () {
    return view('admin_productos');
})->name('admin_productos');


use Illuminate\Http\Request;

// Ruta para mostrar el formulario de contacto
Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

// Ruta para procesar el formulario
Route::post('/contacto/enviar', function (Request $request) {
    // Aquí procesas el formulario (puedes guardar en DB o enviar un correo)
    // Ejemplo simple:
    // $nombre = $request->input('nombre');
    // $email = $request->input('email');
    // $mensaje = $request->input('mensaje');

    return back()->with('success', 'Mensaje enviado correctamente ✅');
})->name('contacto.enviar');
