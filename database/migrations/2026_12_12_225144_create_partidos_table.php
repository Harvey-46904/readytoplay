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

            $table->foreignId('torneo_id')
                ->constrained('torneos')
                ->onDelete('cascade');

            $table->foreignId('equipo_local_id')
                ->constrained('equipos')
                ->onDelete('cascade');

            $table->foreignId('equipo_visitante_id')
                ->constrained('equipos')
                ->onDelete('cascade');

            $table->dateTime('fecha_hora');

            $table->string('lugar')->nullable();
            $table->unsignedInteger('goles_local')->default(0);
            $table->unsignedInteger('goles_visitante')->default(0);
            $table->enum('estado', [
                'programado',
                'en_juego',
                'finalizado',
                'cancelado',
            ])->default('programado');

            $table->boolean('status')->default(1);

            $table->timestamps();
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
