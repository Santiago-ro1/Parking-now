<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservaController;



//Ruta para ver lal lista de reservas
Route::get('/reservas', [ReservaController::class, 'index']);

//Ruta Para guardar una nueva reserva
Route::post('/reservas', [ReservaController::class, 'store']);

// Página principal
Route::view('/', 'Index')->name('inicio');
Route::view('/Index', 'Index')->name('Index');

// Autenticación y cuenta de usuario
Route::view('/Inicio_sesion', 'Inicio_sesion')->name('Inicio_sesion');
Route::view('/Login-usuario', 'Login-usuario')->name('Login-usuario');
Route::view('/Perfil-usuario', 'Perfil-usuario')->name('Perfil-usuario');
Route::view('/Dashboard_usuario', 'Dashboard_usuario')->name('Dashboard_usuario');
Route::view('/cambiar_contraseña', 'cambiar_contraseña')->name('cambiar_contraseña');
Route::view('/recuperar_contraseña', 'recuperar_contraseña')->name('recuperar_contraseña');

// Reservas y convenios
Route::view('/Reserva', 'Reserva')->name('Reserva');
Route::view('/Convenios', 'Convenios')->name('Convenios');

// Panel administrativo
Route::view('/Administrador', 'Administrador')->name('Administrador');
Route::view('/Admin_cajero', 'Admin_cajero')->name('Admin_cajero');
Route::view('/Admin_Horario', 'Admin_Horario')->name('Admin_Horario');
Route::view('/Admin_Ingreso_salida', 'Admin_Ingreso_salida')->name('Admin_Ingreso_salida');
Route::view('/Admin_Parqueadero', 'Admin_Parqueadero')->name('Admin_Parqueadero');
Route::view('/Admin_Reservas', 'Admin_Reservas')->name('Admin_Reservas');
Route::view('/Admin_usuarios', 'Admin_usuarios')->name('Admin_usuarios');

//Ruta para ver lal lista de reservas
Route::get('/reserva/crear', [ReservaController::class, 'create'])->name('reservas.create');
//Guardar la info
Route::get('/reserva', [ReservaController::class, 'store'])->name('reservas.store');
//Para ver la informacion
Route::get('/reserva', [ReservaController::class, 'index'])->name('reservas.index');

//Rutas para registro
Route::get('/Login-usuario', [AuthController::class, 'showRegister'])->name('register.show');
Route::post('/Login-usuario', [AuthController::class, 'register'])->name('register.store');

//inicio sesion

Route::get('/Inicio_sesion', [AuthController::class, 'showLogin'])->name('Inicio_sesion');
Route::post('/Inicio_sesion', [AuthController::class, 'login'])->name('login.store');

//Cerrar sesion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//Rutas Destino segun rol

Route::get('/Administrador', function () {
    return view('Administrador');
})->name('Administrador');

Route::get('/Dashboard_usuario', function () {
    return view('Dashboard_usuario');
})->name('Dashboard_usuario');