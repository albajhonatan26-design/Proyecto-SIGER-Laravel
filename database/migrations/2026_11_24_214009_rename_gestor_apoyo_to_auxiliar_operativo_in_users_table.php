<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Incluir temporalmente 'gestor_apoyo', 'client' y 'cliente' junto a 'auxiliar_operativo'
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'gestor_apoyo', 'auxiliar_operativo', 'client', 'cliente', 'developer', 'leader') NOT NULL");

        // 2. Migrar los registros existentes a 'auxiliar_operativo'
        DB::table('users')
            ->whereIn('role', ['gestor_apoyo', 'client', 'cliente'])
            ->update(['role' => 'auxiliar_operativo']);

        // 3. Dejar el ENUM final limpio con los roles vigentes
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'auxiliar_operativo', 'developer', 'leader') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'gestor_apoyo', 'auxiliar_operativo', 'developer', 'leader') NOT NULL");

        DB::table('users')
            ->where('role', 'auxiliar_operativo')
            ->update(['role' => 'gestor_apoyo']);

        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'gestor_apoyo', 'developer', 'leader') NOT NULL");
    }
};