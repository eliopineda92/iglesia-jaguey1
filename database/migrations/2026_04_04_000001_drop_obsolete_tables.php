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
        // Eliminar las tablas obsoletas (en orden inverso de dependencias)
        Schema::dropIfExists('diezmos');
        Schema::dropIfExists('ofrendas');
        Schema::dropIfExists('gastos');
        Schema::dropIfExists('ingresos');
        Schema::dropIfExists('departamentos');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No se puede revertir fácilmente, pero aquí está la estructura
        // En un caso real, se recrearía con los datos previos
    }
};
