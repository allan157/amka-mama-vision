@extends('layouts.admin')

@section('title', 'Dashboard - Amka Mama Vision')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="mt-1 text-sm text-gray-600">
                Welcome back, {{ Auth::user()->name }}! Here's what's happening with your organization today.
            </p>
        </div>
        <div class="flex items-center space-x-3">
            <span class="inline-flex items-center px-3 py-1.5 text-sm font-medium bg-white border border-gray-300 rounded-lg text-gray-700">
                <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                {{ now()->format('l, F j, Y') }}
            </span>
            <button onclick="window.location.reload()" class="p-1.5 text-gray-600 hover:text-gray-900 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Members Card -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 hover:shadow-md transition-shadow duration-300">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-amka-primary-500 to-amka-primary-600 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Members</dt>
                            <dd>
                                <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_members']) }}</div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-2 border-t border-gray-100">
                <div class="text-sm">
                    <span class="font-medium text-green-600">+{{ $stats['new_members_this_month'] }}</span>
                    <span class="text-gray-500"> this month</span>
                </div>
            </div>
        </div>

        <!-- Active Members Card -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 hover:shadow-md transition-shadow duration-300">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Members</dt>
                            <dd>
                                <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['active_members']) }}</div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-2 border-t border-gray-100">
                <div class="text-sm">
                    <span class="font-medium text-{{ $stats['collection_rate'] >= 70 ? 'green' : ($stats['collection_rate'] >= 40 ? 'yellow' : 'red') }}-600">
                        {{ $stats['collection_rate'] }}%
                    </span>
                    <span class="text-gray-500"> collection rate</span>
                </div>
            </div>
        </div>

        <!-- Pending Approvals Card -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 hover:shadow-md transition-shadow duration-300">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-yellow-500 to-yellow-600 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Pending Approvals</dt>
                            <dd>
                                <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['pending_members']) }}</div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-2 border-t border-gray-100">
                <div class="text-sm">
                    <span class="font-medium text-yellow-600">{{ $stats['today_registrations'] }}</span>
                    <span class="text-gray-500"> new today</span>
                </div>
            </div>
        </div>

        <!-- Total Revenue Card -->
        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 hover:shadow-md transition-shadow duration-300">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Revenue</dt>
                            <dd>
                                <div class="text-2xl font-bold text-gray-900">KES {{ number_format($stats['total_payments'], 2) }}</div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-2 border-t border-gray-100">
                <div class="text-sm">
                    <span class="font-medium text-purple-600">KES {{ number_format($stats['today_payments'], 2) }}</span>
                    <span class="text-gray-500"> today</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Member Growth Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Member Growth</h3>
                    <p class="text-sm text-gray-500 mt-1">New members added over time</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amka-primary-100 text-amka-primary-800">
                        Last 6 months
                    </span>
                </div>
            </div>
            <div class="h-80 relative">
                <canvas id="memberGrowthChart"></canvas>
            </div>
        </div>

        <!-- Payment Trends Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Payment Trends</h3>
                    <p class="text-sm text-gray-500 mt-1">Monthly revenue collection</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        KES {{ number_format($stats['today_payments'], 0) }} today
                    </span>
                </div>
            </div>
            <div class="h-80 relative">
                <canvas id="paymentTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Analytics Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Member Distribution by County -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Member Distribution</h3>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
            <div class="space-y-3">
                @foreach($countyDistribution as $county)
                <div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-medium text-gray-700">{{ $county->county }}</span>
                        <span class="text-gray-600">{{ $county->total }} members</span>
                    </div>
                    <div class="mt-1 relative">
                        <div class="overflow-hidden h-2 text-xs flex rounded bg-gray-100">
                            <div style="width: {{ ($county->total / $stats['total_members']) * 100 }}%" 
                                 class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-gradient-to-r from-amka-primary-500 to-amka-primary-600">
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.members') }}" class="text-sm font-medium text-amka-primary-600 hover:text-amka-primary-700 flex items-center">
                    View all members
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Member Status Distribution -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Member Status</h3>
                <div class="flex items-center space-x-1">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    <span class="text-xs text-gray-500">Active</span>
                    <span class="w-2 h-2 rounded-full bg-yellow-500 ml-2"></span>
                    <span class="text-xs text-gray-500">Pending</span>
                </div>
            </div>
            <div class="h-48 relative">
                <canvas id="statusDistributionChart"></canvas>
            </div>
            <div class="grid grid-cols-2 gap-4 mt-4">
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <span class="text-2xl font-bold text-gray-900">{{ $statusDistribution['active'] }}</span>
                    <p class="text-xs text-gray-500 mt-1">Active</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <span class="text-2xl font-bold text-gray-900">{{ $statusDistribution['pending'] }}</span>
                    <p class="text-xs text-gray-500 mt-1">Pending</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <span class="text-2xl font-bold text-gray-900">{{ $statusDistribution['suspended'] }}</span>
                    <p class="text-xs text-gray-500 mt-1">Suspended</p>
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <span class="text-2xl font-bold text-gray-900">{{ $statusDistribution['inactive'] }}</span>
                    <p class="text-xs text-gray-500 mt-1">Inactive</p>
                </div>
            </div>
        </div>

        <!-- Top Members -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Top Contributors</h3>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
            <div class="space-y-4">
                @forelse($topMembers as $index => $member)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-amka-primary-100 to-amka-secondary-100 flex items-center justify-center">
                                <span class="text-sm font-bold text-amka-primary-600">{{ $index + 1 }}</span>
                            </div>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">{{ $member->first_name }} {{ $member->last_name }}</p>
                            <p class="text-xs text-gray-500">{{ $member->membership_number }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-900">KES {{ number_format($member->total_paid ?? 0, 2) }}</p>
                        <p class="text-xs text-gray-500">Total paid</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center py-4">No contribution data available</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Activity & Pending Approvals -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pending Approvals -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-yellow-50 to-yellow-100/50">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Pending Approvals
                    </h3>
                    @if($pendingApprovals->count() > 0)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        {{ $pendingApprovals->count() }} awaiting review
                    </span>
                    @endif
                </div>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($pendingApprovals as $member)
                <div class="p-6 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center flex-1">
                            <div class="flex-shrink-0">
                                @if($member->photo_path)
                                    <img src="{{ Storage::url($member->photo_path) }}" alt="" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-amka-primary-100 to-amka-secondary-100 flex items-center justify-center">
                                        <span class="text-sm font-bold text-amka-primary-600">
                                            {{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-4 flex-1">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $member->first_name }} {{ $member->last_name }}</p>
                                        <div class="flex items-center mt-1">
                                            <span class="text-xs text-gray-500">{{ $member->membership_number }}</span>
                                            <span class="mx-2 text-gray-300">•</span>
                                            <span class="text-xs text-gray-500">{{ $member->phone_number }}</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500">Registered</p>
                                        <p class="text-sm font-medium text-gray-900">{{ $member->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                            </svg>
                                            {{ $member->mpesa_transaction_code }}
                                        </span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            KES {{ number_format($member->registration_fee, 2) }}
                                        </span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('admin.members.show', $member->id) }}" 
                                           class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                                            View
                                        </a>
                                        <button onclick="verifyPayment({{ $member->id }})" 
                                                class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-lg text-white bg-green-600 hover:bg-green-700">
                                            Approve
                                        </button>
                                        <button onclick="rejectMember({{ $member->id }})" 
                                                class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-lg text-white bg-red-600 hover:bg-red-700">
                                            Reject
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-12 text-center">
                    <div class="w-16 h-16 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-gray-500 text-sm">No pending approvals</p>
                    <p class="text-xs text-gray-400 mt-1">All members have been processed</p>
                </div>
                @endforelse
                
                @if($pendingApprovals->count() > 0)
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    <a href="{{ route('admin.members', ['status' => 'pending']) }}" class="text-sm font-medium text-amka-primary-600 hover:text-amka-primary-700 flex items-center justify-center">
                        View all pending approvals
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-blue-100/50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Recent Activities
                </h3>
            </div>
            <div class="flow-root">
                <ul class="divide-y divide-gray-100">
                    @forelse($recentActivities as $activity)
                    <li class="p-6 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-{{ $activity['color'] }}-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-{{ $activity['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        @if($activity['type'] == 'registration')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                        @elseif($activity['type'] == 'payment')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        @endif
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $activity['title'] }}
                                </p>
                                <p class="text-sm text-gray-500 truncate">
                                    {{ $activity['description'] }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $activity['time']->diffForHumans() }}
                                </p>
                            </div>
                            @if(isset($activity['link']))
                            <a href="{{ $activity['link'] }}" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            @endif
                        </div>
                    </li>
                    @empty
                    <li class="p-12 text-center">
                        <p class="text-gray-500 text-sm">No recent activities</p>
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Upcoming Activities -->
    @if($upcomingActivities->count() > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-purple-100/50">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Upcoming Activities
                </h3>
                <a href="{{ route('admin.activities') }}" class="text-sm font-medium text-amka-primary-600 hover:text-amka-primary-700">
                    Manage Activities
                </a>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 p-6">
            @foreach($upcomingActivities as $activity)
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                <div class="text-xs font-semibold text-purple-600 uppercase tracking-wide">
                    {{ \Carbon\Carbon::parse($activity->date)->format('M d, Y') }}
                </div>
                <h4 class="text-sm font-bold text-gray-900 mt-2">{{ $activity->title }}</h4>
                <p class="text-xs text-gray-500 mt-1">{{ $activity->start_time->format('h:i A') }} - {{ $activity->end_time->format('h:i A') }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $activity->venue }}</p>
                <div class="mt-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                        {{ $activity->participants ? count(json_decode($activity->participants, true) ?? []) : 0 }} / {{ $activity->max_participants ?? '∞' }} attendees
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Modals -->
@include('admin.partials.verify-modal')
@include('admin.partials.reject-modal')

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Member Growth Chart
    const memberCtx = document.getElementById('memberGrowthChart').getContext('2d');
    new Chart(memberCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($memberGrowth, 'month')) !!},
            datasets: [{
                label: 'New Members',
                data: {!! json_encode(array_column($memberGrowth, 'count')) !!},
                borderColor: '#0ea5e9',
                backgroundColor: 'rgba(14, 165, 233, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#0ea5e9',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Payment Trend Chart
    const paymentCtx = document.getElementById('paymentTrendChart').getContext('2d');
    new Chart(paymentCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($paymentTrend, 'month')) !!},
            datasets: [{
                label: 'Revenue (KES)',
                data: {!! json_encode(array_column($paymentTrend, 'amount')) !!},
                backgroundColor: 'rgba(16, 185, 129, 0.2)',
                borderColor: '#10b981',
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) label += ': ';
                            if (context.parsed.y !== null) {
                                label += 'KES ' + new Intl.NumberFormat().format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KES ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Status Distribution Chart
    const statusCtx = document.getElementById('statusDistributionChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Pending', 'Suspended', 'Inactive'],
            datasets: [{
                data: [
                    {{ $statusDistribution['active'] }},
                    {{ $statusDistribution['pending'] }},
                    {{ $statusDistribution['suspended'] }},
                    {{ $statusDistribution['inactive'] }}
                ],
                backgroundColor: [
                    '#10b981',
                    '#f59e0b',
                    '#ef4444',
                    '#6b7280'
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return `${label}: ${value} members (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '70%'
        }
    });
});

// Verification Modal Functions
function verifyPayment(memberId) {
    document.getElementById('verifyMemberId').value = memberId;
    document.getElementById('verifyForm').action = `/admin/members/${memberId}/verify`;
    new bootstrap.Modal(document.getElementById('verifyModal')).show();
}

function rejectMember(memberId) {
    document.getElementById('rejectMemberId').value = memberId;
    document.getElementById('rejectForm').action = `/admin/members/${memberId}/reject`;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endpush