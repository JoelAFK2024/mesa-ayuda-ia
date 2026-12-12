<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidencias', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->foreignId('tecnico_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('asunto', 150);
            $table->text('descripcion');
            $table->enum('estado', [
                'Registrada',
                'Pendiente de clasificación manual',
                'Asignada',
                'En atención',
                'Resuelta',
                'Cerrada',
            ])->default('Registrada');
            $table->decimal('confianza_nlp', 5, 4)->nullable();
            $table->boolean('clasificacion_automatica')->default(false);
            $table->text('solucion')->nullable();
            $table->dateTime('fecha_asignacion')->nullable();
            $table->dateTime('fecha_primera_atencion')->nullable();
            $table->dateTime('fecha_resolucion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidencias');
    }
};
