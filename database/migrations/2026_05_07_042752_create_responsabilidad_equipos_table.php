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
        Schema::create('responsabilidad_equipos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_documento')->nullable();
            $table->date('fecha');
    //$table->string('equipo');
    //$table->integer('cantidad')->default(1);

    //$table->string('marca_modelo');
    //$table->string('serie_mac');

    //$table->string('correlativo_ti');
    //ESTE CAMPO DE OBSERVACION ESTABA COMENTADO,LO DESCOMENTE PORQUE EN LA TABLA TENGO UN CAMPO CREADO MANUALMENTE
    $table->string('observacion')->nullable();
     $table->foreignId('empleado_id')
                ->constrained('empleados')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
    //$table->string('nombre_empleado');
    //$table->date('fecha_contratacion');

    $table->string('puesto');

    $table->string('ubicacion');

    $table->string('identidad_empleado');

    $table->string('lugar_firma');

    $table->date('fecha_firma');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responsabilidad_equipos');
    }
};
