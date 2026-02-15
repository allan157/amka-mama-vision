@extends('layouts.admin')

@section('title', 'Member Details - ' . $member->first_name . ' ' . $member->last_name)

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.members') }}" class="p-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $member->first_name }} {{ $member->last_name }}</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Member since {{ $member->created_at->format('F d, Y') }} • {{ $member->membership_number }}
                </p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            @if($member->status == 'pending')
                <button onclick="verifyPayment({{ $member->id }})" 
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Approve Member
                </button>
            @endif
            
            <a href="{{ route('admin.members.edit', $member->id) }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Details
            </a>
            
            <button onclick="generateIdCard({{ $member->id }})" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
                ID Card
            </button>
        </div>
    </div>

    <!-- Member Status Banner -->
    @if($member->status == 'pending')
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        <span class="font-bold">Pending Approval:</span> This member has registered and is awaiting verification. 
                        Please verify the MPESA transaction code <span class="font-mono font-bold">{{ $member->mpesa_transaction_code }}</span> and approve the registration.
                    </p>
                </div>
            </div>
        </div>
    @elseif($member->status == 'suspended')
        <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-r-lg">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">
                        <span class="font-bold">Account Suspended:</span> This member's account has been suspended.
                        @if($member->notes)
                            <br>Reason: {{ $member->notes }}
                        @endif
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Member Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Payments</p>
                    <p class="text-2xl font-bold text-gray-900">KES {{ number_format($stats['total_payments'], 2) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $stats['payment_count'] }} transactions</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Contributions</p>
                    <p class="text-2xl font-bold text-gray-900">KES {{ number_format($stats['total_contributions'], 2) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $stats['contributions_count'] }} contributions</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Outstanding</p>
                    <p class="text-2xl font-bold text-gray-900">KES {{ number_format($stats['outstanding_balance'], 2) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Due balance</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Attendance</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['attendance_rate'] }}%</p>
                    <p class="text-xs text-gray-500 mt-1">Activity participation</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Member Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Personal Information
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-500">Full Name</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->first_name }} {{ $member->middle_name }} {{ $member->last_name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">National ID</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->national_id }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Date of Birth</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->date_of_birth->format('d M Y') }} ({{ $member->date_of_birth->age }} years)</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Phone Number</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->phone_number }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Email Address</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->email ?? 'Not provided' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Membership Type</p>
                            <p class="text-sm font-medium text-gray-900">{{ ucfirst($member->membership_type) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Location Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Location Information
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-500">County</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->county }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Sub County</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->sub_county }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Ward</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->ward }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Village/Estate</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->village }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Family & Next of Kin -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        Family & Next of Kin
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-500">Marital Status</p>
                            <p class="text-sm font-medium text-gray-900">{{ ucfirst($member->marital_status) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Number of Children</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->number_of_children }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Next of Kin</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->next_of_kin_name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Next of Kin Phone</p>
                            <p class="text-sm font-medium text-gray-900">{{ $member->next_of_kin_phone }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Relationship</p>
                            <p class="text-sm font-medium text-gray-900">{{ ucfirst($member->next_of_kin_relationship) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment History -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Payment History
                        </h3>
                        <button onclick="showAddPaymentModal({{ $member->id }})" 
                                class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-lg text-white bg-amka-primary-600 hover:bg-amka-primary-700">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Payment
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transaction ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($payments as $payment)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $payment->payment_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ $payment->transaction_id }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ ucfirst($payment->type) }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">KES {{ number_format($payment->amount, 2) }}</td>
                                <td class="px-6 py-4">
                                    @if($payment->status == 'completed')
                                        <span class="badge badge-success">Completed</span>
                                    @elseif($payment->status == 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @else
                                        <span class="badge badge-danger">{{ ucfirst($payment->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    No payment records found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($payments->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $payments->links() }}
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Profile Photo -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Profile Photo
                    </h3>
                </div>
                <div class="p-6 flex flex-col items-center">
                    @if($member->photo_path)
                        <img src="{{ Storage::url($member->photo_path) }}" alt="Profile Photo" 
                             class="w-32 h-32 rounded-full object-cover border-4 border-amka-primary-100">
                    @else
                        <div class="w-32 h-32 rounded-full bg-gradient-to-r from-amka-primary-100 to-amka-secondary-100 flex items-center justify-center">
                            <span class="text-4xl font-bold text-amka-primary-600">
                                {{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                            </span>
                        </div>
                    @endif
                    
                    @if($member->id_card_path)
                        <a href="{{ Storage::url($member->id_card_path) }}" target="_blank" 
                           class="mt-4 inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                            <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            View ID Card
                        </a>
                    @endif
                </div>
            </div>

            <!-- Member Status & Details -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Membership Details
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Status</span>
                        @switch($member->status)
                            @case('active')
                                <span class="badge badge-success">Active</span>
                                @break
                            @case('pending')
                                <span class="badge badge-warning">Pending</span>
                                @break
                            @case('suspended')
                                <span class="badge badge-danger">Suspended</span>
                                @break
                            @default
                                <span class="badge badge-info">{{ ucfirst($member->status) }}</span>
                        @endswitch
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Membership Type</span>
                        <span class="text-sm font-medium text-gray-900">{{ ucfirst($member->membership_type) }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Approval Date</span>
                        <span class="text-sm font-medium text-gray-900">
                            {{ $member->approval_date ? $member->approval_date->format('d M Y') : 'Not approved' }}
                        </span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Occupation</span>
                        <span class="text-sm font-medium text-gray-900">{{ $member->occupation }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Education Level</span>
                        <span class="text-sm font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $member->education_level)) }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Disability Status</span>
                        <span class="text-sm font-medium text-gray-900">{{ ucfirst($member->disability_status) }}</span>
                    </div>
                    
                    @if($member->special_skills)
                    <div class="pt-2">
                        <span class="text-sm text-gray-600 block mb-2">Skills & Talents</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach(explode(',', $member->special_skills) as $skill)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amka-primary-100 text-amka-primary-800">
                                    {{ trim($skill) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Quick Actions
                    </h3>
                </div>
                <div class="p-6 space-y-3">
                    @if($member->status == 'active')
                        <button onclick="suspendMember({{ $member->id }})" 
                                class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-lg text-sm font-medium text-white bg-orange-600 hover:bg-orange-700">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                            </svg>
                            Suspend Membership
                        </button>
                    @endif
                    
                    @if($member->status == 'suspended')
                        <button onclick="activateMember({{ $member->id }})" 
                                class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-lg text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Reactivate Membership
                        </button>
                    @endif
                    
                    <button onclick="sendMessage({{ $member->id }})" 
                            class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        Send SMS Message
                    </button>
                    
                    <button onclick="addContribution({{ $member->id }})" 
                            class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Record Contribution
                    </button>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Recent Activities
                    </h3>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($activities as $activity)
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $activity->title }}</p>
                                <p class="text-xs text-gray-500">{{ $activity->date->format('d M Y') }} • {{ $activity->start_time->format('h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-6 text-center">
                        <p class="text-sm text-gray-500">No activities attended yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
@include('admin.partials.verify-modal')
@include('admin.partials.reject-modal')
@include('admin.partials.suspend-modal')
@include('admin.partials.activate-modal')
@include('admin.partials.contribution-modal')
@include('admin.partials.message-modal')
@include('admin.partials.payment-modal')

<script>
function generateIdCard(memberId) {
    window.location.href = `/admin/members/${memberId}/id-card`;
}

function suspendMember(memberId) {
    document.getElementById('suspendMemberId').value = memberId;
    document.getElementById('suspendForm').action = `/admin/members/${memberId}/suspend`;
    new bootstrap.Modal(document.getElementById('suspendModal')).show();
}

function activateMember(memberId) {
    document.getElementById('activateMemberId').value = memberId;
    document.getElementById('activateForm').action = `/admin/members/${memberId}/activate`;
    new bootstrap.Modal(document.getElementById('activateModal')).show();
}

function sendMessage(memberId) {
    document.getElementById('messageMemberId').value = memberId;
    document.getElementById('messageForm').action = `/admin/members/${memberId}/message`;
    new bootstrap.Modal(document.getElementById('messageModal')).show();
}

function addContribution(memberId) {
    document.getElementById('contributionMemberId').value = memberId;
    document.getElementById('contributionForm').action = `/admin/members/${memberId}/contributions`;
    new bootstrap.Modal(document.getElementById('contributionModal')).show();
}

function showAddPaymentModal(memberId) {
    document.getElementById('paymentMemberId').value = memberId;
    document.getElementById('paymentForm').action = `/admin/members/${memberId}/payments`;
    new bootstrap.Modal(document.getElementById('paymentModal')).show();
}
</script>
@endsection