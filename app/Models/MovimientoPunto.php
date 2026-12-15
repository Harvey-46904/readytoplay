<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovimientoPunto extends Model
{
    use HasFactory;

    protected $table = 'movimientos_puntos';

    protected $fillable = [
        'user_id',
        'administrador_id',
        'cantidad',
        'tipo',
        'motivo',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function administrador()
    {
        return $this->belongsTo(User::class, 'administrador_id');
    }
}