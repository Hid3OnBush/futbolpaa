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
        Schema::create('goles', function (Blueprint $table) {
            $table->id();
            $table->integer('minuto');
            $table->enum('tipo', ['Jugada', 'Penal', 'Tiro Libre','Autogol']);
            $table->foreignId('fk_jugador')->constrained('jugadores');
            $table->foreignId('fk_partido')->constrained('partidos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goles');
    }
};
