<?php

namespace App\Http\Controllers;

use App\Models\Jornada;
use App\Models\Participacion;
use App\Models\User;
use App\Models\MovimientoPunto;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PronosticoController extends Controller
{
    public function index()
    {
        $jornadas = Jornada::with([
            'torneo',
            'participaciones' => function ($query) {
                $query->where('user_id', auth()->id())
                    ->with([
                        'respuestas.partido.equipoLocal',
                        'respuestas.partido.equipoVisitante'
                    ]);
            },
            'jornadaPartidos'
        ])
        ->withCount('jornadaPartidos')
        ->where('estado', 'activa')
        ->orderBy('fecha')
        ->get();
  $banners=Banner::where('status',1)->get();
        return view('theme::dashboard.index', compact('jornadas', 'banners'));
    }

    /**
     * Mostrar una jornada activa.
     */
    public function show($jornada)
    {
        $jornada = Jornada::with([
            'torneo',
            'jornadaPartidos.partido.equipoLocal',
            'jornadaPartidos.partido.equipoVisitante',
        ])->findOrFail($jornada);

        if ($jornada->estado !== 'activa') {
            abort(404, 'Esta jornada no está disponible.');
        }

        $participacion = Participacion::where('jornada_id', $jornada->id)
            ->where('user_id', auth()->id())
            ->first();

        return view('theme::dashboard.apuesta', compact(
            'jornada',
            'participacion'
        ));
    }

    /**
     * Guardar los pronósticos del usuario.
     */
    public function store(Request $request, $jornada)
    {
        $request->validate([
            'respuestas' => 'required|array',
        ]);

        DB::transaction(function () use ($request, $jornada) {

            $jornada = Jornada::with('jornadaPartidos.partido')
                ->lockForUpdate()
                ->findOrFail($jornada);

            if ($jornada->estado !== 'activa') {
                throw ValidationException::withMessages([
                    'jornada' => 'Esta jornada ya no está disponible.',
                ]);
            }

            if (Participacion::where('jornada_id', $jornada->id)
                ->where('user_id', auth()->id())
                ->exists()) {
                throw ValidationException::withMessages([
                    'jornada' => 'Ya participaste en esta jornada.',
                ]);
            }

            $partidos = $jornada->jornadaPartidos;

            if ($partidos->isEmpty()) {
                throw ValidationException::withMessages([
                    'jornada' => 'Esta jornada no tiene partidos.',
                ]);
            }

            $respuestas = $request->input('respuestas', []);

            if (count($respuestas) !== $partidos->count()) {
                throw ValidationException::withMessages([
                    'respuestas' => 'Debes responder todos los partidos.',
                ]);
            }

            // Validar cada respuesta antes de guardar.
            foreach ($partidos as $item) {

                $partido = $item->partido;
                $respuesta = $respuestas[$partido->id] ?? null;

                if (
                    !$partido ||
                    $partido->estado !== 'programado' ||
                    $partido->fecha_hora->isPast()
                ) {
                    throw ValidationException::withMessages([
                        'jornada' => 'Uno de los partidos ya comenzó o no está disponible.',
                    ]);
                }

                $opciones = $item->tipo_pronostico === 'ganador'
                    ? ['local', 'empate', 'visitante']
                    : ['par', 'impar'];

                if (!in_array($respuesta, $opciones, true)) {
                    throw ValidationException::withMessages([
                        'respuestas' => 'Hay una respuesta inválida.',
                    ]);
                }
            }

            /*
             * DESCONTAR PUNTOS SI LA JORNADA ES EXCLUSIVA
             */
            if ($jornada->tipo === 'exclusiva') {

                // Bloquear el usuario para evitar descuentos simultáneos.
                $usuario = User::whereKey(auth()->id())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($usuario->puntos < 1) {
                    throw ValidationException::withMessages([
                        'puntos' => 'No tienes puntos suficientes para participar en esta jornada exclusiva. Habla con el organizador para obtener más puntos.',
                    ]);
                }

                // Descontar exactamente un punto.
                $usuario->decrement('puntos', 1);

                // Registrar el movimiento en el historial.
                MovimientoPunto::create([
                    'user_id' => $usuario->id,
                    'administrador_id' => null,
                    'cantidad' => -1,
                    'tipo' => 'consumo',
                    'motivo' => 'Participación en jornada exclusiva: '
                        . ($jornada->nombre ?? 'Jornada #' . $jornada->id),
                ]);
            }

            // Crear la participación única del usuario.
            $participacion = Participacion::create([
                'jornada_id' => $jornada->id,
                'user_id' => auth()->id(),
            ]);

            // Guardar todas las respuestas.
            foreach ($partidos as $item) {

                $participacion->respuestas()->create([
                    'partido_id' => $item->partido_id,
                    'respuesta' => $respuestas[$item->partido_id],
                    'acerto' => null,
                ]);
            }
        });

        return redirect()
            ->route('pronosticos.show', $jornada)
            ->with('success', '¡Tus pronósticos fueron registrados correctamente!');
    }
}
