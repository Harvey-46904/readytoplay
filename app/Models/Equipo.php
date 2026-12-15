<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Equipo extends Model
{
    use HasFactory;
    protected $table = 'equipos';

    protected $fillable = [
        'nombre',
        'logo',
        'informacion',
        'tecnico',
        'torneo_id',
    ];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }
public function users()
{
    return $this->belongsToMany(
        \App\Models\User::class,
        'equipo_jugador',
        'equipo_id',
        'user_id'
    )->whereHas('roles', function ($query) {
        $query->where('roles.id', 7);
    });
}
    public function jugadores(): BelongsToMany
    {
          return $this->belongsToMany(
        \App\Models\User::class,
        'equipo_jugador',
        'equipo_id',
        'user_id'
    )->whereHas('roles', function ($query) {
        $query->where('roles.id', 7);
    });
    }
     
    
}
