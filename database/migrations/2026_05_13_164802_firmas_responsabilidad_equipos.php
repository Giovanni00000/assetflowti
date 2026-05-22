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
         Schema::table('responsabilidad_equipos', function (Blueprint $table) {
        $table->longText('firma_colaborador')->nullable();
        $table->longText('firma_entregadoTI')->nullable();
        $table->longtext('firma_autorizado')->nullable();
        
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('responsabilidad_equipos', function (Blueprint $table) {
            //
        });
    }
};
