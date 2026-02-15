@extends('layouts.admin')

@section('title', 'Edit Event - ' . $activity->title)

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.activities.show', $activity->id) }}" class="p-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Event</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Update event details and settings.
                </p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-medium
                @if($activity->status == 'published') bg-green-100 text-green-800
                @elseif($activity->status == 'draft') bg-gray-100 text-gray-800
                @elseif($activity->status == 'cancelled') bg-red-100 text-red-800
                @else bg-blue-100 text-blue-800
                @endif">
                <span class="w-2 h-2 rounded-full mr-1.5
                    @if($activity->status == 'published') bg-green-500
                    @elseif($activity->status == 'draft') bg-gray-500
                    @elseif($activity->status == 'cancelled') bg-red-500
                    @else bg-blue-500
                    @endif">
                </span>
                {{ ucfirst($activity->status) }}
            </span>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.activities.update', $activity->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Basic Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Basic Information
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Event Title -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Event Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title', $activity->title) }}" 
                               class="input-field @error('title') border-red-500 @enderror"
                               required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Category <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id" class="input-field @error('category_id') border-red-500 @enderror" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $activity->category_id) == $category->id ? 'selected' : '' }}
                                        data-color="{{ $category->color }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Activity Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Activity Type <span class="text-red-500">*</span>
                        </label>
                        <select name="activity_type" class="input-field @error('activity_type') border-red-500 @enderror" required>
                            <option value="">Select Type</option>
                            @foreach($activityTypes as $value => $label)
                                <option value="{{ $value }}" {{ old('activity_type', $activity->activity_type) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('activity_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea name="description" rows="4" class="input-field @error('description') border-red-500 @enderror">{{ old('description', $activity->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Date & Time -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Date & Time
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Event Date <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <input type="date" name="date" value="{{ old('date', $activity->date->format('Y-m-d')) }}" 
                                   class="input-field pl-10 @error('date') border-red-500 @enderror"
                                   required>
                        </div>
                        @error('date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Start Time -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Start Time <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <input type="time" name="start_time" value="{{ old('start_time', $activity->start_time->format('H:i')) }}" 
                                   class="input-field pl-10 @error('start_time') border-red-500 @enderror"
                                   required>
                        </div>
                        @error('start_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- End Time -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            End Time <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <input type="time" name="end_time" value="{{ old('end_time', $activity->end_time->format('H:i')) }}" 
                                   class="input-field pl-10 @error('end_time') border-red-500 @enderror"
                                   required>
                        </div>
                        @error('end_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Location -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Location
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Venue -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Venue <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="venue" value="{{ old('venue', $activity->venue) }}" 
                               class="input-field @error('venue') border-red-500 @enderror"
                               required>
                        @error('venue')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Full Address
                        </label>
                        <input type="text" name="address" value="{{ old('address', $activity->address) }}" 
                               class="input-field @error('address') border-red-500 @enderror">
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location Link -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Google Maps Link
                        </label>
                        <input type="url" name="location_link" value="{{ old('location_link', $activity->location_link) }}" 
                               class="input-field @error('location_link') border-red-500 @enderror">
                        @error('location_link')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Capacity & Registration -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Capacity & Registration
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Max Participants -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Maximum Participants
                        </label>
                        <input type="number" name="max_participants" value="{{ old('max_participants', $activity->max_participants) }}" 
                               class="input-field @error('max_participants') border-red-500 @enderror"
                               min="1">
                        @error('max_participants')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Registration Fee -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Registration Fee (KES)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">KES</span>
                            </div>
                            <input type="number" name="cost" value="{{ old('cost', $activity->cost ?? 0) }}" 
                                   class="input-field pl-12 @error('cost') border-red-500 @enderror"
                                   min="0"
                                   step="0.01">
                        </div>
                        @error('cost')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Registration Deadline -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Registration Deadline
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <input type="date" name="registration_deadline" value="{{ old('registration_deadline', $activity->registration_deadline ? $activity->registration_deadline->format('Y-m-d') : '') }}" 
                                   class="input-field pl-10 @error('registration_deadline') border-red-500 @enderror">
                        </div>
                        @error('registration_deadline')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Registration Cutoff Time -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Cutoff Time
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <input type="time" name="registration_cutoff_time" value="{{ old('registration_cutoff_time', $activity->registration_cutoff_time ? $activity->registration_cutoff_time->format('H:i') : '') }}" 
                                   class="input-field pl-10 @error('registration_cutoff_time') border-red-500 @enderror">
                        </div>
                        @error('registration_cutoff_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Options -->
                    <div class="md:col-span-2">
                        <div class="flex items-center space-x-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="requires_rsvp" value="1" {{ old('requires_rsvp', $activity->requires_rsvp) ? 'checked' : '' }}
                                       class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300 rounded">
                                <span class="ml-2 text-sm text-gray-700">Require RSVP</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="allow_waiting_list" value="1" {{ old('allow_waiting_list', $activity->allow_waiting_list) ? 'checked' : '' }}
                                       class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300 rounded">
                                <span class="ml-2 text-sm text-gray-700">Allow Waiting List</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Contact Information
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Contact Person -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Contact Person
                        </label>
                        <input type="text" name="contact_person" value="{{ old('contact_person', $activity->contact_person) }}" 
                               class="input-field @error('contact_person') border-red-500 @enderror">
                        @error('contact_person')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contact Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Contact Phone
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">+254</span>
                            </div>
                            <input type="text" name="contact_phone" value="{{ old('contact_phone', $activity->contact_phone) }}" 
                                   class="input-field pl-14 @error('contact_phone') border-red-500 @enderror">
                        </div>
                        @error('contact_phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contact Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Contact Email
                        </label>
                        <input type="email" name="contact_email" value="{{ old('contact_email', $activity->contact_email) }}" 
                               class="input-field @error('contact_email') border-red-500 @enderror">
                        @error('contact_email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Speakers & Sponsors -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Speakers & Sponsors
                </h3>
            </div>
            <div class="p-6">
                @php
                    $speakers = json_decode($activity->speakers ?? '[]', true);
                    $speakerTitles = json_decode($activity->speaker_titles ?? '[]', true);
                    $sponsors = json_decode($activity->sponsors ?? '[]', true);
                    $sponsorDetails = json_decode($activity->sponsor_details ?? '[]', true);
                @endphp

                <!-- Speakers -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Speakers</label>
                    <div id="speakers-container">
                        @if(!empty($speakers))
                            @foreach($speakers as $index => $speaker)
                            <div class="flex items-center space-x-3 mb-3 speaker-row">
                                <input type="text" name="speakers[]" value="{{ $speaker }}" class="input-field flex-1" placeholder="Speaker name">
                                <input type="text" name="speaker_titles[]" value="{{ $speakerTitles[$index] ?? '' }}" class="input-field flex-1" placeholder="Title/Organization">
                                <button type="button" onclick="removeSpeaker(this)" class="p-2 text-red-600 hover:text-red-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                            @endforeach
                        @else
                        <div class="flex items-center space-x-3 mb-3 speaker-row">
                            <input type="text" name="speakers[]" class="input-field flex-1" placeholder="Speaker name">
                            <input type="text" name="speaker_titles[]" class="input-field flex-1" placeholder="Title/Organization">
                            <button type="button" onclick="addSpeaker()" class="p-2 text-green-600 hover:text-green-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </button>
                        </div>
                        @endif
                    </div>
                    <button type="button" onclick="addSpeaker()" class="mt-2 inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Speaker
                    </button>
                </div>

                <!-- Sponsors -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sponsors</label>
                    <div id="sponsors-container">
                        @if(!empty($sponsors))
                            @foreach($sponsors as $index => $sponsor)
                            <div class="flex items-center space-x-3 mb-3 sponsor-row">
                                <input type="text" name="sponsors[]" value="{{ $sponsor }}" class="input-field flex-1" placeholder="Sponsor name">
                                <input type="text" name="sponsor_details[]" value="{{ $sponsorDetails[$index] ?? '' }}" class="input-field flex-1" placeholder="Contribution/Details">
                                <button type="button" onclick="removeSponsor(this)" class="p-2 text-red-600 hover:text-red-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                            @endforeach
                        @else
                        <div class="flex items-center space-x-3 mb-3 sponsor-row">
                            <input type="text" name="sponsors[]" class="input-field flex-1" placeholder="Sponsor name">
                            <input type="text" name="sponsor_details[]" class="input-field flex-1" placeholder="Contribution/Details">
                            <button type="button" onclick="addSponsor()" class="p-2 text-green-600 hover:text-green-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </button>
                        </div>
                        @endif
                    </div>
                    <button type="button" onclick="addSponsor()" class="mt-2 inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Sponsor
                    </button>
                </div>
            </div>
        </div>

        <!-- Media & Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Media & Status
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Featured Image -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Featured Image
                        </label>
                        @if($activity->featured_image)
                        <div class="mb-4">
                            <img src="{{ Storage::url($activity->featured_image) }}" alt="Featured" class="max-h-32 rounded-lg">
                        </div>
                        @endif
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-amka-primary-500 transition-colors">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="featured_image" class="relative cursor-pointer bg-white rounded-md font-medium text-amka-primary-600 hover:text-amka-primary-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-amka-primary-500">
                                        <span>Upload new image</span>
                                        <input id="featured_image" name="featured_image" type="file" class="sr-only" accept="image/*">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">
                                    PNG, JPG, GIF up to 5MB
                                </p>
                            </div>
                        </div>
                        @error('featured_image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Event Status <span class="text-red-500">*</span>
                        </label>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="radio" name="status" value="draft" {{ old('status', $activity->status) == 'draft' ? 'checked' : '' }}
                                       class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300">
                                <span class="ml-3">
                                    <span class="block text-sm font-medium text-gray-700">Draft</span>
                                    <span class="block text-xs text-gray-500">Save as draft, not visible to members</span>
                                </span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="status" value="published" {{ old('status', $activity->status) == 'published' ? 'checked' : '' }}
                                       class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300">
                                <span class="ml-3">
                                    <span class="block text-sm font-medium text-gray-700">Published</span>
                                    <span class="block text-xs text-gray-500">Event is live and members can register</span>
                                </span>
                            </label>
                            @if($activity->status != 'completed' && $activity->status != 'cancelled')
                            <label class="flex items-center">
                                <input type="radio" name="status" value="cancelled" {{ old('status', $activity->status) == 'cancelled' ? 'checked' : '' }}
                                       class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300">
                                <span class="ml-3">
                                    <span class="block text-sm font-medium text-red-600">Cancel Event</span>
                                    <span class="block text-xs text-gray-500">Event will be cancelled and members notified</span>
                                </span>
                            </label>
                            @endif
                        </div>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Notes -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Additional Notes
                </h3>
            </div>
            <div class="p-6">
                <textarea name="notes" rows="4" class="input-field @error('notes') border-red-500 @enderror"
                          placeholder="Any additional information, special instructions, or notes for attendees...">{{ old('notes', $activity->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.activities.show', $activity->id) }}" 
               class="px-6 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" 
                    class="inline-flex items-center px-6 py-2.5 border border-transparent rounded-lg text-sm font-medium text-white bg-gradient-to-r from-amka-primary-600 to-amka-secondary-600 hover:from-amka-primary-700 hover:to-amka-secondary-700 transition-all duration-300 hover:scale-105">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                </svg>
                Update Event
            </button>
        </div>
    </form>
</div>

@include('admin.activities.partials.speaker-scripts')
@endsection