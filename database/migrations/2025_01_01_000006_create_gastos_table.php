<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('descripcion');
            $table->enum('tipo', ['servicios', 'compras', 'ayuda_social', 'mantenimiento', 'otro'])->default('otro');
            $table->decimal('monto', 12, 2);
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->onDelete('set null');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->text('notas')->nullable();
            $table->timestamps();
            $table->index('fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gastos');
    }
};
