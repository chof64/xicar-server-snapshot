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
            $table->unsignedBigInteger('user_id');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('address');
            $table->integer('zip_code');
            $table->unsignedBigInteger('profile_image_attachment_id');

            $table->integer('ltfrb_case_number');
            $table->unsignedBigInteger('ltfrb_image_attachment_id');

            $table->string('license_number');
            $table->string('license_plate');
            $table->unsignedBigInteger('license_image_attachment_id');

            $table->string('vehicle_color');
            $table->string('vehicle_brand');
            $table->unsignedBigInteger('driver_service_type_id');

            $table->date('vehicle_registration_date');
            $table->date('vehicle_expiration_date');
            $table->unsignedBigInteger('vehicle_image_attachment_id');
            $table->unsignedBigInteger('orcr_image_attachment_id');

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
