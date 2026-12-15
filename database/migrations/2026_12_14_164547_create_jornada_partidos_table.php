<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jornada_partidos', function (Blueprint $table) {

            $table->id();

            $table->foreignId('jornada_id')
                ->constrained('jornadas')
                ->cascadeOnDelete();

            $table->foreignId('partido_id')
                ->constrained('partidos')
                ->cascadeOnDelete();

            $table->enum('tipo_pronostico', [
                'ganador',
                'goles_paridad'
            ]);

            $table->timestamps();

            $table->unique(['jornada_id', 'partido_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jornada_partidos');
    }
};
