<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RespuestaPronostico extends Model
{
    use HasFactory;

    protected $table = 'respuestas_pronostico';

    protected $fillable = [
        'participacion_id',
        'partido_id',
        'respuesta',
        'acerto',
    ];

    protected $casts = [
        'acerto' => 'boolean',
    ];

    public function participacion()
    {
        return $this->belongsTo(Participacion::class);
    }

    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }
}