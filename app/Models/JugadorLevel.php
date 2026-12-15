<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JugadorLevel extends Model
{
    use HasFactory;
      protected $table = 'jugador_level';

    protected $fillable = [
        'user_id',
        'level',
    ];

    protected $casts = [
        'level' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

   
}
