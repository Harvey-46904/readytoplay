<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Wave\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'verification_code',
        'verified',
        'trial_ends_at',
        'documento',
        'celular'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'trial_ends_at' => 'datetime',
    ];

    public function equipos()
{
    return $this->belongsToMany(
        Equipo::class,
        'equipo_jugador',
        'user_id',
        'equipo_id'
    );
}

public function scopeJugadores($query)
{
    return $query->whereIn('users.id', function ($subquery) {
        $subquery->select('user_id')
            ->from('user_roles')
            ->where('role_id', 7);
    });
}

public function movimientosPuntos()
{
    return $this->hasMany(
        MovimientoPunto::class,
        'user_id'
    );
}
}
