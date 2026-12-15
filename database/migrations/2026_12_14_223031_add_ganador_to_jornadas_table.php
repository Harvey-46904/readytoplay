
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jornadas', function (Blueprint $table) {
            $table->foreignId('ganador_participacion_id')
                ->nullable()
                ->after('cerrada_at')
                ->constrained('participaciones')
                ->nullOnDelete();

            $table->timestamp('sorteada_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('jornadas', function (Blueprint $table) {
            $table->dropForeign(['ganador_participacion_id']);
            $table->dropColumn([
                'ganador_participacion_id',
                'sorteada_at'
            ]);
        });
    }
};
