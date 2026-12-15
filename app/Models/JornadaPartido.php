<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JornadaPartido extends Model
{
    use HasFactory;

    protected $table = 'jornada_partidos';

    protected $fillable = [
        'jornada_id',
        'partido_id',
        'tipo_pronostico',
    ];

    public function jornada()
    {
        return $this->belongsTo(Jornada::class);
    }

    public function partido()
    {
        return $this->belongsTo(Partido::class);
    }
}