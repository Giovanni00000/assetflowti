<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoEquipo extends Model
{
    protected $table='movimientos_equipos';

    protected $fillable=[
        'equipo_id',
        'empleado_id',
        'tipo_movimiento',
        'fecha',
        'descripcion'
    ];

    public function empleado()
    {
        return $this->belongsTo(
            Empleado::class,
            'empleado_id'
        );
    }

    public function equipo()
    {
        return $this->belongsTo(
            Equipo::class,
            'equipo_id'
        );
    }
}