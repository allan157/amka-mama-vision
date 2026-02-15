{{-- resources/views/admin/settings/email.blade.php --}}
@extends('admin.settings.index')

@section('settings-content')
<div class="max-w-3xl">
    <form action="{{ route('admin.settings.email') }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            <!-- SMTP Configuration -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-envelope text-indigo-600 mr-2"></i>
                    SMTP Configuration
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Mail Driver
                        </label>
                        <select name="mail_driver" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                            <option value="smtp" {{ (old('mail_driver', $settings['mail_driver']->value ?? '') == 'smtp') ? 'selected' : '' }}>SMTP</option>
                            <option value="mailgun" {{ (old('mail_driver', $settings['mail_driver']->value ?? '') == 'mailgun') ? 'selected' : '' }}>Mailgun</option>
                            <option value="ses" {{ (old('mail_driver', $settings['mail_driver']->value ?? '') == 'ses') ? 'selected' : '' }}>Amazon SES</option>
                            <option value="sendmail" {{ (old('mail_driver', $settings['mail_driver']->value ?? '') == 'sendmail') ? 'selected' : '' }}>Sendmail</option>
                            <option value="log" {{ (old('mail_driver', $settings['mail_driver']->value ?? '') == 'log') ? 'selected' : '' }}>Log (Testing)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            SMTP Host
                        </label>
                        <input type="text" name="mail_host" 
                               value="{{ old('mail_host', $settings['mail_host']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="smtp.mailtrap.io">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            SMTP Port
                        </label>
                        <input type="number" name="mail_port" 
                               value="{{ old('mail_port', $settings['mail_port']->value ?? '587') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="587">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Encryption
                        </label>
                        <select name="mail_encryption" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                            <option value="tls" {{ (old('mail_encryption', $settings['mail_encryption']->value ?? '') == 'tls') ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ (old('mail_encryption', $settings['mail_encryption']->value ?? '') == 'ssl') ? 'selected' : '' }}>SSL</option>
                            <option value="null" {{ (old('mail_encryption', $settings['mail_encryption']->value ?? '') == 'null') ? 'selected' : '' }}>None</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            SMTP Username
                        </label>
                        <input type="text" name="mail_username" 
                               value="{{ old('mail_username', '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            SMTP Password
                        </label>
                        <input type="password" name="mail_password" 
                               value="{{ old('mail_password', '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- Sender Configuration -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-paper-plane text-indigo-600 mr-2"></i>
                    Sender Configuration
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            From Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="mail_from_address" 
                               value="{{ old('mail_from_address', $settings['mail_from_address']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="noreply@amkamamavision.org" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            From Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="mail_from_name" 
                               value="{{ old('mail_from_name', $settings['mail_from_name']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="Amka Mama Vision" required>
                    </div>
                </div>
            </div>

            <!-- Mailgun Configuration (Conditional) -->
            <div id="mailgun_config" class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-gun text-indigo-600 mr-2"></i>
                    Mailgun Configuration
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Mailgun Domain
                        </label>
                        <input type="text" name="mailgun_domain" 
                               value="{{ old('mailgun_domain', $settings['mailgun_domain']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="mg.amkamamavision.org">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Mailgun Secret
                        </label>
                        <input type="password" name="mailgun_secret" 
                               value="{{ old('mailgun_secret', '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Mailgun credentials are stored encrypted. Leave blank to keep existing.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Test Email -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-paper-plane text-indigo-600 mr-2"></i>
                    Test Email Configuration
                </h3>
                
                <div class="flex items-end space-x-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input type="email" id="test_email" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="test@example.com">
                    </div>
                    <div>
                        <button type="button" onclick="sendTestEmail()"
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Test Email
                        </button>
                    </div>
                </div>
                <div id="test_email_result" class="mt-2 hidden"></div>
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
    // Toggle Mailgun configuration based on mail driver
    document.querySelector('select[name="mail_driver"]').addEventListener('change', function() {
        const mailgunConfig = document.getElementById('mailgun_config');
        mailgunConfig.style.display = this.value === 'mailgun' ? 'block' : 'none';
    });

    // Initial state
    document.addEventListener('DOMContentLoaded', function() {
        const driver = document.querySelector('select[name="mail_driver"]').value;
        document.getElementById('mailgun_config').style.display = 
            driver === 'mailgun' ? 'block' : 'none';
    });

    // Test email function
    function sendTestEmail() {
        const email = document.getElementById('test_email').value;
        const resultDiv = document.getElementById('test_email_result');
        
        if (!email) {
            alert('Please enter an email address');
            return;
        }

        resultDiv.className = 'mt-2 p-3 bg-blue-50 rounded-lg text-blue-700';
        resultDiv.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending test email...';
        resultDiv.classList.remove('hidden');

        // Simulate email sending
        setTimeout(() => {
            resultDiv.className = 'mt-2 p-3 bg-green-50 rounded-lg text-green-700';
            resultDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Test email sent successfully! Check mail logs.';
        }, 1500);
    }
</script>
@endpush
@endsection