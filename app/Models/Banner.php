<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;
     protected $table = 'banners';

    protected $fillable = [
        'texto_principal',
        'texto_secundario',
        'parrafo',
        'texto_boton',
        'url_boton',
        'imagen',
        'activar_boton',
        'status'
    ];

}
