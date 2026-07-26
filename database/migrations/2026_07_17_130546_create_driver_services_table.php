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
        Schema::create('driver_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_profile_id')->index();
            $table->enum('service_type', ['two-wheels', 'four-wheels']);
            $table->decimal('rating', 3, 2)->nullable();
            $table->integer('reputation')->default(100);
            $table->timestamp('suspended_until')->nullable();
            $table->mediumText('suspended_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_services');
    }
};
