<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jornada extends Model
{
    use HasFactory;

    protected $table = 'jornadas';

    protected $fillable = [
        'torneo_id',
        'fecha',
        'estado',
        'nombre',
    'premio',
        'activada_at',
        'cerrada_at',
        'ganador_participacion_id',
    'sorteada_at',
    'tipo'
    ];

    protected $casts = [
        'fecha' => 'date',
        'activada_at' => 'datetime',
        'cerrada_at' => 'datetime',
        'sorteada_at' => 'datetime',
    ];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    public function jornadaPartidos()
    {
        return $this->hasMany(JornadaPartido::class);
    }

    public function participaciones()
    {
        return $this->hasMany(Participacion::class);
    }
}