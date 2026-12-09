<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("
            ALTER TABLE shipments
            MODIFY status ENUM(
                'CREATED',
                'BOOKED',
                'PICKED_UP',
                'IN_TRANSIT',
                'DELIVERED'
            ) NOT NULL DEFAULT 'CREATED'
        ");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("
            ALTER TABLE shipments
            MODIFY status ENUM(
                'CREATED',
                'BOOKED',
                'PICKED_UP',
                'DELIVERED'
            ) NOT NULL DEFAULT 'CREATED'
        ");
    }
};
