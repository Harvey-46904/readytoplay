<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partidos', function (Blueprint $table) {

            $table->unsignedInteger('faltas_local')->default(0);
            $table->unsignedInteger('faltas_visitante')->default(0);

            $table->unsignedInteger('esquinas_local')->default(0);
            $table->unsignedInteger('esquinas_visitante')->default(0);

        });
    }

    public function down(): void
    {
        Schema::table('partidos', function (Blueprint $table) {

            $table->dropColumn([
                'faltas_local',
                'faltas_visitante',
                'esquinas_local',
                'esquinas_visitante'
            ]);

        });
    }
};