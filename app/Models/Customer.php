<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerFactory> */
    use HasFactory;

    protected $fillable = [
        'id_cliente',
        'nombre',
        'total_compra',
        'puntos_acumulados',
        'puntos_reclamados',
        'total_puntos',
        'foto',
    ];
}
