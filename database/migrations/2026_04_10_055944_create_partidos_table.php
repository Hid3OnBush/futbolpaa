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
        Schema::create('partidos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('clima_partido',50)->nullable();
            $table->foreignId('fk_equipo_local')->constrained('equipos');
            $table->foreignId('fk_equipo_visitante')->constrained('equipos');
            $table->foreignId('fk_estadio')->constrained('estadios');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};
