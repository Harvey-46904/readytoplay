<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('movimientos_puntos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('administrador_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Positivo = recibe puntos. Negativo = gasta puntos.
            $table->integer('cantidad');

            $table->string('tipo', 30);
            $table->string('motivo', 150)->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('movimientos_puntos');
    }
};