<?php
// database/seeders/RolesAndPermissionsSeeder.php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Create Permissions
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard', 'group' => 'Dashboard'],
            
            // Member Management
            ['name' => 'View Members', 'slug' => 'view-members', 'group' => 'Members'],
            ['name' => 'Create Members', 'slug' => 'create-members', 'group' => 'Members'],
            ['name' => 'Edit Members', 'slug' => 'edit-members', 'group' => 'Members'],
            ['name' => 'Delete Members', 'slug' => 'delete-members', 'group' => 'Members'],
            ['name' => 'Approve Members', 'slug' => 'approve-members', 'group' => 'Members'],
            ['name' => 'Export Members', 'slug' => 'export-members', 'group' => 'Members'],
            
            // Payment Management
            ['name' => 'View Payments', 'slug' => 'view-payments', 'group' => 'Payments'],
            ['name' => 'Record Payments', 'slug' => 'record-payments', 'group' => 'Payments'],
            ['name' => 'Verify Payments', 'slug' => 'verify-payments', 'group' => 'Payments'],
            ['name' => 'Export Payments', 'slug' => 'export-payments', 'group' => 'Payments'],
            ['name' => 'Generate Receipts', 'slug' => 'generate-receipts', 'group' => 'Payments'],
            
            // SMS Management
            ['name' => 'Send SMS', 'slug' => 'send-sms', 'group' => 'SMS'],
            ['name' => 'View SMS Logs', 'slug' => 'view-sms-logs', 'group' => 'SMS'],
            ['name' => 'Manage SMS Templates', 'slug' => 'manage-sms-templates', 'group' => 'SMS'],
            
            // Events & Activities
            ['name' => 'View Events', 'slug' => 'view-events', 'group' => 'Events'],
            ['name' => 'Create Events', 'slug' => 'create-events', 'group' => 'Events'],
            ['name' => 'Edit Events', 'slug' => 'edit-events', 'group' => 'Events'],
            ['name' => 'Delete Events', 'slug' => 'delete-events', 'group' => 'Events'],
            ['name' => 'Manage Attendance', 'slug' => 'manage-attendance', 'group' => 'Events'],
            
            // Reports
            ['name' => 'View Reports', 'slug' => 'view-reports', 'group' => 'Reports'],
            ['name' => 'Export Reports', 'slug' => 'export-reports', 'group' => 'Reports'],
            ['name' => 'Create Custom Reports', 'slug' => 'create-custom-reports', 'group' => 'Reports'],
            
            // Settings
            ['name' => 'Manage Organization Settings', 'slug' => 'manage-organization-settings', 'group' => 'Settings'],
            ['name' => 'Manage Payment Settings', 'slug' => 'manage-payment-settings', 'group' => 'Settings'],
            ['name' => 'Manage SMS Settings', 'slug' => 'manage-sms-settings', 'group' => 'Settings'],
            ['name' => 'Manage Email Settings', 'slug' => 'manage-email-settings', 'group' => 'Settings'],
            ['name' => 'Manage Users', 'slug' => 'manage-users', 'group' => 'Settings'],
            ['name' => 'Manage Roles', 'slug' => 'manage-roles', 'group' => 'Settings'],
            ['name' => 'View Activity Logs', 'slug' => 'view-activity-logs', 'group' => 'Settings'],
            ['name' => 'Manage Backups', 'slug' => 'manage-backups', 'group' => 'Settings'],
            ['name' => 'View System Health', 'slug' => 'view-system-health', 'group' => 'Settings'],
            ['name' => 'Clear Cache', 'slug' => 'clear-cache', 'group' => 'Settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }

        // Create Roles
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Full system access with all permissions'
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrative access with most permissions'
            ],
            [
                'name' => 'Staff',
                'slug' => 'staff',
                'description' => 'Staff member with limited administrative access'
            ],
            [
                'name' => 'Viewer',
                'slug' => 'viewer',
                'description' => 'Read-only access to view data'
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }

        // Assign permissions to roles
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        $adminRole = Role::where('slug', 'admin')->first();
        $staffRole = Role::where('slug', 'staff')->first();
        $viewerRole = Role::where('slug', 'viewer')->first();

        // Super Admin gets all permissions
        $superAdminRole->permissions()->sync(Permission::all()->pluck('id'));

        // Admin permissions
        $adminPermissions = Permission::whereNotIn('slug', [
            'manage-roles',
            'view-activity-logs',
            'manage-backups',
            'view-system-health',
            'clear-cache'
        ])->pluck('id');
        $adminRole->permissions()->sync($adminPermissions);

        // Staff permissions
        $staffPermissions = Permission::whereIn('slug', [
            'view-dashboard',
            'view-members',
            'create-members',
            'edit-members',
            'view-payments',
            'record-payments',
            'send-sms',
            'view-events',
            'create-events',
            'edit-events',
            'manage-attendance',
            'view-reports',
            'export-reports'
        ])->pluck('id');
        $staffRole->permissions()->sync($staffPermissions);

        // Viewer permissions
        $viewerPermissions = Permission::whereIn('slug', [
            'view-dashboard',
            'view-members',
            'view-payments',
            'view-sms-logs',
            'view-events',
            'view-reports'
        ])->pluck('id');
        $viewerRole->permissions()->sync($viewerPermissions);

        // Create Super Admin user
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@amkamamavision.org'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $superAdmin->syncRoles(['super-admin']);
    }
}