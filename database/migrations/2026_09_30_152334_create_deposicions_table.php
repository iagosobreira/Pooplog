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
        Schema::create('deposiciones', function (Blueprint $table) {
            $table->id();

            // Clave foránea referenciando a la tabla users por defecto de Laravel
            $table->foreignId('id_usuario')
                ->constrained('users')
                ->onDelete('cascade');

            $table->date('dia');
            $table->time('hora');

            // Nivel de urgencia (ej. 1 a 5 o baja/media/alta)
            $table->unsignedTinyInteger('nivel_urgencia')->default(1);

            // Forma (ej. según la escala de Bristol: 1-7, o descripción corta)
            $table->string('forma', 50)->nullable();

            // Color de la deposición
            $table->string('color', 30)->nullable();

            // Notas o detalles adicionales
            $table->text('descripcion', 500)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deposiciones');
    }
};
