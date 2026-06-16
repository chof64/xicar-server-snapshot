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
        DB::statement("
            ALTER TABLE payments
            DROP CONSTRAINT payments_status_check
        ");

        DB::statement("
            UPDATE payments
            SET status = 'cancelled'
            WHERE status = 'canceled';
        ");

        DB::statement("
            ALTER TABLE payments
            ADD CONSTRAINT payments_status_check
            CHECK (status IN ('pending', 'completed', 'cancelled'));
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE payments
            DROP CONSTRAINT payments_status_check
        ");

        DB::statement("
            UPDATE payments
            SET status = 'canceled'
            WHERE status = 'cancelled';
        ");

        DB::statement("
            ALTER TABLE payments
            ADD CONSTRAINT payments_status_check
            CHECK (status IN ('pending', 'completed', 'canceled'));
        ");
    }
};
