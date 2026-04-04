<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Eliminar movimientos de enero 2026
        DB::table('movimientos')->where('mes', 1)->where('anio', 2026)->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No hay forma de reversar la eliminación de datos
    }
};
