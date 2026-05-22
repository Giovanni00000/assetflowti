<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReporteTecnico extends Model
{
    protected $fillable = [
        'fecha_reporte',
        'codigo_empleado',
        'nombre_empleado',
        'centro_costo',
        'departamento',
        'sociedad',
        'equipo',
        'marca',
        'modelo',
        'serie',
        'tecnico_responsable',
        'numero_activo',
        'requiere_cambio',
        'correlativo_ti',
        'detalle_problema',
        'detalle_solucion',
        'firma_jefesoporte',
        'firma_jefeinfraestructura',
    ];
}
