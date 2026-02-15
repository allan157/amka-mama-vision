@extends('layouts.admin')

@section('title', 'Financial Report - Amka Mama Vision')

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
                <h1 class="text-3xl font-bold text-gray-900">Financial Report</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Analyze revenue, payment trends, and financial performance.
                </p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <form method="GET" action="{{ route('admin.reports.financial') }}" class="flex items-center space-x-3">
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
                
                <select name="type" class="input-field py-2 text-sm" onchange="this.form.submit()">
                    <option value="all" {{ $type == 'all' ? 'selected' : '' }}>All Payments</option>
                    <option value="registration" {{ $type == 'registration' ? 'selected' : '' }}>Registration Fees</option>
                    <option value="monthly" {{ $type == 'monthly' ? 'selected' : '' }}>Monthly Contributions</option>
                    <option value="special" {{ $type == 'special' ? 'selected' : '' }}>Special Contributions</option>
                </select>
                
                <a href="{{ route('admin.reports.financial', ['period' => $period, 'year' => $year, 'type' => $type, 'export' => 'pdf']) }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export PDF
                </a>
            </form>
        </div>
    </div>

    <!-- Financial Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Revenue</p>
                    <p class="text-3xl font-bold mt-1">KES {{ number_format($summary['total_revenue'], 2) }}</p>
                    <p class="text-xs text-blue-100 mt-2">
                        All time total
                    </p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">{{ $year }} Revenue</p>
                    <p class="text-3xl font-bold mt-1">KES {{ number_format($summary['year_revenue'], 2) }}</p>
                    <p class="text-xs text-green-100 mt-2">
                        {{ $summary['total_revenue'] > 0 ? round(($summary['year_revenue'] / $summary['total_revenue']) * 100, 1) : 0 }}% of total
                    </p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">This Month</p>
                    <p class="text-3xl font-bold mt-1">KES {{ number_format($summary['month_revenue'], 2) }}</p>
                    <p class="text-xs text-purple-100 mt-2">
                        {{ now()->format('F Y') }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm">Pending Payments</p>
                    <p class="text-3xl font-bold mt-1">KES {{ number_format($summary['pending_payments'], 2) }}</p>
                    <p class="text-xs text-orange-100 mt-2">
                        Awaiting verification
                    </p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Chart -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Revenue Trend</h3>
                <p class="text-sm text-gray-500 mt-1">
                    {{ ucfirst($period) }} revenue for {{ $year }} - {{ $type == 'all' ? 'All Payments' : ucfirst($type) . ' Fees' }}
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Avg: KES {{ number_format($data['average'], 2) }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    Max: KES {{ number_format($data['max'], 2) }}
                </span>
            </div>
        </div>
        <div class="h-96 relative">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Revenue Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Payment Type Distribution -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Revenue by Payment Type</h3>
            <div class="h-64 relative">
                <canvas id="paymentTypeChart"></canvas>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                        <span class="text-sm text-gray-600">Registration Fees</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm font-medium text-gray-900">KES {{ number_format($summary['registration_fees'], 2) }}</span>
                        <span class="text-xs text-gray-500">{{ $summary['total_revenue'] > 0 ? round(($summary['registration_fees'] / $summary['total_revenue']) * 100, 1) : 0 }}%</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                        <span class="text-sm text-gray-600">Monthly Contributions</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm font-medium text-gray-900">KES {{ number_format($summary['monthly_contributions'], 2) }}</span>
                        <span class="text-xs text-gray-500">{{ $summary['total_revenue'] > 0 ? round(($summary['monthly_contributions'] / $summary['total_revenue']) * 100, 1) : 0 }}%</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-purple-500 rounded-full mr-2"></span>
                        <span class="text-sm text-gray-600">Special Contributions</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm font-medium text-gray-900">KES {{ number_format($summary['special_contributions'], 2) }}</span>
                        <span class="text-xs text-gray-500">{{ $summary['total_revenue'] > 0 ? round(($summary['special_contributions'] / $summary['total_revenue']) * 100, 1) : 0 }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Method Distribution -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Revenue by Payment Method</h3>
            <div class="h-64 relative">
                <canvas id="paymentMethodChart"></canvas>
            </div>
            @php
                $mpesaTotal = \App\Models\Payment::where('payment_method', 'mpesa')->where('status', 'completed')->sum('amount');
                $cashTotal = \App\Models\Payment::where('payment_method', 'cash')->where('status', 'completed')->sum('amount');
                $chequeTotal = \App\Models\Payment::where('payment_method', 'cheque')->where('status', 'completed')->sum('amount');
                $bankTotal = \App\Models\Payment::where('payment_method', 'bank_transfer')->where('status', 'completed')->sum('amount');
                $otherTotal = \App\Models\Payment::whereNotIn('payment_method', ['mpesa', 'cash', 'cheque', 'bank_transfer'])->where('status', 'completed')->sum('amount');
            @endphp
            <div class="mt-4 grid grid-cols-2 gap-4">
                <div>
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                        <span class="text-xs text-gray-600">MPESA</span>
                    </div>
                    <p class="text-sm font-bold text-gray-900 mt-1">KES {{ number_format($mpesaTotal, 2) }}</p>
                </div>
                <div>
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></span>
                        <span class="text-xs text-gray-600">Cash</span>
                    </div>
                    <p class="text-sm font-bold text-gray-900 mt-1">KES {{ number_format($cashTotal, 2) }}</p>
                </div>
                <div>
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                        <span class="text-xs text-gray-600">Bank Transfer</span>
                    </div>
                    <p class="text-sm font-bold text-gray-900 mt-1">KES {{ number_format($bankTotal, 2) }}</p>
                </div>
                <div>
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-purple-500 rounded-full mr-2"></span>
                        <span class="text-xs text-gray-600">Cheque</span>
                    </div>
                    <p class="text-sm font-bold text-gray-900 mt-1">KES {{ number_format($chequeTotal, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Transaction Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                Recent Transactions
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transaction ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Member</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach(\App\Models\Payment::with('member')->where('status', 'completed')->latest()->take(20)->get() as $payment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $payment->payment_date->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900">
                            {{ $payment->transaction_id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $payment->member->first_name ?? '' }} {{ $payment->member->last_name ?? '' }}</div>
                            <div class="text-xs text-gray-500">{{ $payment->member->membership_number ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($payment->type == 'registration') bg-blue-100 text-blue-800
                                @elseif($payment->type == 'monthly') bg-green-100 text-green-800
                                @else bg-purple-100 text-purple-800
                                @endif">
                                {{ ucfirst($payment->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">
                            KES {{ number_format($payment->amount, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="badge badge-success">Completed</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Financial Insights -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <h4 class="text-sm font-bold text-gray-900">Growth Analysis</h4>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600">Year over Year Growth</span>
                    @php
                        $lastYearRevenue = \App\Models\Payment::whereYear('created_at', $year - 1)->where('status', 'completed')->sum('amount');
                        $yoyGrowth = $lastYearRevenue > 0 ? round((($summary['year_revenue'] - $lastYearRevenue) / $lastYearRevenue) * 100, 1) : 0;
                    @endphp
                    <span class="text-sm font-bold {{ $yoyGrowth >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $yoyGrowth >= 0 ? '+' : '' }}{{ $yoyGrowth }}%
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600">Month over Month Growth</span>
                    @php
                        $lastMonthRevenue = \App\Models\Payment::whereMonth('created_at', now()->subMonth()->month)
                            ->whereYear('created_at', now()->year)
                            ->where('status', 'completed')
                            ->sum('amount');
                        $momGrowth = $lastMonthRevenue > 0 ? round((($summary['month_revenue'] - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) : 0;
                    @endphp
                    <span class="text-sm font-bold {{ $momGrowth >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $momGrowth >= 0 ? '+' : '' }}{{ $momGrowth }}%
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600">Average Transaction Value</span>
                    <span class="text-sm font-bold text-gray-900">KES {{ number_format($summary['average_payment'], 2) }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h4 class="text-sm font-bold text-gray-900">Payment Insights</h4>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600">MPESA Percentage</span>
                    <span class="text-sm font-bold text-gray-900">
                        {{ $summary['total_revenue'] > 0 ? round(($mpesaTotal / $summary['total_revenue']) * 100, 1) : 0 }}%
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600">Cash Percentage</span>
                    <span class="text-sm font-bold text-gray-900">
                        {{ $summary['total_revenue'] > 0 ? round(($cashTotal / $summary['total_revenue']) * 100, 1) : 0 }}%
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600">Registration Fee Contribution</span>
                    <span class="text-sm font-bold text-gray-900">
                        {{ $summary['total_revenue'] > 0 ? round(($summary['registration_fees'] / $summary['total_revenue']) * 100, 1) : 0 }}%
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h4 class="text-sm font-bold text-gray-900">Forecast</h4>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600">Projected Year End</span>
                    @php
                        $monthlyAvg = $summary['month_revenue'];
                        $monthsRemaining = 12 - now()->month;
                        $projected = $summary['year_revenue'] + ($monthlyAvg * $monthsRemaining);
                    @endphp
                    <span class="text-sm font-bold text-gray-900">KES {{ number_format($projected, 2) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600">Collection Target</span>
                    <span class="text-sm font-bold text-green-600">94%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600">Outstanding Balance</span>
                    <span class="text-sm font-bold text-orange-600">KES {{ number_format($summary['pending_payments'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($data['labels']) !!},
            datasets: [{
                label: 'Revenue',
                data: {!! json_encode($data['values']) !!},
                backgroundColor: 'rgba(14, 165, 233, 0.2)',
                borderColor: '#0ea5e9',
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false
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
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        callback: function(value) {
                            return 'KES ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Payment Type Chart
    const typeCtx = document.getElementById('paymentTypeChart').getContext('2d');
    new Chart(typeCtx, {
        type: 'doughnut',
        data: {
            labels: ['Registration Fees', 'Monthly Contributions', 'Special Contributions'],
            datasets: [{
                data: [
                    {{ $summary['registration_fees'] }},
                    {{ $summary['monthly_contributions'] }},
                    {{ $summary['special_contributions'] }}
                ],
                backgroundColor: ['#0ea5e9', '#10b981', '#8b5cf6'],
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
                            return `${label}: KES ${value.toLocaleString()} (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '65%'
        }
    });

    // Payment Method Chart
    const methodCtx = document.getElementById('paymentMethodChart').getContext('2d');
    new Chart(methodCtx, {
        type: 'doughnut',
        data: {
            labels: ['MPESA', 'Cash', 'Bank Transfer', 'Cheque', 'Other'],
            datasets: [{
                data: [
                    {{ $mpesaTotal }},
                    {{ $cashTotal }},
                    {{ $bankTotal }},
                    {{ $chequeTotal }},
                    {{ $otherTotal }}
                ],
                backgroundColor: ['#10b981', '#f59e0b', '#3b82f6', '#8b5cf6', '#6b7280'],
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
                            return `${label}: KES ${value.toLocaleString()} (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '65%'
        }
    });
});
</script>
@endsection