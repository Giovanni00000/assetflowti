<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $table='empleados';

    protected $fillable=[
        'codigo_empleado',
        'nombre',
        'identidad',
        'fecha_contratacion',
        'puesto_id',
        'departamento_id'
    ];

    public function departamento()
    {
        return $this->belongsTo(
            Departamento::class,
            'departamento_id'
        );
    }

    public function puesto()
    {
        return $this->belongsTo(
            Puesto::class,
            'puesto_id'
        );
    }

    public function constancias()
    {
        return $this->hasMany(
            ResponsabilidadEquipo::class,
            'empleado_id'
        );
    }

    public function reportes()
    {
        return $this->hasMany(
            ReporteTecnico::class,
            'empleado_id'
        );
    }

    public function movimientos()
    {
        return $this->hasMany(
            MovimientoEquipo::class,
            'empleado_id'
        );
    }
}