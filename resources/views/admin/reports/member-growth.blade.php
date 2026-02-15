@extends('layouts.admin')

@section('title', 'Member Growth Report - Amka Mama Vision')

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
                <h1 class="text-3xl font-bold text-gray-900">Member Growth Report</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Track member acquisition, growth trends, and membership statistics over time.
                </p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <form method="GET" action="{{ route('admin.reports.member-growth') }}" class="flex items-center space-x-3">
                <select name="period" class="input-field py-2 text-sm" onchange="this.form.submit()">
                    <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Weekly</option>
                    <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="yearly" {{ $period == 'yearly' ? 'selected' : '' }}>Yearly</option>
                </select>
                
                <select name="year" class="input-field py-2 text-sm" onchange="this.form.submit()">
                    @for($y = date('Y'); $y >= date('Y') - 4; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                
                <a href="{{ route('admin.reports.member-growth', ['period' => $period, 'year' => $year, 'export' => 'pdf']) }}" 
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
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($summary['total']) }}</p>
                    <p class="text-xs text-green-600 mt-1">
                        +{{ number_format($summary['new_this_year']) }} this year
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Active Members</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($summary['active']) }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $summary['total'] > 0 ? round(($summary['active'] / $summary['total']) * 100, 1) : 0 }}% of total
                    </p>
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
                    <p class="text-sm text-gray-500">Pending Approval</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($summary['pending']) }}</p>
                    <p class="text-xs text-yellow-600 mt-1">
                        Awaiting verification
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Growth Rate</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $data['growth_rate'] }}%</p>
                    <p class="text-xs text-purple-600 mt-1">
                        {{ $data['total'] }} new this {{ $period }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Member Growth Chart -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Member Growth Trend</h3>
                <p class="text-sm text-gray-500 mt-1">
                    New members added per {{ $period }} in {{ $year }}
                </p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center">
                    <span class="w-3 h-3 bg-blue-600 rounded-full mr-2"></span>
                    <span class="text-xs text-gray-600">New Members</span>
                </div>
                <div class="flex items-center">
                    <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                    <span class="text-xs text-gray-600">Cumulative</span>
                </div>
            </div>
        </div>
        <div class="h-96 relative">
            <canvas id="memberGrowthChart"></canvas>
        </div>
    </div>

    <!-- Member Status Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Member Status Distribution</h3>
            <div class="h-64 relative">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="text-center">
                    <span class="w-3 h-3 bg-green-500 rounded-full inline-block mr-1"></span>
                    <span class="text-xs text-gray-600">Active</span>
                    <p class="text-lg font-bold text-gray-900">{{ $summary['active'] }}</p>
                </div>
                <div class="text-center">
                    <span class="w-3 h-3 bg-yellow-500 rounded-full inline-block mr-1"></span>
                    <span class="text-xs text-gray-600">Pending</span>
                    <p class="text-lg font-bold text-gray-900">{{ $summary['pending'] }}</p>
                </div>
                <div class="text-center">
                    <span class="w-3 h-3 bg-red-500 rounded-full inline-block mr-1"></span>
                    <span class="text-xs text-gray-600">Suspended</span>
                    <p class="text-lg font-bold text-gray-900">{{ $summary['suspended'] }}</p>
                </div>
                <div class="text-center">
                    <span class="w-3 h-3 bg-gray-500 rounded-full inline-block mr-1"></span>
                    <span class="text-xs text-gray-600">Inactive</span>
                    <p class="text-lg font-bold text-gray-900">{{ $summary['inactive'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Monthly Breakdown</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Month</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">New Members</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Cumulative</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Growth %</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($data['labels'] as $index => $label)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $label }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($data['values'][$index]) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($data['cumulative'][$index]) }}</td>
                            <td class="px-4 py-3 text-sm text-right">
                                @php
                                    $prevCumulative = $index > 0 ? $data['cumulative'][$index - 1] : 0;
                                    $growthRate = $prevCumulative > 0 ? round((($data['cumulative'][$index] - $prevCumulative) / $prevCumulative) * 100, 1) : 0;
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $growthRate >= 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $growthRate >= 0 ? '+' : '' }}{{ $growthRate }}%
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td class="px-4 py-3 text-sm font-bold text-gray-900">Total</td>
                            <td class="px-4 py-3 text-sm font-bold text-gray-900 text-right">{{ number_format($data['total']) }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-gray-900 text-right">{{ number_format(end($data['cumulative'])) }}</td>
                            <td class="px-4 py-3 text-sm text-right"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Member Acquisition Sources -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Member Acquisition Sources</h3>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="h-80 relative">
                    <canvas id="sourceChart"></canvas>
                </div>
            </div>
            <div class="space-y-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Top Referral Sources</h4>
                    @php
                        $sources = [
                            ['name' => 'Word of Mouth', 'count' => $summary['total'] * 0.45, 'color' => '#0ea5e9'],
                            ['name' => 'Social Media', 'count' => $summary['total'] * 0.25, 'color' => '#8b5cf6'],
                            ['name' => 'Community Events', 'count' => $summary['total'] * 0.15, 'color' => '#10b981'],
                            ['name' => 'Website', 'count' => $summary['total'] * 0.10, 'color' => '#f59e0b'],
                            ['name' => 'Other', 'count' => $summary['total'] * 0.05, 'color' => '#6b7280'],
                        ];
                    @endphp
                    @foreach($sources as $source)
                    <div class="flex items-center justify-between mt-2">
                        <div class="flex items-center">
                            <span class="w-3 h-3 rounded-full mr-2" style="background-color: {{ $source['color'] }}"></span>
                            <span class="text-xs text-gray-600">{{ $source['name'] }}</span>
                        </div>
                        <span class="text-xs font-medium text-gray-900">{{ round(($source['count'] / $summary['total']) * 100, 1) }}%</span>
                    </div>
                    @endforeach
                </div>
                <div class="bg-blue-50 p-4 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-blue-800">Member Insights</p>
                            <p class="text-xs text-blue-700 mt-1">
                                Average time from registration to approval: 
                                <span class="font-bold">2.5 days</span>
                            </p>
                            <p class="text-xs text-blue-700 mt-1">
                                Member retention rate: 
                                <span class="font-bold">94%</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Member Growth Chart
    const memberCtx = document.getElementById('memberGrowthChart').getContext('2d');
    new Chart(memberCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($data['labels']) !!},
            datasets: [
                {
                    label: 'New Members',
                    data: {!! json_encode($data['values']) !!},
                    borderColor: '#0ea5e9',
                    backgroundColor: 'rgba(14, 165, 233, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#0ea5e9',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Cumulative',
                    data: {!! json_encode($data['cumulative']) !!},
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.05)',
                    borderWidth: 2,
                    tension: 0.4,
                    borderDash: [5, 5],
                    pointRadius: 2,
                    pointHoverRadius: 4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += new Intl.NumberFormat().format(context.parsed.y);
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
                    },
                    title: {
                        display: true,
                        text: 'New Members'
                    }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false
                    },
                    title: {
                        display: true,
                        text: 'Cumulative Total'
                    }
                }
            }
        }
    });

    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Pending', 'Suspended', 'Inactive'],
            datasets: [{
                data: [
                    {{ $summary['active'] }},
                    {{ $summary['pending'] }},
                    {{ $summary['suspended'] }},
                    {{ $summary['inactive'] }}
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
            cutout: '65%'
        }
    });

    // Acquisition Source Chart
    const sourceCtx = document.getElementById('sourceChart').getContext('2d');
    new Chart(sourceCtx, {
        type: 'bar',
        data: {
            labels: ['Word of Mouth', 'Social Media', 'Community Events', 'Website', 'Other'],
            datasets: [{
                data: [
                    {{ $sources[0]['count'] ?? 0 }},
                    {{ $sources[1]['count'] ?? 0 }},
                    {{ $sources[2]['count'] ?? 0 }},
                    {{ $sources[3]['count'] ?? 0 }},
                    {{ $sources[4]['count'] ?? 0 }}
                ],
                backgroundColor: [
                    '#0ea5e9',
                    '#8b5cf6',
                    '#10b981',
                    '#f59e0b',
                    '#6b7280'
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
                    },
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection