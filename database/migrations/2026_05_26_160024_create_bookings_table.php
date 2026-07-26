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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_profile_id')->index();
            $table->unsignedBigInteger('driver_profile_id')->index()->nullable();
            $table->enum('status', ['pending', 'scheduled', 'in_progress', 'completed', 'cancelled', 'no_driver_found'])->default('pending');

            $table->decimal('pickup_latitude', 10, 7);
            $table->decimal('pickup_longitude', 10, 7);
            $table->string('pickup_place_id')->nullable()->index();

            $table->decimal('dropoff_latitude', 10, 7);
            $table->decimal('dropoff_longitude', 10, 7);
            $table->string('dropoff_place_id')->nullable()->index();

            $table->timestamp('scheduled_at')->nullable();

            $table->decimal('fare', 14, 2);

            $table->enum('cancelled_by', ['user', 'driver', 'system'])->nullable();
            $table->text('cancellation_reason')->nullable();

            $table->timestamp('booking_accepted_at')->nullable();
            $table->timestamp('trip_started_at')->nullable();
            $table->timestamp('trip_ended_at')->nullable();

            $table->enum('service_type', ['four-wheels', 'two-wheels']);
            $table->unsignedBigInteger('vehicle_id')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
