<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $table='equipos';

    protected $fillable=[
        'correlativo_TI',
        'tipo_equipo_id',
        'marca',
        'modelo',
        'serie',
        'estado',
        'descripcion'
    ];

    public function tipo()
    {
        return $this->belongsTo(
            TipoEquipo::class,
            'tipo_equipo_id'
        );
    }

    public function reportes()
    {
        return $this->hasMany(
            ReporteTecnico::class,
            'equipo_id'
        );
    }

    public function movimientos()
    {
        return $this->hasMany(
            MovimientoEquipo::class,
            'equipo_id'
        );
    }

    public function constancias()
    {
        return $this->belongsToMany(
            ResponsabilidadEquipo::class,
            'detalle_constancias',
            'equipo_id',
            'constancia_id',
            'responsabilidad_equipos_id'
        )
        ->withPivot(
            'estado_entrega',
            'observacion'
        )
        ->withTimestamps();
    }
}