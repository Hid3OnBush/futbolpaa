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
        Schema::create('participaciones', function (Blueprint $table) {
            $table->id();
            $table->integer('titular');
            $table->integer('minutos_entrada');
            $table->integer('minutos_salida');
            $table->foreignId('fk_jugador')->constrained('jugadores');
            $table->foreignId('fk_partido')->constrained('partidos');
            $table->unique(['fk_partido', 'fk_jugador']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participaciones');
    }
};
