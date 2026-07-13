<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\CreditCampaign;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE credit_campaigns DROP CONSTRAINT IF EXISTS credit_campaigns_trigger_type_check");
        DB::statement("ALTER TABLE credit_campaigns ADD CONSTRAINT credit_campaigns_trigger_type_check CHECK (trigger_type::text = ANY (ARRAY['signup'::character varying, 'login'::character varying, 'driver_approval'::character varying]::text[]))");
        
        DB::table('users')
            ->where('role', 'driver')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('driver_profiles')
                    ->whereColumn('driver_profiles.user_id', 'users.user_id')
                    ->whereExists(function ($subQuery) {
                        $subQuery->select(DB::raw(1))
                            ->from('driver_applications')
                            // Note: verify if the foreign key is driver_profile_id or user_id
                            ->whereColumn('driver_applications.driver_profile_id', 'driver_profiles.id'); 
                    });
            })
            ->update(['role' => 'customer']);

        DB::table('credit_campaigns')
            ->where('name', 'Beta Test Reward')
            ->update(['trigger_type' => 'driver_approval']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('credit_campaigns')
            ->where('name', 'Beta Test Reward')
            ->update(['trigger_type' => 'signup']);

        DB::statement("ALTER TABLE credit_campaigns DROP CONSTRAINT IF EXISTS credit_campaigns_trigger_type_check");
        DB::statement("ALTER TABLE credit_campaigns ADD CONSTRAINT credit_campaigns_trigger_type_check CHECK (trigger_type::text = ANY (ARRAY['signup'::character varying, 'login'::character varying]::text[]))");
    }
};
