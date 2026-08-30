<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Hash;
use Illuminate\Database\Seeder;

class AdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // creating super Admin
        $adminUser = User::firstOrCreate([
            'name' => 'super-admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        $role = Role::where('name', 'superAdmin')->firstOrFail();

        $ceoRole = Role::where('name', 'ceo')->firstOrFail();

        $ceoUser = User::firstOrCreate([
            'name' => 'ceo',
            'email' => 'ceo@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        // attach the super admin role
        if (! $adminUser->roles()->where('name', 'superAdmin')->exists()) {
            $adminUser->roles()->attach($role->id);

        }
        if (! $ceoUser->roles()->where('name', 'ceo')->exists()) {
            $ceoUser->roles()->attach($ceoRole->id);

        }

    }
}
