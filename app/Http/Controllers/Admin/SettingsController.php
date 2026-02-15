<?php
// app/Http/Controllers/Admin/SettingsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\LoginHistory;
use App\Models\Backup;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function organization(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'organization_name' => 'required|string|max:255',
                'organization_slogan' => 'nullable|string|max:255',
                'organization_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'organization_phone' => 'required|string|max:20',
                'organization_email' => 'required|email|max:255',
                'organization_address' => 'nullable|string',
                'organization_website' => 'nullable|url|max:255',
                'facebook_url' => 'nullable|url|max:255',
                'twitter_url' => 'nullable|url|max:255',
                'instagram_url' => 'nullable|url|max:255',
                'date_format' => 'required|string',
                'time_format' => 'required|string',
                'timezone' => 'required|string',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Handle logo upload
            if ($request->hasFile('organization_logo')) {
                $logo = $request->file('organization_logo');
                $logoName = time() . '.' . $logo->getClientOriginalExtension();
                $logo->move(public_path('uploads/settings'), $logoName);
                
                $this->saveSetting('organization_logo', 'uploads/settings/' . $logoName, 'organization');
            }

            // Save other settings
            $settings = [
                'organization_name', 'organization_slogan', 'organization_phone',
                'organization_email', 'organization_address', 'organization_website',
                'facebook_url', 'twitter_url', 'instagram_url', 'date_format',
                'time_format', 'timezone'
            ];

            foreach ($settings as $setting) {
                if ($request->has($setting)) {
                    $this->saveSetting($setting, $request->$setting, 'organization');
                }
            }

            Cache::forget('app_settings');
            
            return redirect()->route('admin.settings.organization')
                ->with('success', 'Organization settings saved successfully.');
        }

        $settings = Setting::where('group', 'organization')->get()->keyBy('key');
        return view('admin.settings.organization', compact('settings'));
    }

    public function payment(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'mpesa_paybill' => 'required|string|max:20',
                'mpesa_account' => 'required|string|max:50',
                'registration_fee' => 'required|numeric|min:0',
                'monthly_contribution' => 'required|numeric|min:0',
                'payment_verification_method' => 'required|in:manual,auto,hybrid',
                'receipt_prefix' => 'required|string|max:10',
                'receipt_number_format' => 'required|string',
                'mpesa_api_environment' => 'required|in:sandbox,production',
                'mpesa_consumer_key' => 'nullable|string',
                'mpesa_consumer_secret' => 'nullable|string',
                'mpesa_passkey' => 'nullable|string',
                'mpesa_shortcode' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $settings = [
                'mpesa_paybill', 'mpesa_account', 'registration_fee',
                'monthly_contribution', 'payment_verification_method',
                'receipt_prefix', 'receipt_number_format', 'mpesa_api_environment',
                'mpesa_consumer_key', 'mpesa_consumer_secret', 'mpesa_passkey',
                'mpesa_shortcode'
            ];

            foreach ($settings as $setting) {
                if ($request->has($setting)) {
                    $this->saveSetting($setting, $request->$setting, 'payment');
                }
            }

            Cache::forget('app_settings');
            
            return redirect()->route('admin.settings.payment')
                ->with('success', 'Payment settings saved successfully.');
        }

        $settings = Setting::where('group', 'payment')->get()->keyBy('key');
        return view('admin.settings.payment', compact('settings'));
    }

    public function sms(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'sms_provider' => 'required|in:africastalking,twilio,log',
                'sms_demo_mode' => 'sometimes|boolean',
                'africastalking_username' => 'nullable|string',
                'africastalking_api_key' => 'nullable|string',
                'sms_sender_id' => 'required|string|max:11',
                'sms_approval_template' => 'required|string',
                'sms_rejection_template' => 'required|string',
                'sms_birthday_template' => 'required|string',
                'sms_reminder_template' => 'required|string',
                'sms_contribution_reminder_template' => 'required|string',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $settings = [
                'sms_provider', 'sms_demo_mode', 'africastalking_username',
                'africastalking_api_key', 'sms_sender_id', 'sms_approval_template',
                'sms_rejection_template', 'sms_birthday_template',
                'sms_reminder_template', 'sms_contribution_reminder_template'
            ];

            foreach ($settings as $setting) {
                if ($request->has($setting)) {
                    $value = $setting === 'sms_demo_mode' 
                        ? $request->boolean($setting) 
                        : $request->$setting;
                    
                    $this->saveSetting($setting, $value, 'sms');
                }
            }

            Cache::forget('app_settings');
            
            return redirect()->route('admin.settings.sms')
                ->with('success', 'SMS settings saved successfully.');
        }

        $settings = Setting::where('group', 'sms')->get()->keyBy('key');
        return view('admin.settings.sms', compact('settings'));
    }

    public function email(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'mail_driver' => 'required|in:smtp,mailgun,ses,sendmail,log',
                'mail_host' => 'nullable|string',
                'mail_port' => 'nullable|numeric',
                'mail_username' => 'nullable|string',
                'mail_password' => 'nullable|string',
                'mail_encryption' => 'nullable|in:tls,ssl,null',
                'mail_from_address' => 'required|email',
                'mail_from_name' => 'required|string',
                'mailgun_domain' => 'nullable|string',
                'mailgun_secret' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $settings = [
                'mail_driver', 'mail_host', 'mail_port', 'mail_username',
                'mail_password', 'mail_encryption', 'mail_from_address',
                'mail_from_name', 'mailgun_domain', 'mailgun_secret'
            ];

            foreach ($settings as $setting) {
                if ($request->has($setting)) {
                    $this->saveSetting($setting, $request->$setting, 'email');
                }
            }

            Cache::forget('app_settings');
            
            return redirect()->route('admin.settings.email')
                ->with('success', 'Email settings saved successfully.');
        }

        $settings = Setting::where('group', 'email')->get()->keyBy('key');
        return view('admin.settings.email', compact('settings'));
    }

    public function system(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'maintenance_mode' => 'sometimes|boolean',
                'debug_mode' => 'sometimes|boolean',
                'items_per_page' => 'required|numeric|min:5|max:100',
                'enable_registration' => 'sometimes|boolean',
                'auto_approve_members' => 'sometimes|boolean',
                'enable_birthday_sms' => 'sometimes|boolean',
                'enable_meeting_reminders' => 'sometimes|boolean',
                'backup_retention_days' => 'required|numeric|min:1',
                'auto_backup_enabled' => 'sometimes|boolean',
                'auto_backup_frequency' => 'required_if:auto_backup_enabled,true|in:hourly,daily,weekly,monthly',
                'session_lifetime' => 'required|numeric|min:60|max:480',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $settings = [
                'maintenance_mode', 'debug_mode', 'items_per_page',
                'enable_registration', 'auto_approve_members',
                'enable_birthday_sms', 'enable_meeting_reminders',
                'backup_retention_days', 'auto_backup_enabled',
                'auto_backup_frequency', 'session_lifetime'
            ];

            foreach ($settings as $setting) {
                if ($request->has($setting)) {
                    $value = in_array($setting, [
                        'maintenance_mode', 'debug_mode', 'enable_registration',
                        'auto_approve_members', 'enable_birthday_sms',
                        'enable_meeting_reminders', 'auto_backup_enabled'
                    ]) ? $request->boolean($setting) : $request->$setting;
                    
                    $this->saveSetting($setting, $value, 'system');
                }
            }

            Cache::forget('app_settings');
            
            return redirect()->route('admin.settings.system')
                ->with('success', 'System settings saved successfully.');
        }

        $settings = Setting::where('group', 'system')->get()->keyBy('key');
        return view('admin.settings.system', compact('settings'));
    }

    public function users(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $request->user_id,
                'password' => 'nullable|min:8|confirmed',
                'role_id' => 'required|exists:roles,id',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = bcrypt($request->password);
            }

            if ($request->filled('user_id')) {
                $user = User::findOrFail($request->user_id);
                $user->update($userData);
                $user->syncRoles([$request->role_id]);
                $message = 'User updated successfully.';
            } else {
                $userData['password'] = bcrypt($request->password ?? 'password');
                $user = User::create($userData);
                $user->syncRoles([$request->role_id]);
                $message = 'User created successfully.';
            }

            return redirect()->route('admin.settings.users')
                ->with('success', $message);
        }

        $users = User::with('roles')->get();
        $roles = Role::all();
        return view('admin.settings.users', compact('users', 'roles'));
    }

    public function deleteUser($id)
    {
        if (auth()->id() == $id) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.settings.users')
            ->with('success', 'User deleted successfully.');
    }

    public function roles(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'slug' => 'required|string|unique:roles,slug,' . $request->role_id,
                'description' => 'nullable|string',
                'permissions' => 'array',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            if ($request->filled('role_id')) {
                $role = Role::findOrFail($request->role_id);
                $role->update([
                    'name' => $request->name,
                    'slug' => $request->slug,
                    'description' => $request->description,
                ]);
                $message = 'Role updated successfully.';
            } else {
                $role = Role::create([
                    'name' => $request->name,
                    'slug' => $request->slug,
                    'description' => $request->description,
                ]);
                $message = 'Role created successfully.';
            }

            $role->permissions()->sync($request->permissions ?? []);

            return redirect()->route('admin.settings.roles')
                ->with('success', $message);
        }

        $roles = Role::with('permissions')->get();
        $permissions = Permission::all()->groupBy('group');
        return view('admin.settings.roles', compact('roles', 'permissions'));
    }

    public function deleteRole($id)
    {
        $role = Role::findOrFail($id);
        
        if ($role->slug === 'super-admin') {
            return redirect()->back()->with('error', 'Cannot delete Super Admin role.');
        }

        $role->delete();

        return redirect()->route('admin.settings.roles')
            ->with('success', 'Role deleted successfully.');
    }

    public function activityLogs()
    {
        $logs = LoginHistory::with('user')
            ->orderBy('login_at', 'desc')
            ->paginate(20);

        return view('admin.settings.activity-logs', compact('logs'));
    }

    public function backups(Request $request)
    {
        if ($request->isMethod('post')) {
            if ($request->action === 'create') {
                return $this->createBackup();
            } elseif ($request->action === 'restore') {
                return $this->restoreBackup($request->backup_id);
            } elseif ($request->action === 'delete') {
                return $this->deleteBackup($request->backup_id);
            } elseif ($request->action === 'download') {
                return $this->downloadBackup($request->backup_id);
            }
        }

        $backups = Backup::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.settings.backups', compact('backups'));
    }

    private function createBackup()
    {
        try {
            $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
            $path = storage_path('app/backups/' . $filename);
            
            if (!File::exists(storage_path('app/backups'))) {
                File::makeDirectory(storage_path('app/backups'), 0755, true);
            }

            // Create database backup
            $command = sprintf(
                'mysqldump -u%s -p%s %s > %s',
                config('database.connections.mysql.username'),
                config('database.connections.mysql.password'),
                config('database.connections.mysql.database'),
                $path
            );

            exec($command);

            $backup = Backup::create([
                'name' => 'Backup ' . date('Y-m-d H:i:s'),
                'file_path' => 'backups/' . $filename,
                'file_size' => File::size($path),
                'type' => 'manual',
                'status' => 'completed',
                'created_by' => auth()->id(),
                'completed_at' => now(),
            ]);

            return redirect()->route('admin.settings.backups')
                ->with('success', 'Backup created successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.settings.backups')
                ->with('error', 'Failed to create backup: ' . $e->getMessage());
        }
    }

    private function restoreBackup($backupId)
    {
        try {
            $backup = Backup::findOrFail($backupId);
            $path = storage_path('app/' . $backup->file_path);

            if (!File::exists($path)) {
                throw new \Exception('Backup file not found.');
            }

            // Restore database
            $command = sprintf(
                'mysql -u%s -p%s %s < %s',
                config('database.connections.mysql.username'),
                config('database.connections.mysql.password'),
                config('database.connections.mysql.database'),
                $path
            );

            exec($command);

            return redirect()->route('admin.settings.backups')
                ->with('success', 'Database restored successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.settings.backups')
                ->with('error', 'Failed to restore backup: ' . $e->getMessage());
        }
    }

    private function deleteBackup($backupId)
    {
        try {
            $backup = Backup::findOrFail($backupId);
            $path = storage_path('app/' . $backup->file_path);

            if (File::exists($path)) {
                File::delete($path);
            }

            $backup->delete();

            return redirect()->route('admin.settings.backups')
                ->with('success', 'Backup deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.settings.backups')
                ->with('error', 'Failed to delete backup: ' . $e->getMessage());
        }
    }

    private function downloadBackup($backupId)
    {
        try {
            $backup = Backup::findOrFail($backupId);
            $path = storage_path('app/' . $backup->file_path);

            if (!File::exists($path)) {
                throw new \Exception('Backup file not found.');
            }

            return response()->download($path);
        } catch (\Exception $e) {
            return redirect()->route('admin.settings.backups')
                ->with('error', 'Failed to download backup: ' . $e->getMessage());
        }
    }

    public function health()
    {
        $checks = [
            'database' => [
                'status' => $this->checkDatabaseConnection(),
                'message' => 'Database connection is working',
            ],
            'cache' => [
                'status' => $this->checkCache(),
                'message' => 'Cache is working',
            ],
            'storage' => [
                'status' => $this->checkStorage(),
                'message' => 'Storage directory is writable',
            ],
            'uploads' => [
                'status' => $this->checkUploads(),
                'message' => 'Uploads directory is writable',
            ],
            'backups' => [
                'status' => $this->checkBackups(),
                'message' => 'Backups directory is writable',
            ],
            'smtp' => [
                'status' => $this->checkSMTP(),
                'message' => 'SMTP connection is working',
            ],
            'disk_space' => [
                'status' => $this->checkDiskSpace(),
                'message' => 'Sufficient disk space available',
            ],
            'memory_limit' => [
                'status' => $this->checkMemoryLimit(),
                'message' => 'PHP memory limit is sufficient',
            ],
        ];

        return view('admin.settings.health', compact('checks'));
    }

    public function editUser($id)
{
    $user = User::with('roles')->findOrFail($id);
    
    return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'roles' => $user->roles->map(function($role) {
            return ['id' => $role->id];
        })
    ]);
}

