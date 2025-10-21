<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto_NCJ extends Model
{
    use HasFactory;
    /**
     * La tabla asociada al modelo.
     */
    protected $table = 'productos';  // Asociado a la tabla 'productos'

    /**
     * Los atributos que son asignables en masa.
     * Esto previene inyecciones masivas no deseadas.
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
    ];
}
