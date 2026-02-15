@extends('layouts.admin')

@section('title', 'Activities Report - Amka Mama Vision')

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
                <h1 class="text-3xl font-bold text-gray-900">Activities & Events Report</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Track event participation, attendance trends, and member engagement.
                </p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <form method="GET" action="{{ route('admin.reports.activities') }}" class="flex items-center space-x-3">
                <select name="period" class="input-field py-2 text-sm" onchange="this.form.submit()">
                    <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="quarterly" {{ $period == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                </select>
                
                <select name="year" class="input-field py-2 text-sm" onchange="this.form.submit()">
                    @for($y = date('Y'); $y >= date('Y') - 4; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                
                <a href="{{ route('admin.reports.activities', ['period' => $period, 'year' => $year, 'export' => 'pdf']) }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export PDF
                </a>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Activities</p>
                    <p class="text-3xl font-bold mt-1">{{ number_format($summary['total_activities']) }}</p>
                    <p class="text-xs text-blue-100 mt-2">
                        {{ $year }} Activities
                    </p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Upcoming Events</p>
                    <p class="text-3xl font-bold mt-1">{{ number_format($summary['upcoming_activities']) }}</p>
                    <p class="text-xs text-green-100 mt-2">
                        Scheduled
                    </p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Past Events</p>
                    <p class="text-3xl font-bold mt-1">{{ number_format($summary['past_activities']) }}</p>
                    <p class="text-xs text-purple-100 mt-2">
                        Completed
                    </p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm">Avg. Attendance</p>
                    <p class="text-3xl font-bold mt-1">{{ number_format($summary['average_participation'], 1) }}</p>
                    <p class="text-xs text-orange-100 mt-2">
                        Per event
                    </p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Trends Chart -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Activity Participation Trend</h3>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $period == 'monthly' ? 'Monthly' : 'Quarterly' }} activity count for {{ $year }}
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    Total: {{ number_format($data['total']) }} events
                </span>
            </div>
        </div>
        <div class="h-80 relative">
            <canvas id="activityTrendChart"></canvas>
        </div>
    </div>

    <!-- Activity Type Distribution & Top Events -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Activity Type Distribution -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Activities by Type</h3>
            <div class="h-64 relative">
                <canvas id="activityTypeChart"></canvas>
            </div>
            @php
                $activityTypes = \App\Models\Activity::select('activity_type', DB::raw('count(*) as total'))
                    ->whereYear('date', $year)
                    ->groupBy('activity_type')
                    ->orderBy('total', 'desc')
                    ->get();
            @endphp
            <div class="mt-6 space-y-3">
                @foreach($activityTypes as $type)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="w-3 h-3 rounded-full 
                            @if($type->activity_type == 'meeting') bg-blue-500
                            @elseif($type->activity_type == 'training') bg-green-500
                            @elseif($type->activity_type == 'event') bg-purple-500
                            @elseif($type->activity_type == 'workshop') bg-orange-500
                            @else bg-gray-500
                            @endif mr-2">
                        </span>
                        <span class="text-sm text-gray-600">{{ ucfirst($type->activity_type) }}</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="text-sm font-medium text-gray-900">{{ number_format($type->total) }}</span>
                        <span class="text-xs text-gray-500">{{ $data['total'] > 0 ? round(($type->total / $data['total']) * 100, 1) : 0 }}%</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Top Attended Events -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Most Attended Events</h3>
            <div class="space-y-4">
                @php
                    $topEvents = \App\Models\Activity::whereYear('date', $year)
                        ->orderByRaw('JSON_LENGTH(participants) DESC')
                        ->take(5)
                        ->get();
                @endphp
                @foreach($topEvents as $index => $event)
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 rounded-full bg-{{ ['blue', 'green', 'purple', 'orange', 'pink'][$index] }}-100 flex items-center justify-center">
                            <span class="text-sm font-bold text-{{ ['blue', 'green', 'purple', 'orange', 'pink'][$index] }}-600">
                                {{ $index + 1 }}
                            </span>
                        </div>
                    </div>
                    <div class="ml-3 flex-1">
                        <div class="flex items-center justify-between">
                            <h4 class="text-sm font-medium text-gray-900">{{ $event->title }}</h4>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                {{ count(json_decode($event->participants ?? '[]', true)) }} attendees
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $event->date->format('d M Y') }} • {{ $event->start_time->format('h:i A') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-1">{{ $event->venue }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Attendance Rate -->
            <div class="mt-6 pt-6 border-t border-gray-100">
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">Overall Attendance Rate</span>
                        <span class="text-sm font-bold text-blue-600">{{ $summary['average_participation'] }}%</span>
                    </div>
                    <div class="relative h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-blue-500 to-purple-500 rounded-full" 
                             style="width: {{ min($summary['average_participation'], 100) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        Based on total member participation across all events
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Member Participation Leaders -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Top Participating Members
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rank</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Member</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Membership No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Events Attended</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Participation Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php
                        $members = \App\Models\Member::where('status', 'active')->get();
                        $participationData = [];
                        foreach ($members as $member) {
                            $activities = \App\Models\Activity::whereYear('date', $year)
                                ->where(function($q) use ($member) {
                                    $q->whereJsonContains('participants', (string) $member->id)
                                      ->orWhereJsonContains('participants', $member->id);
                                })->count();
                            if ($activities > 0) {
                                $participationData[] = [
                                    'member' => $member,
                                    'count' => $activities,
                                    'rate' => $data['total'] > 0 ? round(($activities / $data['total']) * 100, 1) : 0
                                ];
                            }
                        }
                        usort($participationData, function($a, $b) {
                            return $b['count'] <=> $a['count'];
                        });
                        $topParticipants = array_slice($participationData, 0, 10);
                    @endphp
                    
                    @foreach($topParticipants as $index => $data)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full 
                                    @if($index == 0) bg-yellow-100 text-yellow-800
                                    @elseif($index == 1) bg-gray-100 text-gray-800
                                    @elseif($index == 2) bg-orange-100 text-orange-800
                                    @else bg-blue-50 text-blue-800
                                    @endif text-xs font-bold">
                                    {{ $index + 1 }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-amka-primary-100 to-amka-secondary-100 flex items-center justify-center">
                                        <span class="text-xs font-bold text-amka-primary-600">
                                            {{ substr($data['member']->first_name ?? 'A', 0, 1) }}{{ substr($data['member']->last_name ?? 'M', 0, 1) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $data['member']->first_name ?? '' }} {{ $data['member']->last_name ?? '' }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $data['member']->membership_number ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $data['member']->phone_number ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">
                            {{ number_format($data['count']) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                {{ $data['rate'] }}%
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900">Upcoming Events</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
            @php
                $upcomingEvents = \App\Models\Activity::where('date', '>=', now())
                    ->orderBy('date')
                    ->orderBy('start_time')
                    ->take(6)
                    ->get();
            @endphp
            
            @forelse($upcomingEvents as $event)
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse mr-2"></div>
                            <span class="text-xs font-semibold text-green-600 uppercase tracking-wide">
                                {{ $event->date->diffForHumans() }}
                            </span>
                        </div>
                        <h4 class="text-base font-bold text-gray-900 mt-2">{{ $event->title }}</h4>
                        <div class="mt-2 space-y-1">
                            <div class="flex items-center text-xs text-gray-500">
                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ $event->date->format('l, d M Y') }}
                            </div>
                            <div class="flex items-center text-xs text-gray-500">
                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $event->start_time->format('h:i A') }} - {{ $event->end_time->format('h:i A') }}
                            </div>
                            <div class="flex items-center text-xs text-gray-500">
                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ $event->venue }}
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ ucfirst($event->activity_type) }}
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ count(json_decode($event->participants ?? '[]', true)) }} / {{ $event->max_participants ?? '∞' }} registered
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-8">
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="text-gray-500 text-sm">No upcoming events scheduled</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Event Calendar Preview -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900">Activity Calendar</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-7 gap-1">
                @php
                    $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                    $currentMonth = now()->month;
                    $currentYear = now()->year;
                    $firstDay = Carbon\Carbon::create($currentYear, $currentMonth, 1);
                    $daysInMonth = $firstDay->daysInMonth;
                    $startingDay = $firstDay->dayOfWeekIso - 1;
                @endphp
                
                @foreach($days as $day)
                    <div class="text-center text-xs font-medium text-gray-500 py-2">{{ $day }}</div>
                @endforeach
                
                @for($i = 0; $i < $startingDay; $i++)
                    <div class="aspect-square p-2"></div>
                @endfor
                
                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $date = Carbon\Carbon::create($currentYear, $currentMonth, $day);
                        $hasEvent = \App\Models\Activity::whereDate('date', $date)->exists();
                        $eventCount = \App\Models\Activity::whereDate('date', $date)->count();
                    @endphp
                    <div class="aspect-square p-2 border border-gray-100 rounded-lg hover:bg-gray-50 transition-colors {{ $hasEvent ? 'bg-blue-50 border-blue-200' : '' }}">
                        <div class="flex flex-col h-full">
                            <span class="text-sm {{ $hasEvent ? 'font-bold text-blue-600' : 'text-gray-700' }}">{{ $day }}</span>
                            @if($hasEvent)
                                <span class="text-xs text-blue-600 mt-auto">{{ $eventCount }} event{{ $eventCount > 1 ? 's' : '' }}</span>
                            @endif
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Activity Trend Chart
    const trendCtx = document.getElementById('activityTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($data['labels']) !!},
            datasets: [{
                label: 'Number of Activities',
                data: {!! json_encode($data['values']) !!},
                borderColor: '#8b5cf6',
                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#8b5cf6',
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
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) label += ': ';
                            if (context.parsed.y !== null) {
                                label += context.parsed.y + ' activities';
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
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                }
            }
        }
    });

    // Activity Type Chart
    const typeCtx = document.getElementById('activityTypeChart').getContext('2d');
    new Chart(typeCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($activityTypes->pluck('activity_type')->map(function($item) { 
                return ucfirst($item); 
            })) !!},
            datasets: [{
                data: {!! json_encode($activityTypes->pluck('total')) !!},
                backgroundColor: ['#3b82f6', '#10b981', '#8b5cf6', '#f59e0b', '#6b7280'],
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
                            return `${label}: ${value} events (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });
});
</script>
@endsection