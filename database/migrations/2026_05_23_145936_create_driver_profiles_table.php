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
        Schema::create('driver_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->integer('driver_license_number');
            $table->string('ltfrb_case_number');
            $table->string('home_address');
            $table->string('city');
            $table->string('province');
            $table->integer('zip_code');

            $table->string('vehicle_type');
            $table->string('license_plate_number');
            $table->string('vehicle_color');
            $table->integer('body_number')->nullable();
            $table->date('vehicle_registration_date');

            $table->decimal('rating', 3, 2)->nullable();

            $table->unsignedBigInteger('driver_service_type_id')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_profiles');
    }
};
