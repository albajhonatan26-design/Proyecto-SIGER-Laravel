<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Incluir temporalmente 'client' y 'cliente' junto a 'gestor_apoyo' en el ENUM
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'client', 'cliente', 'gestor_apoyo', 'developer', 'leader') NOT NULL");

        // 2. Migrar los registros existentes de client/cliente a gestor_apoyo
        DB::table('users')
            ->whereIn('role', ['client', 'cliente'])
            ->update(['role' => 'gestor_apoyo']);

        // 3. Dejar el ENUM final únicamente con los roles internos vigentes
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'gestor_apoyo', 'developer', 'leader') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'client', 'gestor_apoyo', 'developer', 'leader') NOT NULL");

        DB::table('users')
            ->where('role', 'gestor_apoyo')
            ->update(['role' => 'client']);

        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin', 'client', 'developer', 'leader') NOT NULL");
    }
};