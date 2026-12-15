<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use TCG\Voyager\Http\Controllers\VoyagerBaseController;

class EquipoController extends VoyagerBaseController
{
    private function validarJugadores(Request $request, $equipoId = null)
    {
        $campo = 'equipo_belongstomany_user_relationship';

        $jugadores = $request->input($campo, []);
        $torneoId = $request->input('torneo_id');

        if (!$request->exists('torneo_id') && $equipoId) {
            $torneoId = DB::table('equipos')
                ->where('id', $equipoId)
                ->value('torneo_id');
        }

        $validator = Validator::make($request->all(), [
            $campo => 'nullable|array',
            $campo . '.*' => 'integer|exists:users,id',
        ]);

        $validator->after(function ($validator) use (
            $jugadores,
            $torneoId,
            $equipoId,
            $campo
        ) {
            if (!$torneoId || empty($jugadores)) {
                return;
            }

            $jugadoresOcupados = DB::table('equipo_jugador')
    ->join(
        'equipos',
        'equipos.id',
        '=',
        'equipo_jugador.equipo_id'
    )
    ->join(
        'users',
        'users.id',
        '=',
        'equipo_jugador.user_id'
    )
    ->where('equipos.torneo_id', $torneoId)
    ->whereIn('equipo_jugador.user_id', $jugadores)
    ->when($equipoId, function ($query) use ($equipoId) {
        $query->where('equipos.id', '!=', $equipoId);
    })
    ->select(
        'users.name as jugador',
        'equipos.nombre as equipo'
    )
    ->get();

if ($jugadoresOcupados->isNotEmpty()) {

    $detalle = $jugadoresOcupados->map(function ($item) {
        return $item->jugador . ' pertenece al equipo ' . $item->equipo;
    })->implode('. ');

    $validator->errors()->add(
        $campo,
        'No se pueden registrar estos jugadores: ' . $detalle . '.'
    );
}
        });

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except($campo));
        }
    }

    public function store(Request $request)
    {
        $resultado = $this->validarJugadores($request);

        if ($resultado) {
            return $resultado;
        }

        return parent::store($request);
    }

    public function update(Request $request, $id)
    {
        $resultado = $this->validarJugadores($request, $id);

        if ($resultado) {
            return $resultado;
        }

        return parent::update($request, $id);
    }
}
