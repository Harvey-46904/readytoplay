<?php
namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use App\Models\Torneo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PartidoController extends Controller
{
    public function create($torneo)
    {
        $torneo = Torneo::findOrFail($torneo);

        $equipos = Equipo::where('torneo_id', $torneo->id)
            ->get();

        return view('voyager::partidos.create', compact(
            'torneo',
            'equipos'
        ));
    }
    public function store(Request $request, $torneo)
    {
        $torneo = Torneo::findOrFail($torneo);

        $request->validate([
            'equipo_local_id'     => [
                'required',
                'different:equipo_visitante_id',
                Rule::exists('equipos', 'id')
                    ->where('torneo_id', $torneo->id),
            ],

            'equipo_visitante_id' => [
                'required',
                Rule::exists('equipos', 'id')
                    ->where('torneo_id', $torneo->id),
            ],

            'fecha_hora'          => 'required|date',
            'lugar'               => 'nullable|string|max:255',
        ]);

        Partido::create([
            'torneo_id'           => $torneo->id,
            'equipo_local_id'     => $request->equipo_local_id,
            'equipo_visitante_id' => $request->equipo_visitante_id,
            'fecha_hora'          => $request->fecha_hora,
            'lugar'               => $request->lugar,
            'goles_local'         => 0,
            'goles_visitante'     => 0,
            'estado'              => 'programado',
            'status'              => 1,
        ]);

        return redirect()
            ->route('admin.torneos.partidos.create', $torneo->id)
            ->with('success', '¡Partido programado correctamente!');
    }

    public function eventos($partido)
    {
        $partido = Partido::with([
            'torneo',
            'equipoLocal',
            'equipoVisitante',
        ])->findOrFail($partido);

        return view('voyager::partidos.eventos', compact('partido'));
    }
}
