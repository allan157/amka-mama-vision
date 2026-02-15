{{-- resources/views/admin/settings/payment.blade.php --}}
@extends('admin.settings.index')

@section('settings-content')
<div class="max-w-3xl">
    <form action="{{ route('admin.settings.payment') }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            <!-- MPESA Configuration -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-mobile-alt text-indigo-600 mr-2"></i>
                    MPESA Configuration
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Paybill/Till Number <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="mpesa_paybill" 
                               value="{{ old('mpesa_paybill', $settings['mpesa_paybill']->value ?? '12345') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="12345" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Account Number <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="mpesa_account" 
                               value="{{ old('mpesa_account', $settings['mpesa_account']->value ?? 'AMKA-MAMA') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="AMKA-MAMA" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            API Environment
                        </label>
                        <select name="mpesa_api_environment" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                            <option value="sandbox" {{ (old('mpesa_api_environment', $settings['mpesa_api_environment']->value ?? '') == 'sandbox') ? 'selected' : '' }}>Sandbox (Testing)</option>
                            <option value="production" {{ (old('mpesa_api_environment', $settings['mpesa_api_environment']->value ?? '') == 'production') ? 'selected' : '' }}>Production (Live)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Shortcode (Business Number)
                        </label>
                        <input type="text" name="mpesa_shortcode" 
                               value="{{ old('mpesa_shortcode', $settings['mpesa_shortcode']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="123456">
                    </div>
                </div>

                <!-- API Credentials (Collapsible) -->
                <div class="mt-4 border-t border-gray-200 pt-4">
                    <button type="button" onclick="toggleApiCredentials()" 
                            class="flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-chevron-right mr-2" id="apiChevron"></i>
                        Configure MPESA API Credentials
                    </button>
                    
                    <div id="apiCredentials" class="hidden mt-4 space-y-4">
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Consumer Key
                                </label>
                                <input type="text" name="mpesa_consumer_key" 
                                       value="{{ old('mpesa_consumer_key', '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Consumer Secret
                                </label>
                                <input type="password" name="mpesa_consumer_secret" 
                                       value="{{ old('mpesa_consumer_secret', '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Passkey
                                </label>
                                <input type="password" name="mpesa_passkey" 
                                       value="{{ old('mpesa_passkey', '') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                            </div>
                            
                            <p class="text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-1"></i>
                                Leave blank to keep existing credentials. These are stored encrypted.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Amounts -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-coins text-indigo-600 mr-2"></i>
                    Payment Amounts
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Registration Fee (KES) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">KES</span>
                            </div>
                            <input type="number" name="registration_fee" 
                                   value="{{ old('registration_fee', $settings['registration_fee']->value ?? 500) }}"
                                   min="0" step="100"
                                   class="w-full pl-16 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Monthly Contribution (KES) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">KES</span>
                            </div>
                            <input type="number" name="monthly_contribution" 
                                   value="{{ old('monthly_contribution', $settings['monthly_contribution']->value ?? 200) }}"
                                   min="0" step="50"
                                   class="w-full pl-16 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                                   required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Verification -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-check-circle text-indigo-600 mr-2"></i>
                    Payment Verification
                </h3>
                
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Verification Method
                        </label>
                        <select name="payment_verification_method" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                            <option value="manual" {{ (old('payment_verification_method', $settings['payment_verification_method']->value ?? '') == 'manual') ? 'selected' : '' }}>
                                Manual Verification (Admin reviews each payment)
                            </option>
                            <option value="auto" {{ (old('payment_verification_method', $settings['payment_verification_method']->value ?? '') == 'auto') ? 'selected' : '' }}>
                                Automatic Verification (Instant approval via API)
                            </option>
                            <option value="hybrid" {{ (old('payment_verification_method', $settings['payment_verification_method']->value ?? '') == 'hybrid') ? 'selected' : '' }}>
                                Hybrid (Auto-verify up to KES 10,000)
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Receipt Settings -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-file-invoice text-indigo-600 mr-2"></i>
                    Receipt Settings
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Receipt Prefix <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="receipt_prefix" 
                               value="{{ old('receipt_prefix', $settings['receipt_prefix']->value ?? 'AMV') }}"
                               maxlength="10"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent uppercase"
                               placeholder="AMV" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Receipt Number Format <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="receipt_number_format" 
                               value="{{ old('receipt_number_format', $settings['receipt_number_format']->value ?? '{PREFIX}-{YEAR}-{SEQUENCE:6}') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="{PREFIX}-{YEAR}-{SEQUENCE:6}" required>
                        <p class="mt-1 text-xs text-gray-500">
                            Available placeholders: {PREFIX}, {YEAR}, {MONTH}, {DAY}, {SEQUENCE:n}
                        </p>
                    </div>
                </div>

                <!-- Example Preview -->
                <div class="mt-4 p-3 bg-indigo-50 rounded-lg">
                    <p class="text-sm text-indigo-700">
                        <i class="fas fa-info-circle mr-1"></i>
                        Example receipt number: 
                        <span class="font-mono font-bold">
                            {{ $settings['receipt_prefix']->value ?? 'AMV' }}-{{ date('Y') }}-000001
                        </span>
                    </p>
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
    function toggleApiCredentials() {
        const apiDiv = document.getElementById('apiCredentials');
        const chevron = document.getElementById('apiChevron');
        
        if (apiDiv.classList.contains('hidden')) {
            apiDiv.classList.remove('hidden');
            chevron.classList.remove('fa-chevron-right');
            chevron.classList.add('fa-chevron-down');
        } else {
            apiDiv.classList.add('hidden');
            chevron.classList.remove('fa-chevron-down');
            chevron.classList.add('fa-chevron-right');
        }
    }
</script>
@endpush
@endsection
