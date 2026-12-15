<?php

namespace App\Services;

use App\Models\Partido;
use App\Models\RespuestaPronostico;

class EvaluarPronosticos
{
    public function evaluar(Partido $partido)
    {
        // No evaluar partidos que todavía no han finalizado.
        if ($partido->estado !== 'finalizado') {
            return;
        }

        $respuestas = RespuestaPronostico::where(
            'partido_id',
            $partido->id
        )->get();

        foreach ($respuestas as $respuesta) {

            $tipo = $respuesta->participacion
                ->jornada
                ->jornadaPartidos()
                ->where('partido_id', $partido->id)
                ->value('tipo_pronostico');

            if ($tipo === 'ganador') {

                if ($partido->goles_local > $partido->goles_visitante) {
                    $resultadoReal = 'local';
                } elseif ($partido->goles_local < $partido->goles_visitante) {
                    $resultadoReal = 'visitante';
                } else {
                    $resultadoReal = 'empate';
                }

            } elseif ($tipo === 'goles_paridad') {

                $totalGoles = $partido->goles_local
                    + $partido->goles_visitante;

                $resultadoReal = $totalGoles % 2 === 0
                    ? 'par'
                    : 'impar';

            } else {
                continue;
            }

            $respuesta->update([
                'acerto' => $respuesta->respuesta === $resultadoReal,
            ]);
        }
    }
}