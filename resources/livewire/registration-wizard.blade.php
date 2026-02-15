<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        @if(!$success)
            <!-- Header -->
            <div class="text-center mb-12">
                <h2 class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amka-primary-600 to-amka-secondary-600 mb-4">
                    Become an Amka Mama Member
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Join our community of empowered women. Complete the 5-step registration process below.
                </p>
                <div class="mt-4 inline-flex items-center px-4 py-2 bg-amka-primary-50 rounded-full">
                    <span class="w-2 h-2 bg-amka-primary-600 rounded-full animate-pulse mr-2"></span>
                    <span class="text-sm font-medium text-amka-primary-700">Registration Fee: KES {{ number_format($registration_fee, 2) }}</span>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="mb-12">
                <div class="relative">
                    <!-- Progress Bar -->
                    <div class="absolute top-5 left-0 w-full h-1 bg-gray-200 rounded-full">
                        <div class="h-1 bg-gradient-to-r from-amka-primary-600 to-amka-secondary-600 rounded-full transition-all duration-500" 
                             style="width: {{ ($currentStep / $totalSteps) * 100 }}%"></div>
                    </div>
                    
                    <!-- Step Indicators -->
                    <div class="relative flex justify-between">
                        @for($i = 1; $i <= $totalSteps; $i++)
                            <div class="flex flex-col items-center">
                                <div class="step-indicator 
                                    @if($currentStep > $i) step-completed
                                    @elseif($currentStep == $i) step-active
                                    @else step-pending
                                    @endif">
                                    @if($currentStep > $i)
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @else
                                        {{ $i }}
                                    @endif
                                </div>
                                <span class="mt-2 text-xs font-medium 
                                    @if($currentStep >= $i) text-gray-900 @else text-gray-400 @endif">
                                    @switch($i)
                                        @case(1) Personal @break
                                        @case(2) Location @break
                                        @case(3) Family & Skills @break
                                        @case(4) Review @break
                                        @case(5) Payment @break
                                    @endswitch
                                </span>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Step 1: Personal Information -->
            @if($currentStep == 1)
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 animate-fade-in">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 rounded-full bg-amka-primary-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 ml-4">Personal Information</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- First Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                First Name <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <input type="text" wire:model="first_name" 
                                    class="input-field pl-10"
                                    placeholder="e.g., Jane">
                            </div>
                            @error('first_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Last Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Last Name <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <input type="text" wire:model="last_name" 
                                    class="input-field pl-10"
                                    placeholder="e.g., Doe">
                            </div>
                            @error('last_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Middle Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Middle Name</label>
                            <input type="text" wire:model="middle_name" 
                                class="input-field"
                                placeholder="Optional">
                        </div>
                        
                        <!-- National ID -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                National ID Number <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                                    </svg>
                                </div>
                                <input type="text" wire:model="national_id" 
                                    class="input-field pl-10"
                                    placeholder="e.g., 12345678">
                            </div>
                            @error('national_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Date of Birth -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Date of Birth <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <input type="date" wire:model="date_of_birth" 
                                    class="input-field pl-10">
                            </div>
                            @error('date_of_birth') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Phone Number -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Phone Number <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 text-sm">+254</span>
                                </div>
                                <input type="text" wire:model="phone_number" 
                                    class="input-field pl-14"
                                    placeholder="712345678">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Enter without country code</p>
                            @error('phone_number') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <input type="email" wire:model="email" 
                                    class="input-field pl-10"
                                    placeholder="jane@example.com">
                            </div>
                            @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <!-- Photo Upload -->
                    <div class="mt-8">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Profile Photo</label>
                        <div class="mt-1 flex items-center space-x-6">
                            <div class="flex-shrink-0">
                                @if($preview_photo)
                                    <img src="{{ $preview_photo }}" alt="Preview" class="h-24 w-24 rounded-lg object-cover border-2 border-amka-primary-200">
                                @else
                                    <div class="h-24 w-24 rounded-lg bg-gray-100 border-2 border-dashed border-gray-300 flex items-center justify-center">
                                        <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" wire:model="photo" accept="image/*" class="hidden" id="photo-upload">
                                <label for="photo-upload" class="cursor-pointer inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                                    <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                    Upload Photo
                                </label>
                                <p class="text-xs text-gray-500 mt-2">Optional. Max 2MB, JPG/PNG</p>
                                @error('photo') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- ID Card Upload -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">National ID Card</label>
                        <div class="mt-1 flex items-center space-x-6">
                            <div class="flex-shrink-0">
                                @if($preview_id_card)
                                    <img src="{{ $preview_id_card }}" alt="Preview" class="h-24 w-24 rounded-lg object-cover border-2 border-amka-primary-200">
                                @else
                                    <div class="h-24 w-24 rounded-lg bg-gray-100 border-2 border-dashed border-gray-300 flex items-center justify-center">
                                        <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" wire:model="id_card" accept="image/*" class="hidden" id="idcard-upload">
                                <label for="idcard-upload" class="cursor-pointer inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                                    <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                    Upload ID Card
                                </label>
                                <p class="text-xs text-gray-500 mt-2">Optional. Max 2MB, JPG/PNG</p>
                                @error('id_card') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Step 2: Location Information -->
            @if($currentStep == 2)
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 animate-fade-in">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 rounded-full bg-amka-primary-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 ml-4">Location Information</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- County -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                County <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="county" class="input-field">
                                <option value="">Select County</option>
                                <option value="Nairobi">Nairobi</option>
                                <option value="Mombasa">Mombasa</option>
                                <option value="Kisumu">Kisumu</option>
                                <option value="Kiambu">Kiambu</option>
                                <option value="Nakuru">Nakuru</option>
                                <option value="Machakos">Machakos</option>
                                <option value="Uasin Gishu">Uasin Gishu</option>
                                <option value="Kakamega">Kakamega</option>
                                <option value="Bungoma">Bungoma</option>
                                <option value="Meru">Meru</option>
                                <option value="Nyeri">Nyeri</option>
                                <option value="Kitui">Kitui</option>
                            </select>
                            @error('county') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Sub County -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Sub County <span class="text-red-500">*</span>
                            </label>
                            <input type="text" wire:model="sub_county" 
                                class="input-field"
                                placeholder="e.g., Westlands">
                            @error('sub_county') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Ward -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Ward <span class="text-red-500">*</span>
                            </label>
                            <input type="text" wire:model="ward" 
                                class="input-field"
                                placeholder="e.g., Kitisuru">
                            @error('ward') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Village -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Village/Estate <span class="text-red-500">*</span>
                            </label>
                            <input type="text" wire:model="village" 
                                class="input-field"
                                placeholder="e.g., Gigiri">
                            @error('village') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <!-- Map Illustration -->
                    <div class="mt-8 p-6 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50 rounded-xl">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center">
                                    <svg class="w-6 h-6 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-semibold text-gray-900">Why we need your location?</h4>
                                <p class="text-sm text-gray-600 mt-1">Your location helps us organize regional meetings and connect you with other members in your area.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Step 3: Family & Skills -->
            @if($currentStep == 3)
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 animate-fade-in">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 rounded-full bg-amka-primary-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 ml-4">Family & Skills</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Marital Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Marital Status <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="marital_status" class="input-field">
                                <option value="single">Single</option>
                                <option value="married">Married</option>
                                <option value="divorced">Divorced</option>
                                <option value="widowed">Widowed</option>
                            </select>
                            @error('marital_status') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Number of Children -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Number of Children <span class="text-red-500">*</span>
                            </label>
                            <input type="number" wire:model="number_of_children" min="0" 
                                class="input-field"
                                placeholder="0">
                            @error('number_of_children') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Next of Kin Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Next of Kin Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" wire:model="next_of_kin_name" 
                                class="input-field"
                                placeholder="Full name">
                            @error('next_of_kin_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Next of Kin Phone -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Next of Kin Phone <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 text-sm">+254</span>
                                </div>
                                <input type="text" wire:model="next_of_kin_phone" 
                                    class="input-field pl-14"
                                    placeholder="712345678">
                            </div>
                            @error('next_of_kin_phone') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Relationship -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Relationship <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="next_of_kin_relationship" class="input-field">
                                <option value="">Select relationship</option>
                                <option value="spouse">Spouse</option>
                                <option value="parent">Parent</option>
                                <option value="child">Child</option>
                                <option value="sibling">Sibling</option>
                                <option value="friend">Friend</option>
                                <option value="other">Other</option>
                            </select>
                            @error('next_of_kin_relationship') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Education Level -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Education Level <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="education_level" class="input-field">
                                <option value="">Select education level</option>
                                <option value="primary">Primary School</option>
                                <option value="secondary">Secondary School</option>
                                <option value="certificate">Certificate</option>
                                <option value="diploma">Diploma</option>
                                <option value="degree">Bachelor's Degree</option>
                                <option value="masters">Master's Degree</option>
                                <option value="phd">PhD</option>
                            </select>
                            @error('education_level') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Occupation -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Occupation <span class="text-red-500">*</span>
                            </label>
                            <input type="text" wire:model="occupation" 
                                class="input-field"
                                placeholder="e.g., Farmer, Teacher, Business">
                            @error('occupation') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Disability Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Disability Status
                            </label>
                            <select wire:model="disability_status" class="input-field">
                                <option value="none">None</option>
                                <option value="physical">Physical Disability</option>
                                <option value="visual">Visual Impairment</option>
                                <option value="hearing">Hearing Impairment</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Special Skills -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Special Skills/Talents</label>
                        <div class="space-y-3">
                            <div class="flex flex-wrap gap-3">
                                @foreach(['Cooking', 'Sewing', 'Baking', 'Hairdressing', 'Beadwork', 'Farming', 'Teaching', 'Counselling', 'Art & Craft', 'Business'] as $skill)
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" wire:model="special_skills" value="{{ $skill }}" 
                                            class="rounded border-gray-300 text-amka-primary-600 shadow-sm focus:border-amka-primary-300 focus:ring focus:ring-amka-primary-200 focus:ring-opacity-50">
                                        <span class="ml-2 text-sm text-gray-700">{{ $skill }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div>
                                <input type="text" wire:model="other_skill" placeholder="Other skill (specify)" 
                                    class="input-field mt-2"
                                    @keydown.enter.prevent="addSkill">
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Step 4: Review Information -->
            @if($currentStep == 4)
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 animate-fade-in">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 rounded-full bg-amka-primary-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 ml-4">Review Your Information</h3>
                    </div>
                    
                    <div class="space-y-6">
                        <!-- Personal Info Summary -->
                        <div class="bg-gray-50 rounded-xl p-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Personal Information
                            </h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div>
                                    <p class="text-xs text-gray-500">Full Name</p>
                                    <p class="font-medium">{{ $first_name }} {{ $middle_name }} {{ $last_name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">National ID</p>
                                    <p class="font-medium">{{ $national_id }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Date of Birth</p>
                                    <p class="font-medium">{{ \Carbon\Carbon::parse($date_of_birth)->format('d M, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Phone</p>
                                    <p class="font-medium">{{ $phone_number }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Location Summary -->
                        <div class="bg-gray-50 rounded-xl p-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                </svg>
                                Location
                            </h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div>
                                    <p class="text-xs text-gray-500">County</p>
                                    <p class="font-medium">{{ $county }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Sub County</p>
                                    <p class="font-medium">{{ $sub_county }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Ward</p>
                                    <p class="font-medium">{{ $ward }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Village</p>
                                    <p class="font-medium">{{ $village }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Family & Skills Summary -->
                        <div class="bg-gray-50 rounded-xl p-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                Family & Skills
                            </h4>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-xs text-gray-500">Marital Status</p>
                                    <p class="font-medium">{{ ucfirst($marital_status) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Children</p>
                                    <p class="font-medium">{{ $number_of_children }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Next of Kin</p>
                                    <p class="font-medium">{{ $next_of_kin_name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Occupation</p>
                                    <p class="font-medium">{{ $occupation }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Education</p>
                                    <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $education_level)) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Skills</p>
                                    <p class="font-medium">{{ count($special_skills) }} selected</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Terms & Conditions -->
                        <div class="bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50 rounded-xl p-6">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" wire:model="agree_terms" 
                                        class="rounded border-gray-300 text-amka-primary-600 shadow-sm focus:border-amka-primary-300 focus:ring focus:ring-amka-primary-200 focus:ring-opacity-50">
                                </div>
                                <div class="ml-3">
                                    <label class="font-medium text-gray-700">
                                        I agree to the <a href="#" class="text-amka-primary-600 hover:underline">Terms and Conditions</a> and <a href="#" class="text-amka-primary-600 hover:underline">Privacy Policy</a> <span class="text-red-500">*</span>
                                    </label>
                                    <p class="text-sm text-gray-500 mt-1">
                                        By checking this box, you confirm that all information provided is accurate and complete.
                                    </p>
                                    @error('agree_terms') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Step 5: Payment -->
            @if($currentStep == 5)
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 animate-fade-in">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 rounded-full bg-amka-primary-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 ml-4">Payment Information</h3>
                    </div>
                    
                    <!-- Payment Instructions -->
                    <div class="bg-gradient-to-r from-amka-primary-600 to-amka-secondary-600 rounded-xl p-6 text-white mb-8">
                        <h4 class="font-bold text-lg mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            How to Pay via MPESA
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <span class="w-6 h-6 bg-white text-amka-primary-600 rounded-full flex items-center justify-center font-bold text-sm mr-3">1</span>
                                    <span>Go to MPESA menu on your phone</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-6 h-6 bg-white text-amka-primary-600 rounded-full flex items-center justify-center font-bold text-sm mr-3">2</span>
                                    <span>Select <strong>Lipa na MPESA</strong></span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-6 h-6 bg-white text-amka-primary-600 rounded-full flex items-center justify-center font-bold text-sm mr-3">3</span>
                                    <span>Select <strong>Paybill</strong></span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-6 h-6 bg-white text-amka-primary-600 rounded-full flex items-center justify-center font-bold text-sm mr-3">4</span>
                                    <span>Enter <strong>123456</strong> as Business No.</span>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <span class="w-6 h-6 bg-white text-amka-primary-600 rounded-full flex items-center justify-center font-bold text-sm mr-3">5</span>
                                    <span>Enter <strong>AMKA-MAMA</strong> as Account No.</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-6 h-6 bg-white text-amka-primary-600 rounded-full flex items-center justify-center font-bold text-sm mr-3">6</span>
                                    <span>Enter <strong>KES {{ number_format($registration_fee) }}</strong></span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-6 h-6 bg-white text-amka-primary-600 rounded-full flex items-center justify-center font-bold text-sm mr-3">7</span>
                                    <span>Enter your MPESA PIN</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-6 h-6 bg-white text-amka-primary-600 rounded-full flex items-center justify-center font-bold text-sm mr-3">8</span>
                                    <span>Confirm and complete payment</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- MPESA Transaction Code -->
                    <div class="max-w-md mx-auto">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            MPESA Transaction Code <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                            </div>
                            <input type="text" wire:model="mpesa_transaction_code" 
                                class="input-field pl-10 text-center text-lg font-mono"
                                placeholder="e.g., RLX1234567">
                        </div>
                        @error('mpesa_transaction_code') 
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                        <p class="text-xs text-gray-500 mt-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Enter the transaction code from your MPESA confirmation message
                        </p>
                    </div>
                    
                    <!-- Summary -->
                    <div class="mt-8 p-6 bg-gray-50 rounded-xl">
                        <h4 class="font-semibold text-gray-900 mb-4">Registration Summary</h4>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Membership Registration Fee</span>
                            <span class="font-bold text-gray-900">KES {{ number_format($registration_fee, 2) }}</span>
                        </div>
                        <div class="border-t border-gray-200 mt-4 pt-4 flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-900">Total to Pay</span>
                            <span class="text-2xl font-bold text-amka-primary-600">KES {{ number_format($registration_fee, 2) }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Navigation Buttons -->
            <div class="mt-8 flex justify-between">
                @if($currentStep > 1)
                    <button wire:click="previousStep" 
                        class="inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amka-primary-500 transition-all duration-300 hover:-translate-x-1">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Previous
                    </button>
                @else
                    <div></div>
                @endif
                
                @if($currentStep < $totalSteps)
                    <button wire:click="nextStep" 
                        class="inline-flex items-center px-6 py-3 border border-transparent shadow-sm text-base font-medium rounded-lg text-white bg-gradient-to-r from-amka-primary-600 to-amka-secondary-600 hover:from-amka-primary-700 hover:to-amka-secondary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amka-primary-500 transition-all duration-300 hover:translate-x-1">
                        Next Step
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </button>
                @else
                    <button wire:click="submit" wire:loading.attr="disabled"
                        class="inline-flex items-center px-8 py-3 border border-transparent shadow-sm text-base font-medium rounded-lg text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-300 hover:scale-105">
                        <span wire:loading.remove wire:target="submit">
                            <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Complete Registration
                        </span>
                        <span wire:loading wire:target="submit">
                            <svg class="animate-spin h-5 w-5 mr-2 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        </span>
                    </button>
                @endif
            </div>
        @else
            <!-- Success Message - After Registration -->
            <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12 text-center animate-fade-in">
                <!-- Success Animation -->
                <div class="relative mb-8">
                    <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 animate-pulse">
                        <svg class="h-12 w-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                        <span class="flex h-6 w-6">
                            <span class="animate-ping absolute h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative rounded-full h-6 w-6 bg-green-500"></span>
                        </span>
                    </div>
                </div>
                
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Registration Successful! 🎉
                </h2>
                
                <p class="text-lg text-gray-600 mb-8">
                    Thank you for joining Amka Mama Vision. Your journey to empowerment starts now!
                </p>
                
                <!-- Membership Card -->
                <div class="max-w-md mx-auto bg-gradient-to-br from-amka-primary-600 to-amka-secondary-600 rounded-2xl p-6 mb-8 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mt-8 -mr-8"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full -mb-6 -ml-6"></div>
                    
                    <div class="relative">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <div class="text-xs uppercase tracking-wider opacity-80">Membership Number</div>
                                <div class="text-2xl font-bold tracking-wider">{{ $membership_number }}</div>
                            </div>
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-amka-primary-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <div class="text-xs opacity-80">Full Name</div>
                                <div class="font-semibold">{{ $first_name }} {{ $last_name }}</div>
                            </div>
                            <div>
                                <div class="text-xs opacity-80">Member Since</div>
                                <div class="font-semibold">{{ now()->format('d M Y') }}</div>
                            </div>
                        </div>
                        
                        <div class="border-t border-white/20 pt-4 text-center">
                            <div class="text-xs opacity-80 mb-1">Status</div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-400 text-gray-900">
                                Pending Approval
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Next Steps -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="p-4 bg-blue-50 rounded-xl">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-1">Step 1</h4>
                        <p class="text-sm text-gray-600">Admin verifies your payment and details</p>
                    </div>
                    
                    <div class="p-4 bg-purple-50 rounded-xl">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18v-3m0 0v-3m0 0V9m0 0V6m6 6H6"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-1">Step 2</h4>
                        <p class="text-sm text-gray-600">Receive SMS confirmation with membership details</p>
                    </div>
                    
                    <div class="p-4 bg-green-50 rounded-xl">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-1">Step 3</h4>
                        <p class="text-sm text-gray-600">Start participating in group activities</p>
                    </div>
                </div>
                
                <!-- Important Information -->
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-8 text-left">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                <span class="font-bold">Important:</span> Please save your membership number <span class="font-mono font-bold">{{ $membership_number }}</span> and transaction code <span class="font-mono font-bold">{{ $mpesa_transaction_code }}</span>. You'll need these for any inquiries.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('home') }}" 
                        class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-amka-primary-600 hover:bg-amka-primary-700 transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Go to Homepage
                    </a>
                    <button onclick="window.print()" 
                        class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Print Confirmation
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>