public function editRole($id)
{
    $role = Role::with('permissions')->findOrFail($id);
    
    return response()->json([
        'id' => $role->id,
        'name' => $role->name,
        'slug' => $role->slug,
        'description' => $role->description,
        'permissions' => $role->permissions->pluck('id')
    ]);
}

    public function cache(Request $request)
    {
        if ($request->action === 'clear') {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            
            Cache::forget('app_settings');
            
            return redirect()->back()
                ->with('success', 'All caches cleared successfully.');
        }

        if ($request->action === 'optimize') {
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');
            
            return redirect()->back()
                ->with('success', 'Application optimized successfully.');
        }

        return redirect()->back();
    }

    public function maintenance(Request $request)
    {
        if ($request->action === 'enable') {
            Artisan::call('down', [
                '--secret' => $request->secret ?? 'amka-mama-secret'
            ]);
            
            $this->saveSetting('maintenance_mode', true, 'system');
            
            return redirect()->back()
                ->with('success', 'Maintenance mode enabled.');
        }

        if ($request->action === 'disable') {
            Artisan::call('up');
            
            $this->saveSetting('maintenance_mode', false, 'system');
            
            return redirect()->back()
                ->with('success', 'Maintenance mode disabled.');
        }

        return redirect()->back();
    }

    private function saveSetting($key, $value, $group)
    {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }

    // Health Check Methods
    private function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function checkCache()
    {
        try {
            Cache::put('health-check', true, 60);
            return Cache::get('health-check') === true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function checkStorage()
    {
        return is_writable(storage_path());
    }

    private function checkUploads()
    {
        return is_writable(public_path('uploads'));
    }

    private function checkBackups()
    {
        $path = storage_path('app/backups');
        if (!File::exists($path)) {
            return File::makeDirectory($path, 0755, true);
        }
        return is_writable($path);
    }

    private function checkSMTP()
    {
        try {
            $transport = new \Swift_SmtpTransport(
                config('mail.mailers.smtp.host'),
                config('mail.mailers.smtp.port'),
                config('mail.mailers.smtp.encryption')
            );
            $transport->setUsername(config('mail.mailers.smtp.username'));
            $transport->setPassword(config('mail.mailers.smtp.password'));
            
            $mailer = new \Swift_Mailer($transport);
            $mailer->getTransport()->start();
            
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function checkDiskSpace()
    {
        $freeSpace = disk_free_space(base_path());
        return $freeSpace > 1024 * 1024 * 1024; // 1GB
    }

    private function checkMemoryLimit()
    {
        $memoryLimit = ini_get('memory_limit');
        $value = (int) $memoryLimit;
        
        if (strpos($memoryLimit, 'G') !== false) {
            $value *= 1024;
        }
        
        return $value >= 128; // 128MB or more
    }
}