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
            ALTER TABLE bookings
            DROP CONSTRAINT bookings_status_check
        ");

        DB::statement("
            UPDATE bookings
            SET status = 'cancelled'
            WHERE status = 'canceled';
        ");

        DB::statement("
            ALTER TABLE bookings
            ADD CONSTRAINT bookings_status_check
            CHECK (status IN ('pending', 'scheduled', 'in_progress', 'completed', 'cancelled', 'no_driver_found'));
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE bookings
            DROP CONSTRAINT bookings_status_check
        ");

        DB::statement("
            UPDATE bookings
            SET status = 'canceled'
            WHERE status = 'cancelled';
        ");

        DB::statement("
            ALTER TABLE bookings
            ADD CONSTRAINT bookings_status_check
            CHECK (status IN ('pending', 'scheduled', 'in_progress', 'completed', 'canceled', 'no_driver_found'));
        ");
    }
};
