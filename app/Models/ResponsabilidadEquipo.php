<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResponsabilidadEquipo extends Model
{
    protected $table='responsabilidad_equipos';
     protected $fillable=[
        'numero_documento',
        'fecha',
        'empleado_id',
        'firma_colaborador',
        'firma_entregado',
        'firma_autorizado'
    ];

    public function empleado()
    {
        return $this->belongsTo(
            Empleado::class,
            'empleado_id'
        );
    }

    public function equipos()
    {
        return $this->belongsToMany(
            Equipo::class,
            'detalle_constancias',
            'responsabilidad_equipos_id',
            'equipo_id'
        )
        ->withPivot(
            'estado_entrega',
            'observacion'
        )
        ->withTimestamps();
    }
}
