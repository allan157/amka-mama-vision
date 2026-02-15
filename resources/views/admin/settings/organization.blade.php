{{-- resources/views/admin/settings/organization.blade.php --}}
@extends('admin.settings.index')

@section('settings-content')
<div class="max-w-3xl">
    <form action="{{ route('admin.settings.organization') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="space-y-6">
            <!-- Basic Information -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-indigo-600 mr-2"></i>
                    Basic Information
                </h3>
                
                <div class="grid grid-cols-1 gap-6">
                    <!-- Organization Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Organization Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="organization_name" 
                               value="{{ old('organization_name', $settings['organization_name']->value ?? 'Amka Mama Vision') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               required>
                        @error('organization_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Slogan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Organization Slogan/Tagline
                        </label>
                        <input type="text" name="organization_slogan" 
                               value="{{ old('organization_slogan', $settings['organization_slogan']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="Empowering Women, Transforming Communities">
                    </div>

                    <!-- Logo Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Organization Logo
                        </label>
                        <div class="flex items-center space-x-6">
                            <div class="flex-shrink-0">
                                @if(isset($settings['organization_logo']) && $settings['organization_logo']->value)
                                    <img src="{{ asset($settings['organization_logo']->value) }}" 
                                         alt="Organization Logo" 
                                         class="h-16 w-auto object-contain border border-gray-200 rounded-lg p-2 bg-white">
                                @else
                                    <div class="h-16 w-16 border-2 border-gray-300 border-dashed rounded-lg flex items-center justify-center bg-gray-50">
                                        <i class="fas fa-image text-gray-400 text-2xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" name="organization_logo" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif"
                                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                <p class="mt-1 text-xs text-gray-500">Recommended: 200x50px, max 2MB (JPG, PNG, GIF)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-address-card text-indigo-600 mr-2"></i>
                    Contact Information
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Phone Number <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="organization_phone" 
                               value="{{ old('organization_phone', $settings['organization_phone']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="+254 700 000000" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="organization_email" 
                               value="{{ old('organization_email', $settings['organization_email']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="info@amkamamavision.org" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Physical Address
                        </label>
                        <textarea name="organization_address" rows="2"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                                  placeholder="123 Mama Street, Nairobi, Kenya">{{ old('organization_address', $settings['organization_address']->value ?? '') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Website URL
                        </label>
                        <input type="url" name="organization_website" 
                               value="{{ old('organization_website', $settings['organization_website']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="https://amkamamavision.org">
                    </div>
                </div>
            </div>

            <!-- Social Media Links -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-share-alt text-indigo-600 mr-2"></i>
                    Social Media Links
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fab fa-facebook text-blue-600 mr-1"></i> Facebook
                        </label>
                        <input type="url" name="facebook_url" 
                               value="{{ old('facebook_url', $settings['facebook_url']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="https://facebook.com/amkamamama">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fab fa-twitter text-blue-400 mr-1"></i> Twitter/X
                        </label>
                        <input type="url" name="twitter_url" 
                               value="{{ old('twitter_url', $settings['twitter_url']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="https://twitter.com/amkamamama">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fab fa-instagram text-pink-600 mr-1"></i> Instagram
                        </label>
                        <input type="url" name="instagram_url" 
                               value="{{ old('instagram_url', $settings['instagram_url']->value ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="https://instagram.com/amkamamama">
                    </div>
                </div>
            </div>

            <!-- Date & Time Settings -->
            <div class="bg-gray-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-clock text-indigo-600 mr-2"></i>
                    Date & Time Settings
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Date Format
                        </label>
                        <select name="date_format" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                            @php
                                $formats = json_decode($settings['date_format']->options ?? '{}', true);
                                $current = old('date_format', $settings['date_format']->value ?? 'd/m/Y');
                            @endphp
                            @foreach($formats as $value => $label)
                                <option value="{{ $value }}" {{ $current == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Time Format
                        </label>
                        <select name="time_format" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                            @php
                                $formats = json_decode($settings['time_format']->options ?? '{}', true);
                                $current = old('time_format', $settings['time_format']->value ?? 'H:i');
                            @endphp
                            @foreach($formats as $value => $label)
                                <option value="{{ $value }}" {{ $current == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Timezone
                        </label>
                        <select name="timezone" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                            @php
                                $timezones = json_decode($settings['timezone']->options ?? '{}', true);
                                $current = old('timezone', $settings['timezone']->value ?? 'Africa/Nairobi');
                            @endphp
                            @foreach($timezones as $value => $label)
                                <option value="{{ $value }}" {{ $current == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">
                            Current time: {{ now()->format('H:i:s') }} - {{ now()->timezoneName }}
                        </p>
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
@endsection