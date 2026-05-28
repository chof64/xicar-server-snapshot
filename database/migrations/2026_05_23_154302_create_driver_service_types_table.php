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
        Schema::create('driver_service_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('base_cost', 12, 2);
            $table->decimal('cost_per_meter', 12, 2);
            $table->decimal('cost_per_second', 12, 2);
            $table->integer('minimum_billable_meters');
            $table->integer('minimum_billable_time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_service_types');
    }
};
