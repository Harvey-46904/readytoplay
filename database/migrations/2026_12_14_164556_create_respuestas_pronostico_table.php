<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respuestas_pronostico', function (Blueprint $table) {

            $table->id();

            $table->foreignId('participacion_id')
                ->constrained('participaciones')
                ->cascadeOnDelete();

            $table->foreignId('partido_id')
                ->constrained('partidos')
                ->cascadeOnDelete();

            $table->enum('respuesta', [
                'local',
                'empate',
                'visitante',
                'par',
                'impar'
            ]);

            $table->boolean('acerto')->nullable();

            $table->timestamps();

            $table->unique([
                'participacion_id',
                'partido_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respuestas_pronostico');
    }
};
