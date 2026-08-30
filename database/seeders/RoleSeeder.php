<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Role::firstOrCreate([
            'name' => 'superAdmin',
            'display_name' => 'super_admin',
            'description' => 'all permission',
        ]);

        Role::firstOrCreate([
            'name' => 'ceo',
            'display_name' => 'CEO',
            'description' => 'owner',
        ]);

        Role::firstOrCreate([
            'name' => 'employee',
            'display_name' => 'Employee',
            'description' => 'work based on project',

        ]);

        Role::firstOrCreate([
            'name' => 'HR',
            'display_name' => 'HR_Manager',
            'description' => 'manages employees',
        ]);

        Role::firstOrCreate([
            'name' => 'Project_Manager',
            'display_name' => 'Project manager',
            'description' => 'manages project',
        ]);

        Role::firstOrCreate([
            'name' => 'TL',
            'display_name' => 'Team Lead',
            'description' => 'manages a  team',
        ]);

        Role::firstOrCreate([
            'name' => 'SystemAdmin',
            'display_name' => ' system Admin',
            'description' => 'manages system',
        ]);
        Role::firstOrCreate([
            'name' => 'Client',
            'display_name' => 'client',
            'description' => 'client',
        ]);
    }
}
