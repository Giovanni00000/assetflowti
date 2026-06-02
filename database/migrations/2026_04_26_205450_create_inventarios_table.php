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
        Schema::create('inventarios', function (Blueprint $table) {
            $table->id();
            $table->string('CIA');
            $table->string('Centro');
            $table->string('Area');
            $table->string('Tipo_Equipo');
            $table->string('Marca');
            $table->string('Modelo');
            $table->string('Serie');
            $table->integer('Correlativo');
            $table->string('Activo');
            $table->date('Fin_Garantia');
            $table->string('Host_Name');
            $table->string('Empleado_Asignado');
            $table->string('Equipo_Alquilado');
            $table->string('Estado');
            $table->string('Mantenimiento_Por');
            $table->date('Fecha_Mantenimiento');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventarios');
    }
};
