<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuenta;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    
    public function register(Request $request)
{
    $request->merge([
        'correo_electronico' => $request->input('correo_electronico') ?? $request->input('correo'),
        'contrasena'         => $request->input('contrasena') ?? $request->input('contraseña'),
        'no_documento'       => $request->input('no_documento') ?? $request->input('numero_documento'),
        'primer_nombre'      => $request->input('primer_nombre') ?? $request->input('nombre'),
        'segundo_nombre'     => $request->input('segundo_nombre') ?? $request->input('nombre2'),
        'primer_apellido'    => $request->input('primer_apellido') ?? $request->input('apellido'),
        'segundo_apellido'   => $request->input('segundo_apellido') ?? $request->input('apellido2'),
    ]);

    $request->validate([
        'correo_electronico' => 'required|email|unique:cuenta,correo_electronico',
        'contrasena'         => 'required|min:8',
        'no_documento'       => 'required|numeric|unique:usuario,no_documento',
        'primer_nombre'      => 'required|string|max:30',
        'segundo_nombre'     => 'required|string|max:30',
        'primer_apellido'    => 'nullable|string|max:30',
        'segundo_apellido'   => 'nullable|string|max:30',
        'tipo_documento'     => 'required|string|max:10',
        'fecha_nacimiento'   => 'required|date',
        'genero'             => 'required|exists:genero,id_genero',
        'id_rol'             => 'required|exists:rol,id_rol',
    ]);

    DB::transaction(function () use ($request) {
        $cuenta = Cuenta::create([
            'correo_electronico' => $request->correo_electronico,
            'contrasena'         => $request->contrasena,
        ]);

        
        Usuario::create([
            'no_documento'     => $request->no_documento,
            'primer_nombre'    => $request->primer_nombre,
            'segundo_nombre'   => $request->segundo_nombre,
            'primer_apellido'  => $request->primer_apellido,
            'segundo_apellido' => $request->segundo_apellido,
            'tipo_documento'   => $request->tipo_documento,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'id_genero'        => $request->genero,
            'id_cuenta'        => $cuenta->id_cuenta,
            'id_direccion'     => null,
            'id_rol'           => $request->id_rol,
        ]);
    });

    return redirect()->route('Inicio_sesion')
        ->with('success', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
}

public function showLogin()
{
    return view('inicio_sesion');
}

public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('Inicio_sesion');
}

public function login(Request $request)
{
    $request->merge([
        'correo_electronico' => $request->input('correo_electronico') ?? $request->input('correo'),
        'contrasena'         => $request->input('contrasena') ?? $request->input('contraseña') ?? $request->input('password'),
    ]);

    $credentials = $request->validate([
        'correo_electronico' => ['required', 'email'],
        'contrasena'         => ['required'],
    ]);

    if (Auth::attempt([
        'correo_electronico' => $credentials['correo_electronico'],
        'password'           => $credentials['contrasena'],
    ])) {
        $request->session()->regenerate();

        $cuenta = Auth::user();
        $rolId = (int) ($cuenta->usuario?->id_rol ?? 0);

        // Ajusta los números según tu tabla `rol` en MySQL:
        // Ejemplo si en tu BD: 1 = Administrador, 2 = Cliente, 3 = Cajero
        return match ($rolId) {
            1 => redirect()->route('Administrador'),
            2 => redirect()->route('Dashboard_usuario'),
            3 => redirect()->route('Admin_cajero'),
            default => redirect()->route('Dashboard_usuario'),
        };
    }



    return back()->withErrors([
        'correo_electronico' => 'El correo o la contraseña no son correctos',
    ])->onlyInput('correo_electronico');
}

    public function showRegister()
    {
        return view('Login-usuario');
    }
}

