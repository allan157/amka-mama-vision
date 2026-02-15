@extends('layouts.admin')

@section('title', 'Analytics Dashboard - Amka Mama Vision')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.reports.index') }}" class="p-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Analytics Dashboard</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Real-time insights into your organization's performance and member engagement.
                </p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                <span class="w-2 h-2 bg-green-500 rounded-full mr-1 animate-pulse"></span>
                Live Data
            </span>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Members</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ number_format($data['member_trends']['cumulative'][11] ?? $data['member_trends']['total'] ?? 0) }}</h3>
                    <div class="flex items-center mt-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            +{{ $data['member_trends']['total'] ?? 0 }} this year
                        </span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Revenue</p>
                    <h3 class="text-3xl font-bold text-gray-900">KES {{ number_format($data['payment_trends']['total'] ?? 0, 2) }}</h3>
                    <div class="flex items-center mt-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            KES {{ number_format($data['payment_trends']['values'][11] ?? $data['payment_trends']['average'] ?? 0, 2) }} this month
                        </span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Pending Approvals</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ number_format($data['pending_approvals']) }}</h3>
                    <div class="flex items-center mt-2">
                        <a href="{{ route('admin.members', ['status' => 'pending']) }}" class="text-xs text-amka-primary-600 hover:text-amka-primary-700">
                            Review now →
                        </a>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Collection Rate</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $data['collection_rate'] }}%</h3>
                    <div class="flex items-center mt-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $data['collection_rate'] >= 70 ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            {{ $data['collection_rate'] >= 70 ? 'On Track' : 'Needs Attention' }}
                        </span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Member Growth Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Member Growth</h3>
                    <p class="text-sm text-gray-500">Last 12 months</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    Growth Rate: {{ $data['member_trends']['growth_rate'] ?? 0 }}%
                </span>
            </div>
            <div class="h-64 relative">
                <canvas id="memberGrowthMiniChart"></canvas>
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Revenue Trend</h3>
                    <p class="text-sm text-gray-500">Last 12 months</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Avg: KES {{ number_format($data['payment_trends']['average'] ?? 0, 2) }}
                </span>
            </div>
            <div class="h-64 relative">
                <canvas id="revenueMiniChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Top Counties -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Counties</h3>
            <div class="space-y-4">
                @foreach($data['top_counties'] as $index => $county)
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <div class="flex items-center">
                            <span class="w-5 h-5 rounded-full bg-blue-{{ ($index + 1) * 100 }} flex items-center justify-center text-white text-xs mr-2">
                                {{ $index + 1 }}
                            </span>
                            <span class="font-medium text-gray-700">{{ $county->county ?: 'Not Specified' }}</span>
                        </div>
                        <span class="text-gray-600">{{ number_format($county->total) }}</span>
                    </div>
                    <div class="relative h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full" 
                             style="width: {{ ($county->total / $data['top_counties']->sum('total')) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.reports.demographics') }}" class="text-sm text-amka-primary-600 hover:text-amka-primary-700 flex items-center justify-center">
                    View Full Demographics
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activities</h3>
            <div class="space-y-4">
                @forelse($data['recent_activities'] as $activity)
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $activity->title }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $activity->date->format('d M Y') }} • {{ $activity->start_time->format('h:i A') }}
                        </p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center py-4">No recent activities</p>
                @endforelse
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.reports.activities') }}" class="text-sm text-amka-primary-600 hover:text-amka-primary-700 flex items-center justify-center">
                    View All Activities
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Upcoming Birthdays -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Upcoming Birthdays 🎂</h3>
            <div class="space-y-4">
                @forelse($data['upcoming_birthdays'] as $member)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center">
                                <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">{{ $member->first_name }} {{ $member->last_name }}</p>
                            <p class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($member->date_of_birth)->format('d M') }} • {{ $member->days_until }} days
                            </p>
                        </div>
                    </div>
                    <button onclick="sendBirthdayWish({{ $member->id }})" 
                            class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded-lg text-white bg-pink-600 hover:bg-pink-700">
                        Send Wish
                    </button>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center py-4">No birthdays in the next 7 days</p>
                @endforelse
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <button onclick="sendAllBirthdayWishes()" class="text-sm text-pink-600 hover:text-pink-700 flex items-center justify-center w-full">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Send All Birthday Wishes
                </button>
            </div>
        </div>
    </div>

    <!-- Member Retention & Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Member Retention Rate -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Member Retention</h3>
                    <p class="text-sm text-gray-500">Year to date</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $data['member_retention'] >= 80 ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                    {{ $data['member_retention'] }}% Retention Rate
                </span>
            </div>
            <div class="relative h-4 bg-gray-100 rounded-full overflow-hidden mb-6">
                <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-green-500 to-green-600 rounded-full" 
                     style="width: {{ min($data['member_retention'], 100) }}%"></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500">Members at Start of Year</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($data['member_trends']['cumulative'][0] ?? 0) }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500">Active Members Now</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format(\App\Models\Member::where('status', 'active')->count()) }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500">New This Year</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($data['member_trends']['total'] ?? 0) }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500">Retained Members</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format(($data['member_retention'] / 100) * ($data['member_trends']['cumulative'][0] ?? 0)) }}</p>
                </div>
            </div>
        </div>

        <!-- Performance Indicators -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Key Performance Indicators</h3>
            <div class="space-y-5">
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="text-gray-600">Member Satisfaction</span>
                        <span class="font-bold text-gray-900">92%</span>
                    </div>
                    <div class="relative h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-green-500 to-green-600 rounded-full" style="width: 92%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="text-gray-600">Event Participation</span>
                        <span class="font-bold text-gray-900">{{ $data['collection_rate'] }}%</span>
                    </div>
                    <div class="relative h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full" style="width: {{ $data['collection_rate'] }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="text-gray-600">Payment Compliance</span>
                        <span class="font-bold text-gray-900">{{ $data['collection_rate'] }}%</span>
                    </div>
                    <div class="relative h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-purple-500 to-purple-600 rounded-full" style="width: {{ $data['collection_rate'] }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <span class="text-gray-600">Data Completeness</span>
                        <span class="font-bold text-gray-900">88%</span>
                    </div>
                    <div class="relative h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-orange-500 to-orange-600 rounded-full" style="width: 88%"></div>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 pt-6 border-t border-gray-100">
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center">
                        <p class="text-2xl font-bold text-amka-primary-600">{{ $data['member_trends']['growth_rate'] ?? 0 }}%</p>
                        <p class="text-xs text-gray-500 mt-1">YoY Growth</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-amka-primary-600">{{ $data['payment_trends']['growth_rate'] ?? 0 }}%</p>
                        <p class="text-xs text-gray-500 mt-1">Revenue Growth</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.reports.member-growth', ['export' => 'pdf']) }}" 
               class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors group">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">Download Member Report</p>
                    <p class="text-xs text-gray-500">PDF • Full member list</p>
                </div>
            </a>
            
            <a href="{{ route('admin.reports.financial', ['export' => 'pdf']) }}" 
               class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors group">
                <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">Financial Summary</p>
                    <p class="text-xs text-gray-500">PDF • YTD revenue</p>
                </div>
            </a>
            
            <a href="{{ route('admin.sms.index') }}" 
               class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors group">
                <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">Send Bulk SMS</p>
                    <p class="text-xs text-gray-500">Communicate with members</p>
                </div>
            </a>
            
            <a href="{{ route('admin.reports.custom') }}" 
               class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors group">
                <div class="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">Custom Report</p>
                    <p class="text-xs text-gray-500">Build your own</p>
                </div>
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Member Growth Mini Chart
    const memberCtx = document.getElementById('memberGrowthMiniChart').getContext('2d');
    new Chart(memberCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($data['member_trends']['labels'] ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']) !!},
            datasets: [{
                data: {!! json_encode($data['member_trends']['values'] ?? array_fill(0, 12, 0)) !!},
                borderColor: '#0ea5e9',
                backgroundColor: 'rgba(14, 165, 233, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointRadius: 3,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.03)'
                    }
                }
            }
        }
    });

    // Revenue Mini Chart
    const revenueCtx = document.getElementById('revenueMiniChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($data['payment_trends']['labels'] ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']) !!},
            datasets: [{
                data: {!! json_encode($data['payment_trends']['values'] ?? array_fill(0, 12, 0)) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointRadius: 3,
                pointHoverRadius: 5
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
                    grid: {
                        color: 'rgba(0, 0, 0, 0.03)'
                    },
                    ticks: {
                        callback: function(value) {
                            return 'KES ' + (value / 1000).toFixed(0) + 'k';
                        }
                    }
                }
            }
        }
    });
});

// Birthday wish functions
function sendBirthdayWish(memberId) {
    if (confirm('Send birthday wishes to this member?')) {
        fetch(`/admin/sms/birthday/${memberId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                alert('Birthday wishes sent successfully!');
            } else {
                alert('Failed to send birthday wishes.');
            }
        });
    }
}

function sendAllBirthdayWishes() {
    if (confirm('Send birthday wishes to all members celebrating birthdays this week?')) {
        window.location.href = '{{ route("admin.sms.birthdays") }}';
    }
}
</script>
@endsection