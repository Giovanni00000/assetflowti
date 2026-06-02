<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleConstancia extends Model
{
    protected $table='detalle_constancias';

    protected $fillable=[
        'constancia_id',
        'equipo_id',
        'estado_entrega',
        'observacion'
    ];

    public function constancia()
    {
        return $this->belongsTo(
            ResponsabilidadEquipo::class,
            'constancia_id'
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