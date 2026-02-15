@extends('layouts.admin')

@section('title', 'SMS Management - Amka Mama Vision')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">SMS Management</h1>
            <p class="mt-1 text-sm text-gray-600">
                Send SMS notifications to members. <span class="font-semibold text-yellow-600">⚠️ DEMO MODE - No actual SMS sent</span>
            </p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('admin.sms.logs') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                View Logs
            </a>
            <button onclick="testSMS()" 
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg text-sm font-medium text-white bg-amka-primary-600 hover:bg-amka-primary-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Test SMS
            </button>
        </div>
    </div>

    <!-- Demo Mode Banner -->
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <span class="font-bold">SMS Demo Mode Active:</span> 
                    No actual SMS messages are being sent. All messages are logged to 
                    <code class="bg-yellow-100 px-1 py-0.5 rounded">storage/logs/sms-{{ date('Y-m-d') }}.log</code>
                    for testing purposes.
                </p>
                <p class="text-xs text-yellow-600 mt-1">
                    To enable real SMS, update <code class="bg-yellow-100 px-1 py-0.5 rounded">.env</code> with Africa's Talking credentials and change 
                    <code class="bg-yellow-100 px-1 py-0.5 rounded">SMS_DRIVER=africastalking</code>
                </p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">SMS Balance (Demo)</p>
                    <p class="text-2xl font-bold text-gray-900">KES {{ number_format($stats['balance'], 2) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Simulated balance</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Active Members</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['active_members']) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ number_format($stats['members_with_phone']) }} with phone</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Today's SMS</p>
                    <p class="text-2xl font-bold text-gray-900">{{ count($stats['recent_sms']) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Sent today (demo)</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Birthdays Today</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ \App\Models\Member::whereMonth('date_of_birth', now()->month)->whereDay('date_of_birth', now()->day)->count() }}
                    </p>
                    <button onclick="sendBirthdayWishes()" class="text-xs text-orange-600 hover:text-orange-700 mt-1">
                        Send wishes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- SMS Tabs -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px" aria-label="Tabs">
                <button onclick="showTab('single')" id="tab-single-btn" 
                        class="tab-btn active w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm"
                        data-tab="single">
                    Single SMS
                </button>
                <button onclick="showTab('bulk')" id="tab-bulk-btn" 
                        class="tab-btn w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm"
                        data-tab="bulk">
                    Bulk SMS
                </button>
                <button onclick="showTab('templates')" id="tab-templates-btn" 
                        class="tab-btn w-1/3 py-4 px-1 text-center border-b-2 font-medium text-sm"
                        data-tab="templates">
                    Templates
                </button>
            </nav>
        </div>

        <!-- Single SMS Tab -->
        <div id="tab-single" class="tab-content p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Send Single SMS</h3>
            <form action="{{ route('admin.sms.send.single') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">+254</span>
                            </div>
                            <input type="text" name="phone_number" 
                                   class="input-field pl-14"
                                   placeholder="712345678"
                                   required>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Enter 10-digit number (e.g., 712345678)</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Member</label>
                        <select onchange="fillMemberPhone(this)" class="input-field">
                            <option value="">Choose a member...</option>
                            @foreach(\App\Models\Member::where('status', 'active')->orderBy('first_name')->limit(50)->get() as $member)
                                <option value="{{ $member->phone_number }}">{{ $member->first_name }} {{ $member->last_name }} - {{ $member->membership_number }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Message <span class="text-red-500">*</span></label>
                    <textarea name="message" rows="4" class="input-field" 
                              placeholder="Type your message here..." 
                              maxlength="160"
                              required
                              onkeyup="updateCharCount(this)"></textarea>
                    <div class="flex justify-between mt-1">
                        <p class="text-xs text-gray-500">Max 160 characters. 1 SMS credit per message.</p>
                        <span class="text-xs font-medium char-count">0/160</span>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" 
                            class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg text-sm font-medium text-white bg-amka-primary-600 hover:bg-amka-primary-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Send SMS (Demo)
                    </button>
                </div>
            </form>
        </div>

        <!-- Bulk SMS Tab -->
        <div id="tab-bulk" class="tab-content hidden p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Send Bulk SMS</h3>
            <form action="{{ route('admin.sms.send.bulk') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recipients <span class="text-red-500">*</span></label>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="radio" name="recipients" value="all" id="recipients_all" 
                                   class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300"
                                   checked>
                            <label for="recipients_all" class="ml-3 block text-sm font-medium text-gray-700">
                                All Active Members ({{ \App\Models\Member::where('status', 'active')->count() }} members)
                            </label>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="radio" name="recipients" value="county" id="recipients_county" 
                                   class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300">
                            <label for="recipients_county" class="ml-3 block text-sm font-medium text-gray-700">
                                By County
                            </label>
                        </div>
                        <div class="ml-7" id="county_select_container" style="display: none;">
                            <select name="county" class="input-field mt-2">
                                <option value="">Select County</option>
                                @foreach($counties as $county)
                                    <option value="{{ $county }}">{{ $county }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="radio" name="recipients" value="membership_type" id="recipients_type" 
                                   class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300">
                            <label for="recipients_type" class="ml-3 block text-sm font-medium text-gray-700">
                                By Membership Type
                            </label>
                        </div>
                        <div class="ml-7" id="type_select_container" style="display: none;">
                            <select name="membership_type" class="input-field mt-2">
                                <option value="">Select Type</option>
                                @foreach($membershipTypes as $type)
                                    <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="radio" name="recipients" value="custom" id="recipients_custom" 
                                   class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300">
                            <label for="recipients_custom" class="ml-3 block text-sm font-medium text-gray-700">
                                Custom Phone Numbers
                            </label>
                        </div>
                        <div class="ml-7" id="custom_numbers_container" style="display: none;">
                            <textarea name="phone_numbers" rows="3" class="input-field mt-2" 
                                      placeholder="Enter phone numbers separated by commas (e.g., 0712345678, 0723456789)"></textarea>
                            <p class="text-xs text-gray-500 mt-1">Enter 10-digit numbers without country code</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Message <span class="text-red-500">*</span></label>
                    <textarea name="message" rows="4" class="input-field" 
                              placeholder="Type your bulk message here..."
                              maxlength="160"
                              required
                              onkeyup="updateCharCount(this, 'bulk-chars')"></textarea>
                    <div class="flex justify-between mt-1">
                        <p class="text-xs text-gray-500">Message will be sent to all selected recipients.</p>
                        <span class="text-xs font-medium" id="bulk-chars">0/160</span>
                    </div>
                </div>
                
                <div class="bg-blue-50 p-4 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <span class="font-bold">Demo Mode:</span> No actual SMS will be sent. 
                                Messages will be logged to file for testing.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" 
                            class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg text-sm font-medium text-white bg-amka-primary-600 hover:bg-amka-primary-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        Send Bulk SMS (Demo)
                    </button>
                </div>
            </form>
        </div>

        <!-- Templates Tab -->
        <div id="tab-templates" class="tab-content hidden p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">SMS Templates</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Birthday Wishes -->
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center mb-3">
                        <div class="w-10 h-10 rounded-lg bg-pink-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"></path>
                            </svg>
                        </div>
                        <h4 class="ml-3 font-medium text-gray-900">Birthday Wishes</h4>
                    </div>
                    <p class="text-sm text-gray-600 mb-3">
                        Send automated birthday wishes to members celebrating today.
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500">
                            {{ \App\Models\Member::whereMonth('date_of_birth', now()->month)->whereDay('date_of_birth', now()->day)->count() }} birthdays today
                        </span>
                        <button onclick="sendBirthdayWishes()" 
                                class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-lg text-white bg-pink-600 hover:bg-pink-700">
                            Send Wishes
                        </button>
                    </div>
                </div>
                
                <!-- Meeting Reminder -->
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center mb-3">
                        <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h4 class="ml-3 font-medium text-gray-900">Meeting Reminder</h4>
                    </div>
                    <p class="text-sm text-gray-600 mb-3">
                        Send reminders to members for upcoming meetings and events.
                    </p>
                    <select onchange="sendMeetingReminder(this.value)" class="input-field text-xs">
                        <option value="">Select meeting to remind...</option>
                        @foreach(\App\Models\Activity::where('date', '>=', now())->orderBy('date')->limit(5)->get() as $activity)
                            <option value="{{ $activity->id }}">
                                {{ $activity->title }} - {{ $activity->date->format('d M Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Contribution Reminder -->
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center mb-3">
                        <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h4 class="ml-3 font-medium text-gray-900">Contribution Reminder</h4>
                    </div>
                    <p class="text-sm text-gray-600 mb-3">
                        Remind members about pending monthly contributions.
                    </p>
                    <button onclick="sendContributionReminders()" 
                            class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-lg text-white bg-green-600 hover:bg-green-700">
                        Send Reminders
                    </button>
                </div>
                
                <!-- Custom Template -->
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center mb-3">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <h4 class="ml-3 font-medium text-gray-900">Custom Message</h4>
                    </div>
                    <p class="text-sm text-gray-600 mb-3">
                        Create and send a custom message to selected members.
                    </p>
                    <button onclick="showTab('bulk')" 
                            class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                        Go to Bulk SMS
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent SMS Logs Preview -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Recent SMS Activity (Demo Mode)
                </h3>
                <a href="{{ route('admin.sms.logs') }}" class="text-sm text-amka-primary-600 hover:text-amka-primary-700">
                    View All Logs →
                </a>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($stats['recent_sms'] as $sms)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($sms['timestamp'])->format('H:i:s') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900">
                            {{ $sms['phone'] }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 max-w-md truncate">
                            {{ $sms['message'] }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                            No SMS sent today in demo mode.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Test SMS Modal -->
<div id="testSMSModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="hideTestModal()"></div>
        
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Test SMS Service
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                Send a test message to verify SMS configuration.
                            </p>
                        </div>
                        
                        <form id="testSMSForm" action="{{ route('admin.sms.test') }}" method="POST" class="mt-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">+254</span>
                                    </div>
                                    <input type="text" name="phone_number" 
                                           class="input-field pl-14"
                                           placeholder="712345678"
                                           required>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="submit" form="testSMSForm" 
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                    Send Test SMS
                </button>
                <button type="button" onclick="hideTestModal()" 
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Tab switching
function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active', 'border-amka-primary-600', 'text-amka-primary-600');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Show selected tab
    document.getElementById(`tab-${tabName}`).classList.remove('hidden');
    
    // Activate button
    const btn = document.getElementById(`tab-${tabName}-btn`);
    btn.classList.add('active', 'border-amka-primary-600', 'text-amka-primary-600');
    btn.classList.remove('border-transparent', 'text-gray-500');
}

// Radio button handlers
document.querySelectorAll('input[name="recipients"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.getElementById('county_select_container').style.display = 
            this.value === 'county' ? 'block' : 'none';
        document.getElementById('type_select_container').style.display = 
            this.value === 'membership_type' ? 'block' : 'none';
        document.getElementById('custom_numbers_container').style.display = 
            this.value === 'custom' ? 'block' : 'none';
    });
});

// Character counter
function updateCharCount(textarea, targetId = null) {
    const count = textarea.value.length;
    const display = targetId ? document.getElementById(targetId) : textarea.nextElementSibling.querySelector('.char-count');
    if (display) {
        display.textContent = `${count}/160`;
        if (count > 140) {
            display.classList.add('text-orange-600');
        } else {
            display.classList.remove('text-orange-600');
        }
        if (count >= 160) {
            display.classList.add('text-red-600');
        } else {
            display.classList.remove('text-red-600');
        }
    }
}

// Fill phone number from member select
function fillMemberPhone(select) {
    if (select.value) {
        const phoneInput = document.querySelector('input[name="phone_number"]');
        if (phoneInput) {
            phoneInput.value = select.value;
        }
    }
}

// Modal functions
function testSMS() {
    document.getElementById('testSMSModal').classList.remove('hidden');
}

function hideTestModal() {
    document.getElementById('testSMSModal').classList.add('hidden');
}

// Send birthday wishes
function sendBirthdayWishes() {
    if (confirm('Send birthday wishes to members celebrating today?')) {
        window.location.href = '{{ route("admin.sms.birthdays") }}';
    }
}

// Send meeting reminder
function sendMeetingReminder(activityId) {
    if (activityId) {
        if (confirm('Send meeting reminder to participants?')) {
            window.location.href = `/admin/sms/meeting/${activityId}/remind`;
        }
    }
}

// Send contribution reminders
function sendContributionReminders() {
    if (confirm('Send contribution reminders to members with pending payments?')) {
        window.location.href = '{{ route("admin.sms.contributions.remind") }}';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Set default tab
    showTab('single');
    
    // Add character counter to all textareas
    document.querySelectorAll('textarea[maxlength="160"]').forEach(textarea => {
        updateCharCount(textarea);
    });
});
</script>

<style>
.tab-btn.active {
    border-bottom-width: 2px;
    border-color: #0ea5e9;
    color: #0ea5e9;
}
</style>
@endsection