<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Kolom "role" sudah dibuat di migrasi add_username_role_to_users_table,
    // jadi di sini cukup menambah phone dan address (dilewati kalau sudah ada).
    public function up(): void
    {
        foreach (['phone', 'address'] as $kolom) {
            if (! Schema::hasColumn('users', $kolom)) {
                Schema::table('users', fn (Blueprint $table) => $table->string($kolom)->nullable());
            }
        }
    }

    public function down(): void
    {
        foreach (['phone', 'address'] as $kolom) {
            if (Schema::hasColumn('users', $kolom)) {
                Schema::table('users', fn (Blueprint $table) => $table->dropColumn($kolom));
            }
        }
    }
};
