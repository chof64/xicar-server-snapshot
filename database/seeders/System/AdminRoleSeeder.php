<?php

namespace Database\Seeders\System;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Role::firstOrCreate(['name' => 'Super Admin']);

        // $superAdmin = User::firstOrCreate(
        //     [
        //         'user_id' => 'ctQLLi0jQmOkeX99jSAGI4KG4qx1',
        //     ],
        //     [
        //         'first_name' => 'Ken',
        //         'last_name' => 'Motomitsu',
        //         'phone_number' => '00000',
        //         'role' => 'admin',
        //     ]
        // );

        // $superAdmin->assignRole('Super Admin');
    }
}
