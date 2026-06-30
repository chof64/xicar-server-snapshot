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
        Schema::create('credit_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('amount', 14, 2);
            $table->enum('trigger_type', ['signup', 'login']);
            $table->enum('target_role', ['all', 'customer', 'driver']);
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('campaign_redemptions', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->unsignedBigInteger('campaign_id');
            $table->unique(['user_id', 'campaign_id']);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_campaigns');
        Schema::dropIfExists('campaign_redemptions');
    }
};
