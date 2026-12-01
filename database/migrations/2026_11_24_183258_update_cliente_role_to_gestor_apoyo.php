<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registro_requerimientos', function (Blueprint $table) {
            // Se recomienda string(150) para soportar tanto un correo (Gmail) como un número de contacto
            $table->string('contacto_cliente', 150)
                  ->nullable()
                  ->after('descripcion') // Ajusta según el orden de tus columnas
                  ->comment('Correo electrónico (Gmail) o teléfono de contacto del cliente');
        });
    }

    public function down(): void
    {
        Schema::table('registro_requerimientos', function (Blueprint $table) {
            $table->dropColumn('contacto_cliente');
        });
    }
};