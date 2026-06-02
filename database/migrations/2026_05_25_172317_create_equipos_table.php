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
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();

            $table->string('correlativo_TI')->unique();

            $table->foreignId('tipo_equipo_id')
                ->constrained('tipos_equipo')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('marca');

            $table->string('modelo');

            $table->string('serie')->unique();

            $table->enum('estado',[
                'Disponible',
                'Asignado',
                'Mantenimiento',
                'Dañado'
            ])->default('Disponible');

            $table->text('descripcion')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
