<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Renombra la forma 'Bolitas_duras' a 'Trozos_duros' en los registros existentes.
     */
    public function up(): void
    {
        DB::table('deposiciones')
            ->where('forma', 'Bolitas_duras')
            ->update(['forma' => 'Trozos_duros']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('deposiciones')
            ->where('forma', 'Trozos_duros')
            ->update(['forma' => 'Bolitas_duras']);
    }
};
