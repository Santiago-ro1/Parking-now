<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

// Página principal
Route::view('/', 'Index')->name('inicio');
Route::view('/Index', 'Index')->name('Index');

// Autenticación y cuenta de usuario
Route::get('/Login-usuario', [AuthController::class, 'showRegister'])->name('register.show');
Route::post('/Login-usuario', [AuthController::class, 'register'])->name('register.store');
Route::get('/Inicio_sesion', [AuthController::class, 'showLogin'])->name('Inicio_sesion');
Route::post('/Inicio_sesion', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//Usuario
Route::view('/Perfil-usuario', 'Perfil-usuario')->name('Perfil-usuario');
Route::view('/Dashboard_usuario', 'Dashboard_usuario')->name('Dashboard_usuario');
Route::view('/cambiar_contraseña', 'cambiar_contraseña')->name('cambiar_contraseña');
Route::view('/recuperar_contraseña', 'recuperar_contraseña')->name('recuperar_contraseña');

// Reservas, convenios y PQRS (vistas usuario)
Route::view('/Reserva', 'Reserva')->name('Reserva');
Route::view('/Convenios', 'Convenios')->name('Convenios');
Route::view('/Admin_PQRS', 'Admin_PQRS')->name('Admin_PQRS');

// Controlador de reservas
Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index');
Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
Route::get('/reserva/crear', [ReservaController::class, 'create'])->name('reservas.create');

// Panel administrativo
Route::view('/Administrador', 'Administrador')->name('Administrador');
Route::view('/Admin_cajero', 'Admin_cajero')->name('Admin_cajero');
Route::view('/Admin_Horario', 'Admin_Horario')->name('Admin_Horario');
Route::view('/Admin_Ingreso_salida', 'Admin_Ingreso_salida')->name('Admin_Ingreso_salida');
Route::view('/Admin_Parqueadero', 'Admin_Parqueadero')->name('Admin_Parqueadero');
Route::view('/Admin_Reservas', 'Admin_Reservas')->name('Admin_Reservas');
Route::view('/Admin_usuarios', 'Admin_usuarios')->name('Admin_usuarios');
Route::view('/Admin_Convenios', 'Admin_Convenios')->name('Admin_Convenios');
Route::view('/Admin_PQRS', 'Admin_PQRS')->name('Admin_PQRS');
Route::view('/Admin_Reportes','Admin_Reportes')->name('Admin_Reportes');
Route::view('/Admin_Config','Admin_Config')->name('Admin_Config');