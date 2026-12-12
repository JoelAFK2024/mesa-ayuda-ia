<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('rol', ['solicitante', 'agente', 'tecnico', 'admin'])
                  ->default('solicitante')
                  ->after('password');
            $table->foreignId('area_id')
                  ->nullable()
                  ->after('rol')
                  ->constrained('areas')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['area_id']);
            $table->dropColumn(['rol', 'area_id']);
        });
    }
};
