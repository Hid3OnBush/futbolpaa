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
        Schema::create('jugadores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 25);
            $table->string('s_nombre', 25)->nullable();
            $table->string('ap_pat', 25);
            $table->string('ap_mat', 25)->nullable();
            $table->enum('genero', ['M', 'F']);
            $table->date('fecha_nac');
            $table->string('nacionalidad', 30);
            $table->enum('puesto', ['Portero', 'Defensa', 'Mediocampista', 'Delantero','DT']);
            $table->foreignId('fk_equipo')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('fk_jefe')->nullable()->constrained('jugadores');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jugadores');
    }
};
