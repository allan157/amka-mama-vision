<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Attendance Permissions
        $attendancePermissions = [
            [
                'name' => 'View Attendance',
                'slug' => 'view-attendance',
                'group' => 'Attendance',
                'description' => 'View attendance records',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Mark Attendance',
                'slug' => 'mark-attendance',
                'group' => 'Attendance',
                'description' => 'Mark attendance for activities',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Manage Attendance',
                'slug' => 'manage-attendance',
                'group' => 'Attendance',
                'description' => 'Edit and delete attendance records',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        foreach ($attendancePermissions as $permission) {
            // Check if permission already exists
            $exists = DB::table('permissions')
                ->where('slug', $permission['slug'])
                ->exists();
                
            if (!$exists) {
                DB::table('permissions')->insert($permission);
            }
        }

        // Assign to Super Admin (role_id = 1)
        $superAdminRoleId = 1;
        $permissionIds = DB::table('permissions')
            ->whereIn('slug', ['view-attendance', 'mark-attendance', 'manage-attendance'])
            ->pluck('id');

        foreach ($permissionIds as $permissionId) {
            // Check if assignment already exists
            $exists = DB::table('role_permission')
                ->where('role_id', $superAdminRoleId)
                ->where('permission_id', $permissionId)
                ->exists();
                
            if (!$exists) {
                DB::table('role_permission')->insert([
                    'role_id' => $superAdminRoleId,
                    'permission_id' => $permissionId,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);
            }
        }

        $this->command->info('Attendance permissions seeded successfully!');
    }
}