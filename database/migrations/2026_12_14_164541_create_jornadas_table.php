
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jornadas', function (Blueprint $table) {

            $table->id();

            $table->foreignId('torneo_id')
                ->constrained('torneos')
                ->cascadeOnDelete();

            $table->date('fecha');

            $table->enum('estado', [
                'pendiente',
                'activa',
                'cerrada'
            ])->default('pendiente');

            $table->timestamp('activada_at')->nullable();

            $table->timestamp('cerrada_at')->nullable();

            $table->timestamps();

            $table->unique(['torneo_id', 'fecha']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jornadas');
    }
};
