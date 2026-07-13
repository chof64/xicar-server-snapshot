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
        DB::transaction(function () {
            $duplicatedUserIds = DB::table('driver_profiles')
                ->select('user_id')
                ->groupBy('user_id')
                ->havingRaw('COUNT(*) > 1')
                ->pluck('user_id');


            foreach ($duplicatedUserIds as $userId) {
                $profiles = DB::table('driver_profiles')
                    ->where('user_id', $userId)
                    ->orderByDesc('id')
                    ->get();

                $profilesToDelete = $profiles->skip(1);
                foreach ($profilesToDelete as $profile) {
                    DB::table('attachments')
                        ->where('attachmentable_type', 'App\Models\DriverProfile')
                        ->where('attachmentable_id', $profile->id)
                        ->delete();
                    DB::table('driver_applications')
                        ->where('driver_profile_id', $profile->id)
                        ->delete();
                    DB::table('driver_profiles')
                        ->where('id', $profile->id)
                        ->delete();
                }
            }
        });

        Schema::table('driver_profiles', function (Blueprint $table) {
            $table->unique('user_id');
        });

        Schema::table('driver_applications', function (Blueprint $table) {
            $table->unique('driver_profile_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('driver_profiles', function (Blueprint $table) {
            $table->dropUnique('user_id');
        });

        Schema::table('driver_applications', function (Blueprint $table) {
            $table->dropUnique('driver_profile_id');
        });
    }
};
