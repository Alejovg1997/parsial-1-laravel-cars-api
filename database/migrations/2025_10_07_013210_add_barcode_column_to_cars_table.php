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
        Schema::table('cars', function (Blueprint $table) {
            // Agregar columna barcode de tipo string SIN valor por defecto
            $table->string('barcode')->nullable()->comment('Código de barras del vehículo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            // Eliminar la columna barcode al hacer rollback
            $table->dropColumn('barcode');
        });
    }
};
