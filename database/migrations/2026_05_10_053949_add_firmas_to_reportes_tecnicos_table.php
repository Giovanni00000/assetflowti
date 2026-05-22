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
        Schema::table('reporte_tecnicos', function (Blueprint $table) {
        $table->longText('firma_jefesoporte')->nullable();
        $table->longText('firma_jefeinfraestructura')->nullable();
        
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reporte_tecnicos', function (Blueprint $table) {
            //
        });
    }
};
