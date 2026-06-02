<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoEquipo extends Model
{
    protected $table='tipos_equipo';

    protected $fillable=[
        'nombre'
    ];

    public function equipos()
    {
        return $this->hasMany(
            Equipo::class,
            'tipo_equipo_id'
        );
    }
}