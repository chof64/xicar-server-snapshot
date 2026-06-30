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
            $table->string('customer_id');
            $table->string('driver_id')->nullable();
            $table->enum('status', ['pending', 'scheduled', 'in_progress', 'completed', 'canceled', 'no_driver_found'])->default('pending');

            $table->decimal('pickup_latitude', 10, 7);
            $table->decimal('pickup_longitude', 10, 7);
            $table->string('pickup_place_id')->nullable()->index();

            $table->decimal('dropoff_latitude', 10, 7);
            $table->decimal('dropoff_longitude', 10, 7);
            $table->string('dropoff_place_id')->nullable()->index();

            $table->dateTime('scheduled_at')->nullable();

            $table->decimal('fare', 14, 2);

            $table->enum('cancelled_by', ['user', 'driver'])->nullable();
            $table->text('cancellation_reason')->nullable();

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
