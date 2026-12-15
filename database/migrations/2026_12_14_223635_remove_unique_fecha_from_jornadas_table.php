<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jornadas', function (Blueprint $table) {
            // Primero respaldamos la llave foránea.
            $table->index('torneo_id', 'jornadas_torneo_id_index');

            // Después eliminamos la restricción única.
            $table->dropUnique('jornadas_torneo_id_fecha_unique');
        });
    }

    public function down()
    {
        Schema::table('jornadas', function (Blueprint $table) {
            $table->dropIndex('jornadas_torneo_id_index');

            $table->unique(
                ['torneo_id', 'fecha'],
                'jornadas_torneo_id_fecha_unique'
            );
        });
    }
};
