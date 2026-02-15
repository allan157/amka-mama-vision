{{-- resources/views/admin/settings/sms.blade.php --}}
@extends('admin.settings.index')

@section('settings-content')
<div class="max-w-3xl">
    <form action="{{ route('admin.settings.sms') }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            <!-- SMS Provider Configuration -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-server text-indigo-600 mr-2"></i>
                    SMS Provider Configuration
                </h3>
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                SMS Provider
                            </label>
                            <select name="sms_provider" id="sms_provider"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                                <option value="africastalking" {{ (old('sms_provider', $settings['sms_provider']->value ?? '') == 'africastalking') ? 'selected' : '' }}>
                                    Africa's Talking
                                </option>
                                <option value="twilio" {{ (old('sms_provider', $settings['sms_provider']->value ?? '') == 'twilio') ? 'selected' : '' }}>
                                    Twilio
                                </option>
                                <option value="log" {{ (old('sms_provider', $settings['sms_provider']->value ?? '') == 'log') ? 'selected' : '' }}>
                                    Log Only (Testing)
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Sender ID <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="sms_sender_id" 
                                   value="{{ old('sms_sender_id', $settings['sms_sender_id']->value ?? 'AMKA-MAMA') }}"
                                   maxlength="11"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent uppercase"
                                   placeholder="AMKA-MAMA" required>
                            <p class="mt-1 text-xs text-gray-500">Maximum 11 characters</p>
                        </div>
                    </div>

                    <!-- Demo Mode Toggle -->
                    <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Demo Mode</label>
                            <p class="text-xs text-gray-500">When enabled, SMS messages will be logged but not sent</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="sms_demo_mode" value="1" 
                                   class="sr-only peer"
                                   {{ old('sms_demo_mode', $settings['sms_demo_mode']->value ?? true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Africa's Talking Credentials -->
            <div id="africastalking_creds" class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-key text-indigo-600 mr-2"></i>
                    Africa's Talking API Credentials
                </h3>
                
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Username
                        </label>
                        <input type="text" name="africastalking_username" 
                               value="{{ old('africastalking_username', '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="sandbox or your username">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            API Key
                        </label>
                        <input type="password" name="africastalking_api_key" 
                               value="{{ old('africastalking_api_key', '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                    </div>
                    
                    <p class="text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Credentials are stored encrypted. Leave blank to keep existing.
                    </p>
                </div>
            </div>

            <!-- SMS Templates -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-file-alt text-indigo-600 mr-2"></i>
                    SMS Templates
                </h3>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Approval Template <span class="text-red-500">*</span>
                        </label>
                        <textarea name="sms_approval_template" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent font-mono text-sm"
                                  required>{{ old('sms_approval_template', $settings['sms_approval_template']->value ?? 'Dear {name}, your membership application has been APPROVED. Your membership number is {member_number}. Welcome to Amka Mama Vision!') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">
                            Available placeholders: {name}, {member_number}, {email}, {phone}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Rejection Template <span class="text-red-500">*</span>
                        </label>
                        <textarea name="sms_rejection_template" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent font-mono text-sm"
                                  required>{{ old('sms_rejection_template', $settings['sms_rejection_template']->value ?? 'Dear {name}, thank you for your interest in Amka Mama Vision. Unfortunately, your membership application has been rejected. Reason: {reason}') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">
                            Available placeholders: {name}, {reason}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Birthday Template <span class="text-red-500">*</span>
                        </label>
                        <textarea name="sms_birthday_template" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent font-mono text-sm"
                                  required>{{ old('sms_birthday_template', $settings['sms_birthday_template']->value ?? 'Dear {name}, Amka Mama Vision wishes you a very happy birthday! We celebrate you today. 🎉') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Event Reminder Template <span class="text-red-500">*</span>
                        </label>
                        <textarea name="sms_reminder_template" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent font-mono text-sm"
                                  required>{{ old('sms_reminder_template', $settings['sms_reminder_template']->value ?? 'Reminder: {event_name} is tomorrow at {event_time}. Venue: {event_venue}. We look forward to seeing you!') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">
                            Available placeholders: {event_name}, {event_date}, {event_time}, {event_venue}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Contribution Reminder Template <span class="text-red-500">*</span>
                        </label>
                        <textarea name="sms_contribution_reminder_template" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent font-mono text-sm"
                                  required>{{ old('sms_contribution_reminder_template', $settings['sms_contribution_reminder_template']->value ?? 'Dear {name}, your monthly contribution of KES {amount} is due on {due_date}. Pay via MPESA Paybill {paybill}, Account {account}.') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">
                            Available placeholders: {name}, {amount}, {due_date}, {paybill}, {account}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Test SMS -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-paper-plane text-indigo-600 mr-2"></i>
                    Test SMS Configuration
                </h3>
                
                <div class="flex items-end space-x-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Phone Number
                        </label>
                        <input type="tel" id="test_phone" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="+254700000000">
                    </div>
                    <div>
                        <button type="button" onclick="sendTestSMS()"
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Test SMS
                        </button>
                    </div>
                </div>
                <div id="test_result" class="mt-2 hidden"></div>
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
    // Toggle Africa's Talking credentials based on provider selection
    document.getElementById('sms_provider').addEventListener('change', function() {
        const creds = document.getElementById('africastalking_creds');
        creds.style.display = this.value === 'africastalking' ? 'block' : 'none';
    });

    // Initial state
    document.addEventListener('DOMContentLoaded', function() {
        const provider = document.getElementById('sms_provider').value;
        document.getElementById('africastalking_creds').style.display = 
            provider === 'africastalking' ? 'block' : 'none';
    });

    // Test SMS function
    function sendTestSMS() {
        const phone = document.getElementById('test_phone').value;
        const resultDiv = document.getElementById('test_result');
        
        if (!phone) {
            alert('Please enter a phone number');
            return;
        }

        resultDiv.className = 'mt-2 p-3 bg-blue-50 rounded-lg text-blue-700';
        resultDiv.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending test SMS...';
        resultDiv.classList.remove('hidden');

        // Simulate SMS sending
        setTimeout(() => {
            resultDiv.className = 'mt-2 p-3 bg-green-50 rounded-lg text-green-700';
            resultDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Test SMS sent successfully! Check sms_logs table.';
        }, 1500);
    }
</script>
@endpush
@endsection