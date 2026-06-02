<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reporte_tecnicos', function (Blueprint $table) {
            $table->id();
             $table->date('fecha_reporte');

     $table->foreignId('empleado_id')
                ->constrained('empleados')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

    $table->foreignId('equipo_id')
                ->constrained('equipos')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

    //$table->string('centro_costo');

    //$table->string('departamento');

    //$table->string('equipo');

    //$table->string('marca');

    //$table->string('modelo');

    //$table->string('serie');

    //$table->string('sociedad');

    $table->string('tecnico_responsable');

    //$table->string('correlativo_ti');

    //$table->string('numero_activo');

    $table->enum('requiere_cambio', ['Si', 'No'])->default('No');

    $table->text('detalle_problema');

    $table->text('detalle_solucion');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reporte_tecnicos');
    }
};
