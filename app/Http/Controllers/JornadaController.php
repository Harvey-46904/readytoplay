<?php
namespace App\Http\Controllers;

use App\Models\Jornada;
use App\Models\Participacion;
use App\Models\Partido;
use App\Models\Torneo;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JornadaController extends Controller
{
    /**
     * Mostrar los partidos del torneo para crear jornadas.
     */
    public function index($torneo)
    {
        $torneo = Torneo::findOrFail($torneo);
      
        $partidos = Partido::with([
            'equipoLocal',
            'equipoVisitante',
        ])
            ->where('torneo_id', $torneo->id)
            ->where('status', 1)
            ->where('estado', 'programado')
            ->orderBy('fecha_hora')
            ->get()
            ->groupBy(function ($partido) {
                return $partido->fecha_hora->format('Y-m-d');
            });

        $jornadas = Jornada::with('jornadaPartidos.partido')
            ->where('torneo_id', $torneo->id)
            ->orderByDesc('fecha')
            ->get();

        return view('voyager::jornadas.index', compact(
            'torneo',
            'partidos',
            'jornadas'
          
        ));
    }

    /**
     * Guardar una jornada con los partidos seleccionados.
     */
    public function store(Request $request, $torneo)
    {
        $torneo = Torneo::findOrFail($torneo);

        $request->validate([
            'partidos'   => 'required|array|min:1',
            'tipo' => 'required|in:publica,exclusiva',
            'partidos.*' => 'required|integer|distinct',
            'nombre'     => 'required|string|max:100',
            'premio'     => 'required|string|max:150',
            'tipos'      => 'required|array',
            'tipos.*'    => [
                'required',
                Rule::in(['ganador', 'goles_paridad']),
            ],
        ], [
            'partidos.required' => 'Selecciona al menos un partido.',
            'partidos.min'      => 'Selecciona al menos un partido.',
            'tipos.required'    => 'Debes configurar el pronóstico de cada partido.',
            'nombre.required' => 'Debes escribir el nombre del sorteo.',
'premio.required' => 'Debes indicar el premio.',
        ]);

        $ids = $request->input('partidos');

        // Consultar únicamente partidos de este torneo.
        $partidos = Partido::where('torneo_id', $torneo->id)
            ->where('status', 1)
            ->where('estado', 'programado')
            ->whereIn('id', $ids)
            ->get();

        if ($partidos->count() !== count($ids)) {
            return back()
                ->withErrors(['partidos' => 'Hay partidos inválidos o que ya no están disponibles.'])
                ->withInput();
        }

        // Todos los partidos de una jornada deben pertenecer al mismo día.
        $fechas = $partidos->map(function ($partido) {
            return $partido->fecha_hora->format('Y-m-d');
        })->unique();

        if ($fechas->count() !== 1) {
            return back()
                ->withErrors(['partidos' => 'Selecciona partidos de una sola fecha.'])
                ->withInput();
        }

        // Comprobar que cada partido tenga su tipo de pronóstico.
        foreach ($ids as $id) {
            if (! isset($request->tipos[$id])) {
                return back()
                    ->withErrors(['tipos' => 'Debes configurar el pronóstico de todos los partidos seleccionados.'])
                    ->withInput();
            }
        }

        $fecha = $fechas->first();

        DB::transaction(function () use ($torneo, $fecha, $partidos, $request) {

           $jornada = Jornada::create([
    'torneo_id' => $torneo->id,
    'nombre' => $request->nombre,
    'premio' => $request->premio,
    'fecha' => $fecha,
    'estado' => 'pendiente',
    'tipo' => $request->tipo,
]);
            foreach ($partidos as $partido) {
                $jornada->jornadaPartidos()->create([
                    'partido_id'      => $partido->id,
                    'tipo_pronostico' => $request->tipos[$partido->id],
                ]);
            }
        });

        return redirect()
            ->route('admin.torneos.jornadas.index', $torneo->id)
            ->with('success', 'La jornada de sorteo fue creada correctamente.');
    }

    public function activar($jornada)
    {
        $jornada = Jornada::with('jornadaPartidos.partido')
            ->findOrFail($jornada);

        if ($jornada->estado !== 'pendiente') {
            return back()->withErrors([
                'jornada' => 'Solo puedes activar jornadas pendientes.',
            ]);
        }

        if ($jornada->jornadaPartidos->isEmpty()) {
            return back()->withErrors([
                'jornada' => 'La jornada no tiene partidos configurados.',
            ]);
        }

        foreach ($jornada->jornadaPartidos as $item) {
            if (
                ! $item->partido ||
                $item->partido->estado !== 'programado' ||
                $item->partido->fecha_hora->isPast()
            ) {
                return back()->withErrors([
                    'jornada' => 'No puedes activar la jornada porque algún partido ya comenzó o no está disponible.',
                ]);
            }
        }

        $jornada->update([
            'estado'      => 'activa',
            'activada_at' => now(),
        ]);

        return back()->with('success', 'Jornada activada correctamente.');
    }

    public function cerrar($jornada)
    {
        $jornada = Jornada::with('jornadaPartidos.partido')
            ->findOrFail($jornada);

        if ($jornada->estado !== 'activa') {
            return back()->withErrors([
                'jornada' => 'Solo puedes cerrar jornadas activas.',
            ]);
        }

        if ($jornada->jornadaPartidos->isEmpty()) {
            return back()->withErrors([
                'jornada' => 'La jornada no tiene partidos configurados.',
            ]);
        }

        foreach ($jornada->jornadaPartidos as $item) {
            if (! $item->partido || $item->partido->estado !== 'finalizado') {
                return back()->withErrors([
                    'jornada' => 'Todavía hay partidos sin finalizar.',
                ]);
            }
        }

        $jornada->update([
            'estado'     => 'cerrada',
            'cerrada_at' => now(),
        ]);

        return redirect()
            ->route('admin.jornadas.ruleta', $jornada->id)
            ->with('success', 'Jornada cerrada. Ya puedes realizar el sorteo.');
    }

    public function ruleta($jornada)
    {
        $jornada = Jornada::with([
            'torneo',
            'jornadaPartidos.partido.equipoLocal',
            'jornadaPartidos.partido.equipoVisitante',
        ])->findOrFail($jornada);

        if ($jornada->estado !== 'cerrada') {
            return redirect()
                ->route('admin.torneos.jornadas.index', $jornada->torneo_id)
                ->withErrors([
                    'jornada' => 'Primero debes cerrar la jornada.',
                ]);
        }

        $totalPartidos = $jornada->jornadaPartidos->count();

        $participaciones = Participacion::with([
            'usuario',
            'respuestas',
        ])
            ->where('jornada_id', $jornada->id)
            ->get();

        $elegibles = $participaciones->filter(function ($participacion) use ($totalPartidos) {

            // Debe haber respondido todos los partidos.
            if ($participacion->respuestas->count() !== $totalPartidos) {
                return false;
            }

            // Todos sus pronósticos deben estar acertados.
            return $participacion->respuestas->every(function ($respuesta) {
                return $respuesta->acerto === true;
            });
        })->values();

        $ganador = $jornada->ganador_participacion_id
            ? Participacion::with('usuario')
            ->find($jornada->ganador_participacion_id)
            : null;

        return view('voyager::jornadas.ruleta', compact(
            'jornada',
            'elegibles',
            'ganador'
        ));
    }

    public function girar($jornada)
    {
        try {

            $ganador = DB::transaction(function () use ($jornada) {

                $jornada = Jornada::where('id', $jornada)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($jornada->estado !== 'cerrada') {
                    throw new \Exception('La jornada no está cerrada.');
                }

                // Impedir que se vuelva a girar.
                if ($jornada->ganador_participacion_id !== null) {
                    throw new \Exception('Esta jornada ya tiene un ganador.');
                }

                $totalPartidos = $jornada->jornadaPartidos()->count();

                $participaciones = Participacion::with('respuestas')
                    ->where('jornada_id', $jornada->id)
                    ->get();

                $elegibles = $participaciones->filter(function ($participacion) use ($totalPartidos) {

                    if ($participacion->respuestas->count() !== $totalPartidos) {
                        return false;
                    }

                    return $participacion->respuestas->every(function ($respuesta) {
                        return $respuesta->acerto === true;
                    });

                })->values();

                if ($elegibles->isEmpty()) {
                    throw new \Exception('No hay participantes que hayan acertado todos los pronósticos.');
                }

                // Elegir una sola participación al azar.
                $seleccionado = $elegibles->random();

                $jornada->update([
                    'ganador_participacion_id' => $seleccionado->id,
                    'sorteada_at'              => now(),
                ]);

                return $seleccionado;
            });

            return redirect()
                ->route('admin.jornadas.ruleta', $jornada)
                ->with('success', '¡El sorteo se realizó correctamente!')
                ->with('animar_ruleta', true);

        } catch (\Exception $e) {

            return back()->withErrors([
                'ruleta' => $e->getMessage(),
            ]);
        }
    }

}
