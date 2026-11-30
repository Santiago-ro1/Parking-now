<?php

namespace App\Http\Controllers;

use App\Models\Bahia;
use App\Models\Modelo;
use App\Models\Reserva;
use App\Models\Vehiculo;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $zonaFiltro = trim((string) ($request->input('ubicacion') ?? $request->input('zona') ?? ''));
        $orden = $request->input('orden', 'precio'); // 'precio' | 'disponibilidad'

        // Reemplaza por tu consulta real desde BD si ya tienes modelos/tablas de parqueaderos y bahías
        $parqueaderos = collect([
            [
                'id' => 1,
                'nombre' => 'Parking Now Centro',
                'zona' => 'Centro, Bogotá',
                'tarifa' => 2500,
                'espacios_disponibles' => 12,
            ],
            [
                'id' => 2,
                'nombre' => 'Parking Now Chapinero',
                'zona' => 'Chapinero, Bogotá',
                'tarifa' => 2000,
                'espacios_disponibles' => 8,
            ],
            [
                'id' => 3,
                'nombre' => 'Parking Now Venecia',
                'zona' => 'Venecia, Bogotá',
                'tarifa' => 2500,
                'espacios_disponibles' => 1,
            ],
            [
                'id' => 4,
                'nombre' => 'Parking Now Sur',
                'zona' => 'Sur, Bogotá',
                'tarifa' => 2200,
                'espacios_disponibles' => 5,
            ],
        ]);

        if ($zonaFiltro !== '') {
            $needle = mb_strtolower($zonaFiltro);

            $porZona = $parqueaderos->filter(function ($p) use ($needle) {
                return str_contains(mb_strtolower($p['zona']), $needle);
            });

            $parqueaderos = $porZona->isNotEmpty()
                ? $porZona
                : $parqueaderos->filter(function ($p) use ($needle) {
                    return str_contains(mb_strtolower($p['nombre']), $needle);
                });
        }

        $parqueaderos = $orden === 'disponibilidad'
            ? $parqueaderos->sortByDesc('espacios_disponibles')->values()
            : $parqueaderos->sortBy('tarifa')->values();

        $seleccionado = $parqueaderos->first();

        return view('Reserva', [
            'parqueaderos' => $parqueaderos,
            'seleccionado' => $seleccionado,
            'zonaFiltro' => $zonaFiltro,
            'ordenActual' => $orden,
        ]);
        // Cambia 'reservas' por el nombre exacto de tu vista Blade si se llama distinto
        
    }
    public function create()
    {
        $bahias = Bahia::with('parqueadero')->where('estado', 'disponible')->get();

        return view('reservas.create', compact('bahias'));
    }

    /**
     * Store a newly created resource in storage.
     */

public function store(Request $request)
{
    $request->merge([
        'placa'         => strtoupper(trim((string) $request->input('placa'))),
        'fecha_ingreso' => $request->input('fecha_ingreso') ?? $request->input('fecha'),
        'hora_ingreso'  => $request->input('hora_ingreso') ?? $request->input('hora'),
        'tipo_vehiculo' => $request->input('tipo_vehiculo') ?? $request->input('vehiculo'),
    ]);

    $validated = $request->validate([
        'fecha_ingreso'    => 'required|date',
        'hora_ingreso'     => 'required',
        'no_documento'     => 'nullable|integer|exists:usuario,no_documento',
        'placa'            => 'required|string|max:10',
        'color'            => 'nullable|string|max:15',
        'id_tipo_vehiculo' => 'nullable|integer|exists:tipo_de_vehiculo,id_tipo_vehiculo',
        'tipo_vehiculo'    => 'nullable|string|max:25',
        'marca'            => 'nullable|string|max:30',
        'linea'            => 'nullable|string|max:30',
        'modelo'           => 'nullable|string|max:30',
        'anio'             => 'nullable|integer|min:1980|max:2026',
    ]);

    $noDocumento = $validated['no_documento'] ?? 1033104847;

    $tipoId = $validated['id_tipo_vehiculo'] ?? match (strtolower((string) ($validated['tipo_vehiculo'] ?? ''))) {
        'carro', 'automovil', 'automóvil' => 1,
        'moto', 'motocicleta'            => 2,
        'camioneta'                      => 3,
        default                          => null,
    };

    $sinBahias = false;

    DB::transaction(function () use ($validated, $noDocumento, $tipoId, &$sinBahias) {
        $linea = $validated['linea'] ?? $validated['modelo'] ?? null;

        $idModelo = null;
        if (!empty($validated['marca']) && !empty($linea)) {
            $modelo = Modelo::firstOrCreate([
                'marca' => trim($validated['marca']),
                'modelo' => trim($linea),
                'anio'  => $validated['anio'] ?? null,
            ]);
            $idModelo = $modelo->id_modelo;
        }

        $vehiculoExistente = Vehiculo::find($validated['placa']);
        if (!$vehiculoExistente) {
            if (!$tipoId || !$idModelo || empty($validated['color'])) {
                abort(422, 'Faltan datos del vehículo (tipo, marca, modelo/línea o color) para registrarlo.');
            }

            Vehiculo::create([
                'placa'            => $validated['placa'],
                'color'            => trim($validated['color']),
                'id_tipo_vehiculo' => $tipoId,
                'id_modelo'        => $idModelo,
                'id_estado'        => 1,
                'no_documento'     => $noDocumento,
            ]);
        } elseif (!empty($validated['color']) || $idModelo) {
            $vehiculoExistente->update(array_filter([
                'color'     => isset($validated['color']) ? trim($validated['color']) : null,
                'id_modelo' => $idModelo,
            ]));
        }

        $bahia = Bahia::whereRaw('UPPER(estado) = ?', ['DISPONIBLE'])
            ->when($tipoId, function ($query) use ($tipoId) {
                $query->orderByRaw('CASE WHEN id_tipo_bahia = ? THEN 0 ELSE 1 END', [$tipoId]);
            })
            ->orderBy('id_bahia')
            ->lockForUpdate()
            ->first();

        if (!$bahia) {
            $sinBahias = true;
            return;
        }

        Reserva::create([
            'fecha_reserva' => now(),
            'fecha_ingreso' => $validated['fecha_ingreso'],
            'hora_ingreso'  => $validated['hora_ingreso'],
            'no_documento'  => $noDocumento,
            'placa'         => $validated['placa'],
            'id_bahia'      => $bahia->id_bahia,
        ]);

        $bahia->update([
            'estado' => 'Ocupada',
        ]);
    });

    if ($sinBahias) {
        return back()->withErrors([
            'id_bahia' => 'No hay bahías disponibles en este momento.',
        ])->withInput();
    }

    return redirect()->route('reservas.index')
                     ->with('success', '¡Reserva creada y bahía asignada automáticamente!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reserva = Reserva::findOrFail($id);

        $reserva->delete();

        return redirect()->route('reservas.index')
                           ->with('success', '¡Reserva cancelada Correctamente!');
    }
}
