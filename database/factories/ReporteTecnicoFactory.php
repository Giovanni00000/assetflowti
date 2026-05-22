<?php

namespace Database\Factories;

use App\Models\ReporteTecnico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReporteTecnico>
 */
class ReporteTecnicoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fecha_reporte' => $this->faker->date(),
            'codigo_empleado' => $this->faker->numerify('EMP###'),
            'nombre_empleado' => $this->faker->name(),
            'centro_costo' => $this->faker->numerify('CC###'),
            'departamento' => $this->faker->word(),
            'equipo' => $this->faker->word(),
            'marca' => $this->faker->word(),
            'modelo' => $this->faker->word(),
            'serie' => $this->faker->numerify('SN########'),
            'sociedad' => $this->faker->word(),
            'tecnico_responsable' => $this->faker->name(),
            'correlativo_ti' => $this->faker->numerify('TICKET-####'),
            'numero_activo' => $this->faker->numerify('AF-####'),
            'requiere_cambio' => $this->faker->word() === 'Si' ? 'Si' : 'No', // Genera aleatoriamente "Si" o "No"  
            'detalle_problema' => $this->faker->sentence(),
            'detalle_solucion' => $this->faker->sentence(),
        ];
    }
}
