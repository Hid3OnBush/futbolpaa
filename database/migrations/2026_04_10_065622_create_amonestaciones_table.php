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
        Schema::create('amonestaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fk_partido')->constrained('partidos');
            $table->foreignId('fk_jugador')->constrained('jugadores');
            $table->enum('tipo_tarjeta', ['Amarilla', 'Roja']);
            $table->integer('minuto');
            $table->string('motivo')->nullable();
            $table->string('sancion')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amonestaciones');
    }
};
