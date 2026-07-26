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
        Schema::create('driver_applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_profile_id')->index();
            $table->string('driver_license_number');
            $table->date('driver_license_expiration_date');
            $table->enum('status', ['pending', 're-approval', 'approved', 'rejected'])->default('pending');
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
        Schema::dropIfExists('driver_applications');
    }
};
