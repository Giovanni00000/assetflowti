<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    /** @use HasFactory<\Database\Factories\InventarioFactory> */
    use HasFactory;

    

    protected $fillable = [
        'id',
        'CIA',
        'Centro',
        'Area',
        'Tipo_Equipo',
        'Marca',
        'Modelo',
        'Serie',
        'Correlativo',
        'Activo',
        'Fin_Garantia',
        'Host_Name',
        'Empleado_Asignado',
        'Equipo_Alquilado',
        'Estado',
        'Mantenimiento_Por',
        'Fecha_Mantenimiento'
    ];
}
