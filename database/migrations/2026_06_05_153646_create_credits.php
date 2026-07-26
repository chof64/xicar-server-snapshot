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
        Schema::create('credits', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id')->unique();
            $table->decimal('balance', 14, 2)->default(0.00);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('credit_ledgers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('credit_id')->index();
            $table->morphs('ledgerable');
            $table->string('transaction_type');
            $table->decimal('debit', 14, 2)->default(0.00);
            $table->decimal('credit', 14, 2)->default(0.00);
            $table->decimal('running_balance', 14, 2);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credits');
        Schema::dropIfExists('credit_ledgers');
    }
};
