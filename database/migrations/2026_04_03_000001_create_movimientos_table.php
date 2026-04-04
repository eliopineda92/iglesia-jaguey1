<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('detalle'); // Ej: "OFRENDA DE HNO. JUAN MONRROY"
            $table->decimal('debe', 12, 2)->default(0); // Dinero que entra
            $table->decimal('haber', 12, 2)->default(0); // Dinero que sale
            $table->decimal('saldo', 12, 2)->default(0); // Saldo acumulado
            $table->enum('tipo', ['Ingreso', 'Egreso']); // Para clasificar
            $table->string('categoria')->nullable(); // Diezmo, Ofrenda, Compra, etc
            $table->integer('mes');
            $table->year('anio');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->index(['mes', 'anio']);
            $table->index('fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
