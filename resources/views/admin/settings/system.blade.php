{{-- resources/views/admin/settings/system.blade.php --}}
@extends('admin.settings.index')

@section('settings-content')
<div class="max-w-3xl">
    <form action="{{ route('admin.settings.system') }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            <!-- System Mode -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-power-off text-indigo-600 mr-2"></i>
                    System Mode
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Maintenance Mode</label>
                            <p class="text-xs text-gray-500">Only administrators can access the system</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="maintenance_mode" value="1" 
                                   class="sr-only peer"
                                   {{ old('maintenance_mode', $settings['maintenance_mode']->value ?? false) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Debug Mode</label>
                            <p class="text-xs text-gray-500">Show detailed error messages (development only)</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="debug_mode" value="1" 
                                   class="sr-only peer"
                                   {{ old('debug_mode', $settings['debug_mode']->value ?? false) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Registration Settings -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-user-plus text-indigo-600 mr-2"></i>
                    Registration Settings
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Enable Registration</label>
                            <p class="text-xs text-gray-500">Allow new members to register</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="enable_registration" value="1" 
                                   class="sr-only peer"
                                   {{ old('enable_registration', $settings['enable_registration']->value ?? true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Auto-approve Members</label>
                            <p class="text-xs text-gray-500">Automatically approve new registrations</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="auto_approve_members" value="1" 
                                   class="sr-only peer"
                                   {{ old('auto_approve_members', $settings['auto_approve_members']->value ?? false) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Automation Settings -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-robot text-indigo-600 mr-2"></i>
                    Automation Settings
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Birthday SMS</label>
                            <p class="text-xs text-gray-500">Automatically send birthday wishes</p>
                        </div>
                        <label class="relative inline-flex items
                                                <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="enable_birthday_sms" value="1" 
                                   class="sr-only peer"
                                   {{ old('enable_birthday_sms', $settings['enable_birthday_sms']->value ?? true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Meeting Reminders</label>
                            <p class="text-xs text-gray-500">Automatically send meeting reminders</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="enable_meeting_reminders" value="1" 
                                   class="sr-only peer"
                                   {{ old('enable_meeting_reminders', $settings['enable_meeting_reminders']->value ?? true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Pagination Settings -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-table text-indigo-600 mr-2"></i>
                    Pagination Settings
                </h3>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Items Per Page <span class="text-red-500">*</span>
                    </label>
                    <select name="items_per_page" 
                            class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                        @php $current = old('items_per_page', $settings['items_per_page']->value ?? 20); @endphp
                        <option value="10" {{ $current == 10 ? 'selected' : '' }}>10 items</option>
                        <option value="20" {{ $current == 20 ? 'selected' : '' }}>20 items</option>
                        <option value="50" {{ $current == 50 ? 'selected' : '' }}>50 items</option>
                        <option value="100" {{ $current == 100 ? 'selected' : '' }}>100 items</option>
                    </select>
                </div>
            </div>

            <!-- Session Settings -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-clock text-indigo-600 mr-2"></i>
                    Session Settings
                </h3>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Session Lifetime (minutes) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="session_lifetime" 
                           value="{{ old('session_lifetime', $settings['session_lifetime']->value ?? 120) }}"
                           min="60" max="480" step="30"
                           class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-500">User session timeout in minutes (60-480)</p>
                </div>
            </div>

            <!-- Backup Settings -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-database text-indigo-600 mr-2"></i>
                    Backup Settings
                </h3>
                
                <div class="space-y-6">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Auto Backup</label>
                            <p class="text-xs text-gray-500">Automatically backup database on schedule</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="auto_backup_enabled" value="1" 
                                   class="sr-only peer auto-backup-toggle"
                                   {{ old('auto_backup_enabled', $settings['auto_backup_enabled']->value ?? false) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>

                    <div id="backup_frequency_section" class="{{ (old('auto_backup_enabled', $settings['auto_backup_enabled']->value ?? false)) ? '' : 'opacity-50' }}">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Backup Frequency
                        </label>
                        <select name="auto_backup_frequency" 
                                class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                                {{ (old('auto_backup_enabled', $settings['auto_backup_enabled']->value ?? false)) ? '' : 'disabled' }}>
                            @php $current = old('auto_backup_frequency', $settings['auto_backup_frequency']->value ?? 'daily'); @endphp
                            <option value="hourly" {{ $current == 'hourly' ? 'selected' : '' }}>Hourly</option>
                            <option value="daily" {{ $current == 'daily' ? 'selected' : '' }}>Daily</option>
                            <option value="weekly" {{ $current == 'weekly' ? 'selected' : '' }}>Weekly</option>
                            <option value="monthly" {{ $current == 'monthly' ? 'selected' : '' }}>Monthly</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Backup Retention (days) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="backup_retention_days" 
                               value="{{ old('backup_retention_days', $settings['backup_retention_days']->value ?? 30) }}"
                               min="1" max="365"
                               class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                        <p class="mt-1 text-xs text-gray-500">Number of days to keep old backups</p>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3">
                <button type="reset" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                    Reset
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i>
                    Save Settings
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Toggle backup frequency based on auto backup enabled
    document.querySelector('.auto-backup-toggle').addEventListener('change', function() {
        const frequencySection = document.getElementById('backup_frequency_section');
        const frequencySelect = frequencySection.querySelector('select');
        
        if (this.checked) {
            frequencySection.classList.remove('opacity-50');
            frequencySelect.disabled = false;
        } else {
            frequencySection.classList.add('opacity-50');
            frequencySelect.disabled = true;
        }
    });
</script>
@endpush
@endsection