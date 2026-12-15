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
        Schema::create('banners', function (Blueprint $table) {
              $table->id();

            $table->string('texto_principal')->nullable();
            $table->string('texto_secundario')->nullable();
            $table->text('parrafo')->nullable();

            $table->string('texto_boton')->nullable();
            $table->string('url_boton')->nullable();

            $table->string('imagen')->nullable();

            $table->boolean('activar_boton')->default(1);

            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
