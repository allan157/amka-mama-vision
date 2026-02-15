@extends('layouts.admin')

@section('title', 'Demographics Report - Amka Mama Vision')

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
                <h1 class="text-3xl font-bold text-gray-900">Demographics Report</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Understand your membership composition, diversity, and community distribution.
                </p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('admin.reports.demographics', ['export' => 'pdf']) }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export PDF
            </a>
            <a href="{{ route('admin.reports.demographics', ['export' => 'csv']) }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export CSV
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Members</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($summary['total_members']) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $summary['active_members'] }} Active</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Counties</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($data['county_distribution']->count()) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Represented</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Average Age</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $summary['avg_age'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Years</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Membership Types</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $data['membership_type']->count() }}</p>
                    <p class="text-xs text-gray-500 mt-1">Categories</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Geographic Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- County Distribution -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Member Distribution by County</h3>
                    <p class="text-sm text-gray-500 mt-1">Top 10 counties with highest membership</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    {{ $data['county_distribution']->sum('total') }} members
                </span>
            </div>
            <div class="h-80 relative">
                <canvas id="countyChart"></canvas>
            </div>
            <div class="mt-6 space-y-3">
                @foreach($data['county_distribution']->take(5) as $index => $county)
                <div>
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center">
                            <span class="w-5 h-5 rounded-full bg-blue-{{ ($index + 1) * 100 }} flex items-center justify-center text-white text-xs mr-2">
                                {{ $index + 1 }}
                            </span>
                            <span class="font-medium text-gray-700">{{ $county->county ?: 'Not Specified' }}</span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-600">{{ number_format($county->total) }} members</span>
                            <span class="text-xs text-gray-500 w-12 text-right">
                                {{ round(($county->total / $summary['total_members']) * 100, 1) }}%
                            </span>
                        </div>
                    </div>
                    <div class="mt-1 relative">
                        <div class="overflow-hidden h-2 text-xs flex rounded bg-gray-100">
                            <div style="width: {{ ($county->total / $summary['total_members']) * 100 }}%" 
                                 class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-gradient-to-r from-blue-500 to-blue-600 rounded-full">
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Age Distribution -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Age Distribution</h3>
                    <p class="text-sm text-gray-500 mt-1">Members by age group</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Avg: {{ $summary['avg_age'] }} years
                </span>
            </div>
            <div class="h-80 relative">
                <canvas id="ageChart"></canvas>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-4">
                @foreach($data['age_distribution'] as $age)
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-500">{{ $age['range'] }}</p>
                    <p class="text-lg font-bold text-gray-900">{{ number_format($age['count']) }}</p>
                    <p class="text-xs text-gray-600">{{ $age['percentage'] }}% of members</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Social & Economic Demographics -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Marital Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Marital Status</h3>
            <div class="h-64 relative">
                <canvas id="maritalChart"></canvas>
            </div>
            <div class="mt-4 space-y-2">
                @foreach($data['marital_status'] as $status)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="w-3 h-3 rounded-full 
                            @if($status->marital_status == 'married') bg-green-500
                            @elseif($status->marital_status == 'single') bg-blue-500
                            @elseif($status->marital_status == 'divorced') bg-yellow-500
                            @elseif($status->marital_status == 'widowed') bg-purple-500
                            @else bg-gray-500
                            @endif mr-2">
                        </span>
                        <span class="text-sm text-gray-600">{{ ucfirst($status->marital_status) }}</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="text-sm font-medium text-gray-900">{{ number_format($status->total) }}</span>
                        <span class="text-xs text-gray-500">{{ round(($status->total / $summary['total_members']) * 100, 1) }}%</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Education Level -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Education Level</h3>
            <div class="h-64 relative">
                <canvas id="educationChart"></canvas>
            </div>
            <div class="mt-4 space-y-2 max-h-48 overflow-y-auto">
                @foreach($data['education_level'] as $education)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $education->education_level)) }}</span>
                    <div class="flex items-center space-x-3">
                        <span class="text-sm font-medium text-gray-900">{{ number_format($education->total) }}</span>
                        <span class="text-xs text-gray-500">{{ round(($education->total / $summary['total_members']) * 100, 1) }}%</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Occupation -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Occupations</h3>
            <div class="space-y-4">
                @foreach($data['occupation'] as $index => $occupation)
                <div>
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center">
                            <span class="w-5 h-5 rounded-full bg-purple-{{ ($index + 1) * 100 }} flex items-center justify-center text-white text-xs mr-2">
                                {{ $index + 1 }}
                            </span>
                            <span class="font-medium text-gray-700">{{ $occupation->occupation ?: 'Not Specified' }}</span>
                        </div>
                        <span class="text-gray-600">{{ number_format($occupation->total) }}</span>
                    </div>
                    <div class="mt-1 relative">
                        <div class="overflow-hidden h-1.5 text-xs flex rounded bg-gray-100">
                            <div style="width: {{ ($occupation->total / $summary['total_members']) * 100 }}%" 
                                 class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-gradient-to-r from-purple-500 to-purple-600 rounded-full">
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Children Statistics -->
            <div class="mt-6 pt-6 border-t border-gray-100">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Family Statistics</h4>
                <div class="grid grid-cols-2 gap-3">
                    @php
                        $totalChildren = \App\Models\Member::sum('number_of_children');
                        $avgChildren = $summary['total_members'] > 0 ? round($totalChildren / $summary['total_members'], 1) : 0;
                    @endphp
                    <div class="bg-blue-50 rounded-lg p-3">
                        <p class="text-xs text-blue-600">Total Children</p>
                        <p class="text-xl font-bold text-blue-800">{{ number_format($totalChildren) }}</p>
                    </div>
                    <div class="bg-green-50 rounded-lg p-3">
                        <p class="text-xs text-green-600">Average per Member</p>
                        <p class="text-xl font-bold text-green-800">{{ $avgChildren }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Membership & Special Demographics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Membership Type Distribution -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Membership Type</h3>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                    {{ $data['membership_type']->sum('total') }} total
                </span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($data['membership_type'] as $type)
                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100/50 rounded-lg p-4 text-center">
                    <p class="text-2xl font-bold text-indigo-600">{{ number_format($type->total) }}</p>
                    <p class="text-xs text-gray-600 mt-1">{{ ucfirst($type->membership_type) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ round(($type->total / $summary['total_members']) * 100, 1) }}%</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Disability Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Disability Status</h3>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                    Inclusion & Accessibility
                </span>
            </div>
            <div class="h-48 relative">
                <canvas id="disabilityChart"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-4">
                @foreach($data['disability_status'] as $disability)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">{{ ucfirst($disability->disability_status) }}</span>
                    <span class="text-sm font-medium text-gray-900">{{ number_format($disability->total) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Skills & Talents Cloud -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Member Skills & Talents</h3>
                <p class="text-sm text-gray-500 mt-1">Special skills reported by members</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-pink-100 text-pink-800">
                Community Assets
            </span>
        </div>
        
        @php
            $allSkills = [];
            $members = \App\Models\Member::whereNotNull('special_skills')->get();
            foreach ($members as $member) {
                $skills = explode(',', $member->special_skills);
                foreach ($skills as $skill) {
                    $skill = trim($skill);
                    if (!empty($skill)) {
                        if (!isset($allSkills[$skill])) {
                            $allSkills[$skill] = 0;
                        }
                        $allSkills[$skill]++;
                    }
                }
            }
            arsort($allSkills);
            $topSkills = array_slice($allSkills, 0, 15);
        @endphp
        
        <div class="flex flex-wrap gap-3">
            @foreach($topSkills as $skill => $count)
            <div class="relative group">
                <div class="px-4 py-2 bg-gradient-to-r from-pink-500 to-purple-500 text-white rounded-lg text-sm font-medium hover:shadow-lg transition-all transform hover:-translate-y-1 cursor-pointer">
                    {{ $skill }}
                    <span class="ml-2 inline-flex items-center justify-center w-5 h-5 text-xs bg-white text-pink-600 rounded-full font-bold">
                        {{ $count }}
                    </span>
                </div>
                <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-1 bg-gray-900 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">
                    {{ $count }} {{ Str::plural('member', $count) }}
                </div>
            </div>
            @endforeach
        </div>
        
        @if(count($topSkills) == 0)
        <div class="text-center py-8">
            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
            </svg>
            <p class="text-gray-500 text-sm">No skill data available</p>
        </div>
        @endif
    </div>

    <!-- Demographics Summary Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                Demographics Summary
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Age Groups</h4>
                    <div class="space-y-2">
                        @foreach($data['age_distribution'] as $age)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ $age['range'] }}</span>
                            <span class="font-medium text-gray-900">{{ $age['percentage'] }}%</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Top Counties</h4>
                    <div class="space-y-2">
                        @foreach($data['county_distribution']->take(4) as $county)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ $county->county ?: 'Not Specified' }}</span>
                            <span class="font-medium text-gray-900">{{ number_format($county->total) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Marital Status</h4>
                    <div class="space-y-2">
                        @foreach($data['marital_status'] as $status)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ ucfirst($status->marital_status) }}</span>
                            <span class="font-medium text-gray-900">{{ number_format($status->total) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Education</h4>
                    <div class="space-y-2">
                        @foreach($data['education_level']->take(4) as $education)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ ucfirst(str_replace('_', ' ', $education->education_level)) }}</span>
                            <span class="font-medium text-gray-900">{{ number_format($education->total) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // County Distribution Chart
    const countyCtx = document.getElementById('countyChart').getContext('2d');
    new Chart(countyCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($data['county_distribution']->take(10)->pluck('county')->map(function($item) { 
                return $item ?: 'Not Specified'; 
            })) !!},
            datasets: [{
                label: 'Number of Members',
                data: {!! json_encode($data['county_distribution']->take(10)->pluck('total')) !!},
                backgroundColor: [
                    'rgba(14, 165, 233, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(139, 92, 246, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(6, 182, 212, 0.8)',
                    'rgba(168, 85, 247, 0.8)',
                    'rgba(249, 115, 22, 0.8)',
                ],
                borderWidth: 0,
                borderRadius: 6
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
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                }
            }
        }
    });

    // Age Distribution Chart
    const ageCtx = document.getElementById('ageChart').getContext('2d');
    new Chart(ageCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($data['age_distribution'], 'range')) !!},
            datasets: [{
                label: 'Number of Members',
                data: {!! json_encode(array_column($data['age_distribution'], 'count')) !!},
                backgroundColor: 'rgba(16, 185, 129, 0.8)',
                borderColor: '#10b981',
                borderWidth: 1,
                borderRadius: 6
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
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                }
            }
        }
    });

    // Marital Status Chart
    const maritalCtx = document.getElementById('maritalChart').getContext('2d');
    new Chart(maritalCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($data['marital_status']->pluck('marital_status')->map(function($item) { 
                return ucfirst($item); 
            })) !!},
            datasets: [{
                data: {!! json_encode($data['marital_status']->pluck('total')) !!},
                backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#8b5cf6', '#6b7280'],
                borderWidth: 0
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
            cutout: '60%'
        }
    });

    // Education Chart
    const educationCtx = document.getElementById('educationChart').getContext('2d');
    new Chart(educationCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($data['education_level']->pluck('education_level')->map(function($item) { 
                return ucfirst(str_replace('_', ' ', $item)); 
            })) !!},
            datasets: [{
                data: {!! json_encode($data['education_level']->pluck('total')) !!},
                backgroundColor: [
                    '#0ea5e9',
                    '#10b981',
                    '#8b5cf6',
                    '#f59e0b',
                    '#ef4444',
                    '#6b7280',
                    '#ec4899',
                ],
                borderWidth: 0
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
            cutout: '60%'
        }
    });

    // Disability Chart
    const disabilityCtx = document.getElementById('disabilityChart').getContext('2d');
    new Chart(disabilityCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($data['disability_status']->pluck('disability_status')->map(function($item) { 
                return ucfirst($item); 
            })) !!},
            datasets: [{
                data: {!! json_encode($data['disability_status']->pluck('total')) !!},
                backgroundColor: ['#f59e0b', '#ef4444', '#8b5cf6', '#6b7280', '#10b981'],
                borderWidth: 0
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
            cutout: '60%'
        }
    });
});
</script>
@endsection