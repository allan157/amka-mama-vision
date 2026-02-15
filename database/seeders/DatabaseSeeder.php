<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // First seed settings
            SettingsSeeder::class,
            
            // Then seed roles and permissions
            RolesAndPermissionsSeeder::class,
            
            // Finally create super admin and users
            PermissionSeeder::class,
        ]);
    }
}