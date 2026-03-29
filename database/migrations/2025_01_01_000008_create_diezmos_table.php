<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diezmos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('nombre_miembro');
            $table->string('dui')->nullable();
            $table->decimal('monto_semana_1', 12, 2)->default(0);
            $table->decimal('monto_semana_2', 12, 2)->default(0);
            $table->decimal('monto_semana_3', 12, 2)->default(0);
            $table->decimal('monto_semana_4', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->onDelete('set null');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->text('notas')->nullable();
            $table->timestamps();
            $table->index('fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diezmos');
    }
};
