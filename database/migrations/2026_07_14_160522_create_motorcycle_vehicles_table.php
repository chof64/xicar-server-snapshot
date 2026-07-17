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
        Schema::create('motorcycle_vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_application_id');
            $table->unsignedBigInteger('parent_vehicle_id')->nullable();
            $table->string('ltfrb_case_number');
            $table->string('vehicle_type');
            $table->string('license_plate_number');
            $table->string('vehicle_color');
            $table->date('vehicle_registration_date');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->mediumText('comment')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motorcycle_vehicles');
    }
};
