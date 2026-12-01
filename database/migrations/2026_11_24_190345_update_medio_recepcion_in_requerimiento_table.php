<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Normalizar registros antiguos que no coincidan con los 3 valores permitidos
        DB::table('requerimiento')
            ->whereNotIn('medioRecepcion', ['whatsapp', 'correo', 'telefono'])
            ->orWhereNull('medioRecepcion')
            ->update(['medioRecepcion' => 'correo']);

        // 2. Cambiar el tipo de columna a ENUM con los 3 valores exactos
        Schema::table('requerimiento', function (Blueprint $table) {
            $table->enum('medioRecepcion', ['whatsapp', 'correo', 'telefono'])
                  ->default('correo')
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('requerimiento', function (Blueprint $table) {
            $table->string('medioRecepcion', 50)->nullable()->change();
        });
    }
};