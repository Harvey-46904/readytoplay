<?php
namespace App\Http\Controllers;

use App\Models\EscuelasArbitros;
use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Partido;
class VistasController extends Controller
{
    public function escuela($id)
    {
        $arbitros = EscuelasArbitros::with('user')
            ->where('escuela_id', $id)
            ->get();

        $section = 'arbitosescuela';

        return view('theme::settings.index', compact(
            'section',
            'arbitros'
        ));
    }
    public function torneo($slug)
    {
        $torneo = Torneo::where('slug', $slug)
            ->firstOrFail();
        $equipos = Equipo::where('torneo_id', $torneo->id)
            ->get();
          $partidos = Partido::with([
            'equipoLocal',
            'equipoVisitante'
        ])
        ->where('torneo_id', $torneo->id)
        ->where('status', 1)
        ->orderBy('fecha_hora', 'asc')
        ->get()
        ->groupBy(function ($partido) {
            return $partido->fecha_hora->format('Y-m-d');
        });
        return view('theme::torneoindividual', compact(
            
            'torneo'
            ,'equipos',
            'partidos'
        ));
    }
    public function equipo_jugadores($id)
    {
        $equipo = Equipo::findOrFail($id);
        $torneo = $equipo->torneo()->select('torneos.nombre')->first();
        $jugadores = $equipo->jugadores()->select('users.name', 'users.avatar')->get();
       
        
       
        return view('theme::jugadoresequipo', compact(
            'equipo',
            'jugadores',
            'torneo'
        ));
    }

    public function partidolive($partido)
    {
     $equipo = Partido::with([
        'torneo',
        'equipoLocal.jugadores',
        'equipoVisitante.jugadores'
    ])->findOrFail($partido);

    $mensaje = 'Partido en vivo';

    return view('theme::partidolive', compact('partido', 'mensaje', 'equipo'));
    }
}
