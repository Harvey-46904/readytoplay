<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partido extends Model
{
    protected $fillable = [
        'torneo_id',
        'equipo_local_id',
        'equipo_visitante_id',
        'fecha_hora',
        'goles_local',
        'goles_visitante',
        'lugar',
        'estado',
        'status',
        'faltas_local',
        'faltas_visitante',
        'esquinas_local',
        'esquinas_visitante',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
    ];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    public function equipoLocal()
    {
        return $this->belongsTo(Equipo::class, 'equipo_local_id');
    }

    public function equipoVisitante()
    {
        return $this->belongsTo(Equipo::class, 'equipo_visitante_id');
    }
    public function jornadas()
{
    return $this->belongsToMany(
        Jornada::class,
        'jornada_partidos',
        'partido_id',
        'jornada_id'
    )->withPivot('tipo_pronostico');
}
}
