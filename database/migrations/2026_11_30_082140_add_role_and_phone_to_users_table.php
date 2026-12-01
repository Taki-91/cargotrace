<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', [
                    'administrator',
                    'operator',
                    'customer'
                ])->default('customer')->after('password');
            });
        }

        if (!Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone', 30)->nullable()->after('role');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data dan struktur
        // users yang sudah ada tetap aman.
    }
};
