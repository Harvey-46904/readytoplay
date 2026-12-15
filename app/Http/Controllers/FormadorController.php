<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FormadorController extends Controller
{
    public function index()
    {
        $jugadores = DB::table('users')
            ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
            ->leftJoin('jugador_level', 'users.id', '=', 'jugador_level.user_id')
            ->where('user_roles.role_id', 7)
            ->select(
                'users.id',
                'users.name',
                DB::raw('COALESCE(jugador_level.level, 1) as level')
            )
            ->orderBy('users.name')
            ->get();

        return view('voyager::formador.index', compact('jugadores'));
    }

    public function generar(Request $request)
    {
        $request->validate([
            'nombre'         => 'required|string|max:255',
            'informacion'    => 'nullable|string',
            'categoria'      => 'required|string|max:255',
            'fecha_inicio'   => 'required|date',
            'numero_equipos' => 'required|integer|min:2|max:20',
            'jugadores'      => 'required|array|min:2',
            'jugadores.*'    => [
                'required',
                'integer',
                'distinct',
                Rule::exists('user_roles', 'user_id')
                    ->where('role_id', 7),
            ],
        ]);

        $numeroEquipos = (int) $request->numero_equipos;
        $idsJugadores  = $request->jugadores;

        if (count($idsJugadores) < $numeroEquipos) {
            return back()->withErrors([
                'jugadores' => 'Debes seleccionar al menos un jugador por equipo.',
            ])->withInput();
        }

        $jugadores = DB::table('users')
            ->leftJoin('jugador_level', 'users.id', '=', 'jugador_level.user_id')
            ->whereIn('users.id', $idsJugadores)
            ->select(
                'users.id',
                'users.name',
                DB::raw('COALESCE(jugador_level.level, 1) as level')
            )
            ->get()
            ->map(function ($jugador) {
                return [
                    'id'    => $jugador->id,
                    'name'  => $jugador->name,
                    'level' => (int) $jugador->level,
                ];
            });

        // Definición de rangos.
        $rangos = [
            'A' => [9, 10],
            'B' => [7, 8],
            'C' => [5, 6],
            'D' => [3, 4],
            'E' => [1, 2],
        ];

        // Crear equipos vacíos.
        $equipos = [];

        for ($i = 0; $i < $numeroEquipos; $i++) {
            $equipos[$i] = [
                'nombre'      => 'Equipo ' . ($i + 1),
                'jugadores'   => [],
                'total_level' => 0,
                'rangos'      => [
                    'A' => 0,
                    'B' => 0,
                    'C' => 0,
                    'D' => 0,
                    'E' => 0,
                ],
            ];
        }

        // Agrupar jugadores por rango.
        $jugadoresPorRango = [];

        foreach ($rangos as $nombreRango => $niveles) {
            $jugadoresPorRango[$nombreRango] = $jugadores
                ->filter(function ($jugador) use ($niveles) {
                    return in_array($jugador['level'], $niveles);
                })
                ->shuffle()
                ->values();
        }

        // Distribuir rango por rango.
        foreach ($jugadoresPorRango as $nombreRango => $lista) {

            // Ordenar aleatoriamente los jugadores del mismo rango.
            $lista = $lista->shuffle();

            foreach ($lista as $jugador) {

                // Buscar equipos con menos jugadores de este rango.
                $cantidades = array_map(function ($equipo) use ($nombreRango) {
                    return $equipo['rangos'][$nombreRango];
                }, $equipos);

                $menorCantidad = min($cantidades);

                $candidatos = [];

                foreach ($equipos as $indice => $equipo) {
                    if ($equipo['rangos'][$nombreRango] === $menorCantidad) {
                        $candidatos[] = $indice;
                    }
                }

                // Entre los candidatos, elegir el equipo con menor nivel total.
                usort($candidatos, function ($a, $b) use ($equipos) {
                    if ($equipos[$a]['total_level'] === $equipos[$b]['total_level']) {
                        return count($equipos[$a]['jugadores'])
                        <=> count($equipos[$b]['jugadores']);
                    }

                    return $equipos[$a]['total_level']
                        <=> $equipos[$b]['total_level'];
                });

                $indiceElegido = $candidatos[0];

                $equipos[$indiceElegido]['jugadores'][] = $jugador;
                $equipos[$indiceElegido]['total_level'] += $jugador['level'];
                $equipos[$indiceElegido]['rangos'][$nombreRango]++;
            }
        }

        $datosTorneo = $request->only([
            'nombre',
            'informacion',
            'categoria',
            'fecha_inicio',
        ]);

        $jugadoresDisponibles = DB::table('users')
            ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
            ->leftJoin('jugador_level', 'users.id', '=', 'jugador_level.user_id')
            ->where('user_roles.role_id', 7)
            ->select(
                'users.id',
                'users.name',
                DB::raw('COALESCE(jugador_level.level, 1) as level')
            )
            ->orderBy('users.name')
            ->get();

        return view('voyager::formador.index', [
            'jugadores'        => $jugadoresDisponibles,
            'equiposGenerados' => $equipos,
            'datosTorneo'      => $datosTorneo,
            'numeroEquipos'    => $numeroEquipos,
            'seleccionados'    => $idsJugadores,
        ]);
    }
   
public function guardar(Request $request)
{
    // Validar los campos recibidos.
    $validator = \Illuminate\Support\Facades\Validator::make(
        $request->all(),
        [
            'nombre' => 'required|string|max:255',
            'informacion' => 'nullable|string',
            'categoria' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'numero_equipos' => 'required|integer|min:2|max:20',
            'jugadores_seleccionados' => 'required|json',
            'formacion' => 'required|json',
        ]
    );

    if ($validator->fails()) {
        return redirect()
            ->route('voyager.formador')
            ->withErrors($validator)
            ->withInput();
    }

    // Decodificar los datos.
    $distribucion = json_decode($request->formacion, true);
    $seleccionados = json_decode($request->jugadores_seleccionados, true);

    if (!is_array($distribucion) || !is_array($seleccionados)) {
        return redirect()
            ->route('voyager.formador')
            ->withErrors([
                'formacion' => 'La información de la formación no es válida.'
            ]);
    }

    // Comprobar cantidad de equipos.
    if (count($distribucion) !== (int) $request->numero_equipos) {
        return redirect()
            ->route('voyager.formador')
            ->withErrors([
                'formacion' => 'La cantidad de equipos no coincide.'
            ]);
    }

    $jugadoresDistribuidos = [];

    // Comprobar estructura y jugadores.
    foreach ($distribucion as $equipo) {

        if (
            !isset($equipo['nombre']) ||
            !is_string($equipo['nombre']) ||
            trim($equipo['nombre']) === '' ||
            !isset($equipo['jugadores']) ||
            !is_array($equipo['jugadores'])
        ) {
            return redirect()
                ->route('voyager.formador')
                ->withErrors([
                    'formacion' => 'La distribución de los equipos no es válida.'
                ]);
        }

        foreach ($equipo['jugadores'] as $jugadorId) {

            if (!is_numeric($jugadorId) || (int) $jugadorId <= 0) {
                return redirect()
                    ->route('voyager.formador')
                    ->withErrors([
                        'formacion' => 'Se encontró un jugador no válido.'
                    ]);
            }

            $jugadoresDistribuidos[] = (int) $jugadorId;
        }
    }

    // Normalizar identificadores.
    $seleccionados = array_map('intval', $seleccionados);

    sort($seleccionados);
    sort($jugadoresDistribuidos);

    // Evitar jugadores repetidos o faltantes.
    if (
        count($jugadoresDistribuidos) !== count(array_unique($jugadoresDistribuidos)) ||
        $seleccionados !== $jugadoresDistribuidos
    ) {
        return redirect()
            ->route('voyager.formador')
            ->withErrors([
                'formacion' => 'Los jugadores distribuidos no coinciden con los seleccionados.'
            ]);
    }

    // Comprobar que todos siguen teniendo el rol de jugador.
    $jugadoresValidos = DB::table('user_roles')
        ->where('role_id', 7)
        ->whereIn('user_id', $jugadoresDistribuidos)
        ->distinct()
        ->count('user_id');

    if ($jugadoresValidos !== count($jugadoresDistribuidos)) {
        return redirect()
            ->route('voyager.formador')
            ->withErrors([
                'formacion' => 'Uno o más jugadores ya no son válidos.'
            ]);
    }

    try {

        DB::transaction(function () use ($request, $distribucion) {

            $organizador = auth()->id();

            // Crear torneo.
            $torneoId = DB::table('torneos')->insertGetId([
                'id_user_organizador' => $organizador,
                'nombre' => $request->nombre,
                'informacion' => $request->informacion ?? '',
                'categoria' => $request->categoria,
                'fecha_inicio' => $request->fecha_inicio,
                'slug' => \Illuminate\Support\Str::slug(
                    $request->nombre . '-C' . $request->categoria . '-I' . now()->timestamp
                ),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Crear equipos y asignar jugadores.
            foreach ($distribucion as $equipoData) {

                $equipoId = DB::table('equipos')->insertGetId([
                    'torneo_id' => $torneoId,
                    'nombre' => $equipoData['nombre'],
                    'tecnico' => $organizador,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $relaciones = [];

                foreach ($equipoData['jugadores'] as $jugadorId) {

                    $relaciones[] = [
                        'equipo_id' => $equipoId,
                        'user_id' => (int) $jugadorId,
                    ];
                }

                if (!empty($relaciones)) {
                    DB::table('equipo_jugador')->insert($relaciones);
                }
            }
        });

        return redirect()
            ->route('voyager.formador')
            ->with('success', '¡Torneo y formación guardados correctamente!');

    } catch (\Throwable $e) {

        report($e);

        return redirect()
            ->route('voyager.formador')
            ->withErrors([
                'formacion' => 'Ocurrió un error al guardar. No se realizaron cambios.'
            ]);
    }
}

}
