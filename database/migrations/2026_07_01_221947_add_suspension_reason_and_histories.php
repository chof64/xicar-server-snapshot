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
        Schema::table('users', function (Blueprint $table) {
            $table->text('suspension_reason')->nullable()->after('suspended_until');
        });

        Schema::create('suspension_histories', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->text('reason');
            $table->integer('duration_days');
            $table->timestamp('suspended_until');
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suspension_histories');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('suspension_reason');
        });
    }
};
