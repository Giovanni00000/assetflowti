<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReporteTecnico extends Model
{
    protected $table='reporte_tecnicos';

    protected $fillable=[
        'fecha_reporte',
        'empleado_id',
        'equipo_id',
        'tecnico_responsable',
        'requiere_cambio',
        'detalle_problema',
        'detalle_solucion',
        'firma_jefesoporte',
        'firma_jefeinfraestructura'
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
