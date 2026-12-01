<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bahia;
use App\Models\Modelo;
use App\Models\Reserva;
use App\Models\Vehiculo;
use App\Models\Parqueadero;


class DasboardController extends Controller
{




     public function index()
    {
        
        $cuenta = Auth::user();
        $usuario = $cuenta?->usuario;

        $parqueaderosDisponibles = Parqueadero::query()
        ->where('capacidad', '>', 0) // o el campo que maneje cupos libres
        ->orderByDesc('capacidad')
        ->get();

        //Bahias libres

        $parqueaderosDisponibles = Parqueadero::query()
        ->withCount([
        'bahias as cupos_reales' => function ($query) {
            $query->where('estado', 'disponible'); // ajusta según el valor real de 'estado'
        }
    ])
    ->having('cupos_reales', '>', 0)
    ->orderByDesc('cupos_reales')
    ->get();

        $tipoVehiculoParam = request('tipo_vehiculo');
    $tipoFiltro = match (strtolower((string) $tipoVehiculoParam)) {
        'carro', 'automovil', 'automóvil', '1' => 1,
        'moto', 'motocicleta', '2' => 2,
        default => null,
    };
    
    $parqueaderosDisponibles = Parqueadero::query()
        ->withCount([
            'bahias as cupos_reales' => function ($query) use ($tipoFiltro) {
                $query->where('estado', 'Disponible')
                    ->when($tipoFiltro, function ($q) use ($tipoFiltro) {
                        $q->where('id_tipo_bahia', $tipoFiltro);
                    });
            }
        ])
        ->having('cupos_reales', '>', 0)
        ->orderByDesc('cupos_reales')
        ->get();

    $documentoUsuario = Auth::user()->no_documento ?? ($usuario->no_documento ?? null);

    $reservaActiva = null;
    if ($documentoUsuario) {
        $reservaActiva = Reserva::with(['bahia.parqueadero', 'vehiculo'])
            ->where('no_documento', $documentoUsuario)
            ->whereNull('id_ingreso_salida')
            ->orderByDesc('id_reserva')
            ->first();
    }
        $reservas = collect();
        $vehiculos = collect();

        if ($usuario) {
            $reservas = Reserva::with(['vehiculo.modelo', 'bahia'])
            ->where('no_documento', $usuario->no_documento)
            ->latest('id_reserva')
            ->get();

            $vehiculos = Vehiculo::with(['modelo', 'estado'])
            ->where('no_documento', $usuario->no_documento)
            ->get();
        }


        return view('Dashboard_usuario', compact(
    'cuenta',
    'usuario',
    'reservas',
    'vehiculos',
    'parqueaderosDisponibles',
    'reservaActiva'
));
    }
}
