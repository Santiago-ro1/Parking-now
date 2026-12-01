<?php

namespace App\Http\Controllers;

use App\Models\Bahia;
use App\Models\Modelo;
use App\Models\Reserva;
use App\Models\Vehiculo;
use App\Models\Parqueadero;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $zonaFiltro = trim((string) ($request->input('ubicacion') ?? $request->input('zona') ?? ''));
        $orden = $request->input('orden', 'precio'); // 'precio' | 'disponibilidad'

        // 1. Capturamos el tipo de vehículo desde la URL/request (?tipo_vehiculo=Moto o Carro)
        $tipoInput = strtolower((string) ($request->input('tipo_vehiculo') ?? $request->input('tipo') ?? ''));
        $tipoId = match ($tipoInput) {
            'carro', 'automovil', 'automóvil', '1' => 1,
            'moto', 'motocicleta', '2' => 2,
            default => null,
        };

        // 2. Consulta real a BD filtrando las bahías disponibles por estado y tipo
        $parqueaderos = Parqueadero::with('id_direccion')
            ->withCount([
                'bahias as espacios_disponibles' => function ($query) use ($tipoId) {
                    $query->where('estado', 'Disponible')
                        ->when($tipoId, function ($q) use ($tipoId) {
                            $q->where('id_tipo_bahia', $tipoId);
                        });
                }
            ])
            ->having('espacios_disponibles', '>', 0)
            ->get()
            ->map(function ($p) {
                return [
                    'id'                   => $p->id_parqueadero,
                    'nombre'               => $p->nombre,
                    'zona'                 => $p->id_direccion?->direccion ?? $p->nombre,
                    'tarifa'               => $p->tarifa ?? 2000,
                    'espacios_disponibles' => $p->espacios_disponibles,
                ];
            });

        // 3. El resto de tu lógica de filtro por zona y orden sigue igual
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
            'zonaFiltro'   => $zonaFiltro,
            'ordenActual'  => $orden,
        ]);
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

    $noDocumento = $validated['no_documento']
        ?? $request->user()?->usuario?->no_documento
        ?? $request->user()?->no_documento
        ?? 1033104847;

    $tipoId = $validated['id_tipo_vehiculo'] ?? match (strtolower((string) ($validated['tipo_vehiculo'] ?? ''))) {
        'carro', 'automovil', 'automóvil' => 1,
        'moto', 'motocicleta'            => 2,
        'camioneta'                      => 3,
        default                          => null,
    };

    $sinBahias = false;
    $sinTipoDefinido = false;

    DB::transaction(function () use ($validated, $noDocumento, &$tipoId, &$sinBahias, &$sinTipoDefinido, &$parqueaderoNombre) {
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
        } else {
            // Si el vehículo ya existe y no vino tipo en el request, usamos el tipo registrado del vehículo
            $tipoId = $tipoId ?? $vehiculoExistente->id_tipo_vehiculo;

            if (!empty($validated['color']) || $idModelo) {
                $vehiculoExistente->update(array_filter([
                    'color'     => isset($validated['color']) ? trim($validated['color']) : null,
                    'id_modelo' => $idModelo,
                ]));
            }
        }

        if (!$tipoId) {
            $sinTipoDefinido = true;
            return;
        }

        $bahia = Bahia::whereRaw('UPPER(estado) = ?', ['DISPONIBLE'])
            ->where('id_tipo_bahia', $tipoId)
            ->orderBy('id_bahia')
            ->lockForUpdate()
            ->first();

        if (!$bahia) {
            $sinBahias = true;
            return;
        }

        $parqueaderoNombre = $bahia->parqueadero?->nombre ?? '';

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

    if ($sinTipoDefinido) {
        return back()->withErrors([
            'tipo_vehiculo' => 'No se pudo determinar el tipo de vehículo para asignar una bahía compatible.',
        ])->withInput();
    }

    if ($sinBahias) {
        return back()->withErrors([
            'id_bahia' => 'No hay bahías disponibles para ese tipo de vehículo en este momento.',
        ])->withInput();
    }

    return redirect()
        ->route('Dashboard_usuario') 
        ->with('success', '¡Reserva creada y bahía asignada automáticamente!')
        ->with('reserva_creada', [
            'parqueadero' => $parqueaderoNombre,
            'placa'       => $validated['placa'],
            'fecha'       => $validated['fecha_ingreso'],
            'hora'        => $validated['hora_ingreso'],
        ]);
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
