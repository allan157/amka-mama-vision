<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contributions Report - {{ $year }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #f59e0b;
            padding-bottom: 20px;
        }
        .logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0ea5e9, #ec4899);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 20px;
            font-weight: bold;
        }
        .title {
            font-size: 22px;
            font-weight: bold;
            color: #f59e0b;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 12px;
            color: #666;
        }
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        .card {
            background: #f8fafc;
            border-radius: 8px;
            padding: 15px;
            border-left: 4px solid #f59e0b;
        }
        .card-title {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .card-value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        .card-trend {
            font-size: 9px;
            color: #666;
            margin-top: 5px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #f59e0b;
            margin-top: 25px;
            margin-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .table th {
            background: #f59e0b;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 10px;
        }
        .table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table tr:last-child td {
            border-bottom: none;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        .stat-box {
            background: #f8fafc;
            border-radius: 8px;
            padding: 15px;
        }
        .stat-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .amount {
            text-align: right;
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-warning {
            background: #fed7aa;
            color: #92400e;
        }
        .progress-circle {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto;
        }
        .progress-circle-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 28px;
            font-weight: bold;
            color: #f59e0b;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #666;
            font-size: 9px;
        }
        .watermark {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 40px;
            color: rgba(245, 158, 11, 0.1);
            font-weight: bold;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="watermark">AMKA MAMA VISION</div>
    
    <div class="header">
        <div class="logo">AMV</div>
        <div class="title">Contributions Report</div>
        <div class="subtitle">Amka Mama Vision - Women Empowerment Organization</div>
        <div class="subtitle">Period: {{ Carbon\Carbon::create()->month($month)->format('F') }} {{ $year }}</div>
        <div class="subtitle">Generated: {{ now()->format('d F Y, h:i A') }}</div>
    </div>
    
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card">
            <div class="card-title">Monthly Collection</div>
            <div class="card-value">KES {{ number_format($summary['month_total'], 2) }}</div>
            <div class="card-trend">{{ Carbon\Carbon::create()->month($month)->format('F') }} {{ $year }}</div>
        </div>
        <div class="card">
            <div class="card-title">Year to Date</div>
            <div class="card-value">KES {{ number_format($summary['year_total'], 2) }}</div>
            <div class="card-trend">{{ $year }} Total</div>
        </div>
        <div class="card">
            <div class="card-title">Pending Collections</div>
            <div class="card-value">KES {{ number_format($summary['pending_total'], 2) }}</div>
            <div class="card-trend">{{ number_format(\App\Models\Contribution::where('status', 'pending')->count()) }} pending</div>
        </div>
        <div class="card">
            <div class="card-title">Collection Rate</div>
            <div class="card-value">{{ $summary['collection_rate'] }}%</div>
            <div class="card-trend">Target: 90%</div>
        </div>
    </div>
    
    <!-- Compliance Rate -->
    <div class="grid-2">
        <div class="stat-box">
            <div class="stat-label">Monthly Compliance Rate</div>
            <div style="display: flex; align-items: center; justify-content: space-around; margin-top: 15px;">
                @php
                    $activeMembers = \App\Models\Member::where('status', 'active')->count();
                    $paidMembers = \App\Models\Contribution::whereYear('payment_date', $year)
                        ->whereMonth('payment_date', $month)
                        ->where('status', 'paid')
                        ->distinct('member_id')
                        ->count('member_id');
                    $complianceRate = $activeMembers > 0 ? round(($paidMembers / $activeMembers) * 100, 1) : 0;
                    $pendingMembers = $activeMembers - $paidMembers;
                @endphp
                
                <div style="text-align: center;">
                    <div style="font-size: 36px; font-weight: bold; color: #f59e0b;">{{ $complianceRate }}%</div>
                    <div style="font-size: 11px; color: #666; margin-top: 5px;">Compliance Rate</div>
                </div>
                
                <div style="text-align: center;">
                    <div style="font-size: 24px; font-weight: bold;">{{ number_format($paidMembers) }}</div>
                    <div style="font-size: 11px; color: #666;">Paid Members</div>
                    <div style="font-size: 18px; font-weight: bold; color: #f59e0b; margin-top: 10px;">{{ number_format($pendingMembers) }}</div>
                    <div style="font-size: 11px; color: #666;">Pending</div>
                </div>
            </div>
            
            <div style="margin-top: 20px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                    <span style="font-size: 10px;">Collection Progress</span>
                    <span style="font-size: 10px; font-weight: bold;">{{ $complianceRate }}% of {{ number_format($activeMembers) }} active members</span>
                </div>
                <div style="width: 100%; height: 12px; background: #e2e8f0; border-radius: 6px; overflow: hidden;">
                    <div style="height: 100%; width: {{ $complianceRate }}%; background: linear-gradient(90deg, #f59e0b, #fbbf24); border-radius: 6px;"></div>
                </div>
            </div>
        </div>
        
        <div class="stat-box">
            <div class="stat-label">Contribution Summary</div>
            <table style="width: 100%; margin-top: 15px;">
                <tr>
                    <td style="padding: 8px 0;">Total Contributions</td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($data['contributions']->count()) }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;">Average Contribution</td>
                    <td style="text-align: right; font-weight: bold;">KES {{ number_format($data['summary']['average_amount'], 2) }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;">Highest Contribution</td>
                    <td style="text-align: right; font-weight: bold;">
                        KES {{ number_format($data['contributions']->max('amount'), 2) }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;">Lowest Contribution</td>
                    <td style="text-align: right; font-weight: bold;">
                        KES {{ number_format($data['contributions']->min('amount'), 2) }}
                    </td>
                </tr>
            </table>
        </div>
    </div>
    
    <!-- Monthly Collection Trend -->
    <div class="section-title">Monthly Collection Trend - {{ $year }}</div>
    
    @php
        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyData[] = \App\Models\Contribution::whereYear('payment_date', $year)
                ->whereMonth('payment_date', $m)
                ->where('status', 'paid')
                ->sum('amount');
        }
        $maxMonthlyAmount = max($monthlyData);
    @endphp
    
    <table class="table">
        <thead>
            <tr>
                <th>Month</th>
                <th class="amount">Amount (KES)</th>
                <th>% of Year</th>
                <th>Trend</th>
            </tr>
        </thead>
        <tbody>
            @foreach(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] as $index => $monthName)
            @php
                $amount = $monthlyData[$index];
                $percentage = $summary['year_total'] > 0 ? round(($amount / $summary['year_total']) * 100, 1) : 0;
            @endphp
            <tr>
                <td><strong>{{ $monthName }}</strong></td>
                <td class="amount">KES {{ number_format($amount, 2) }}</td>
                <td class="amount">{{ $percentage }}%</td>
                <td style="width: 200px;">
                    <div style="width: 100%; height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden;">
                        <div style="height: 100%; width: {{ $maxMonthlyAmount > 0 ? ($amount / $maxMonthlyAmount) * 100 : 0 }}%; background: linear-gradient(90deg, #f59e0b, #fbbf24); border-radius: 4px;"></div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot style="background: #f1f5f9;">
            <tr>
                <td><strong>Total</strong></td>
                <td class="amount"><strong>KES {{ number_format($summary['year_total'], 2) }}</strong></td>
                <td class="amount"><strong>100%</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    
    <!-- Contribution by Type -->
    <div class="section-title">Contributions by Type</div>
    
    <table style="width: 60%; margin-bottom: 25px;">
        @foreach($data['summary']['by_type'] as $type => $stats)
        <tr>
            <td style="padding: 8px 0;">
                <span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; margin-right: 8px;
                    @if($loop->index % 4 == 0) background: #0ea5e9;
                    @elseif($loop->index % 4 == 1) background: #10b981;
                    @elseif($loop->index % 4 == 2) background: #8b5cf6;
                    @else background: #f59e0b;
                    @endif">
                </span>
                {{ ucfirst($type) }}
            </td>
            <td style="text-align: right;">{{ number_format($stats['count']) }} transactions</td>
            <td style="text-align: right; font-weight: bold; width: 120px;">KES {{ number_format($stats['amount'], 2) }}</td>
            <td style="text-align: right; color: #666; width: 60px;">
                {{ $data['summary']['total_amount'] > 0 ? round(($stats['amount'] / $data['summary']['total_amount']) * 100, 1) : 0 }}%
            </td>
        </tr>
        @endforeach
    </table>
    
    <!-- Top Contributors -->
    <div class="section-title">Top Contributors - {{ Carbon\Carbon::create()->month($month)->format('F') }} {{ $year }}</div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Rank</th>
                <th>Member Name</th>
                <th>Membership No</th>
                <th>Phone</th>
                <th class="amount">Amount</th>
                <th>Contribution Type</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @php
                $topContributors = \App\Models\Contribution::with('member')
                    ->whereYear('payment_date', $year)
                    ->whereMonth('payment_date', $month)
                    ->where('status', 'paid')
                    ->orderBy('amount', 'desc')
                    ->take(15)
                    ->get();
            @endphp
            
            @foreach($topContributors as $index => $contribution)
            <tr>
                <td><strong>{{ $index + 1 }}</strong></td>
                <td>{{ $contribution->member->first_name ?? 'Deleted' }} {{ $contribution->member->last_name ?? '' }}</td>
                <td>{{ $contribution->member->membership_number ?? 'N/A' }}</td>
                <td>{{ $contribution->member->phone_number ?? 'N/A' }}</td>
                <td class="amount"><strong>KES {{ number_format($contribution->amount, 2) }}</strong></td>
                <td>{{ ucfirst($contribution->contribution_type) }}</td>
                <td>{{ $contribution->payment_date->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Outstanding Contributions -->
    <div class="section-title">Outstanding Contributions</div>
    
    @php
        $pendingContributions = \App\Models\Contribution::with('member')
            ->where('status', 'pending')
            ->orWhere('status', 'overdue')
            ->orderBy('due_date')
            ->take(20)
            ->get();
    @endphp
    
    @if($pendingContributions->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>Member</th>
                <th>Membership No</th>
                <th>Type</th>
                <th>Month/Year</th>
                <th class="amount">Amount</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendingContributions as $contribution)
            <tr>
                <td>{{ $contribution->member->first_name ?? 'Deleted' }} {{ $contribution->member->last_name ?? '' }}</td>
                <td>{{ $contribution->member->membership_number ?? 'N/A' }}</td>
                <td>{{ ucfirst($contribution->contribution_type) }}</td>
                <td>{{ Carbon\Carbon::parse($contribution->month)->format('F Y') }}</td>
                <td class="amount">KES {{ number_format($contribution->amount, 2) }}</td>
                <td>{{ $contribution->due_date->format('d/m/Y') }}</td>
                <td>
                    @if($contribution->status == 'pending')
                        <span class="badge badge-warning">Pending</span>
                    @elseif($contribution->status == 'overdue')
                        <span style="background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 12px; font-size: 9px; font-weight: bold;">Overdue</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p style="text-align: center; padding: 20px; background: #f8fafc; border-radius: 8px;">No outstanding contributions. All members are up to date!</p>
    @endif
    
    <!-- Collection Performance Summary -->
    <div class="section-title">Collection Performance Summary</div>
    
    <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
        <div style="width: 48%; background: #f8fafc; border-radius: 8px; padding: 15px;">
            <h4 style="font-size: 12px; margin-top: 0; margin-bottom: 15px; color: #f59e0b;">Year-over-Year Comparison</h4>
            @php
                $lastYearTotal = \App\Models\Contribution::whereYear('payment_date', $year - 1)
                    ->where('status', 'paid')
                    ->sum('amount');
                $growthRate = $lastYearTotal > 0 ? round((($summary['year_total'] - $lastYearTotal) / $lastYearTotal) * 100, 1) : 0;
                $lastMonthTotal = \App\Models\Contribution::whereYear('payment_date', $year)
                    ->whereMonth('payment_date', $month - 1)
                    ->where('status', 'paid')
                    ->sum('amount');
                $monthlyGrowth = $lastMonthTotal > 0 ? round((($summary['month_total'] - $lastMonthTotal) / $lastMonthTotal) * 100, 1) : 0;
            @endphp
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 5px 0;">{{ $year - 1 }} Total</td>
                    <td style="text-align: right;">KES {{ number_format($lastYearTotal, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">{{ $year }} Total</td>
                    <td style="text-align: right;"><strong>KES {{ number_format($summary['year_total'], 2) }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Growth Rate</td>
                    <td style="text-align: right;">
                        <span style="color: {{ $growthRate >= 0 ? '#10b981' : '#ef4444' }}; font-weight: bold;">
                            {{ $growthRate >= 0 ? '+' : '' }}{{ $growthRate }}%
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Month-over-Month</td>
                    <td style="text-align: right;">
                        <span style="color: {{ $monthlyGrowth >= 0 ? '#10b981' : '#ef4444' }}; font-weight: bold;">
                            {{ $monthlyGrowth >= 0 ? '+' : '' }}{{ $monthlyGrowth }}%
                        </span>
                    </td>
                </tr>
            </table>
        </div>
        
        <div style="width: 48%; background: #f8fafc; border-radius: 8px; padding: 15px;">
            <h4 style="font-size: 12px; margin-top: 0; margin-bottom: 15px; color: #f59e0b;">Collection Forecast</h4>
            @php
                $avgMonthly = $summary['year_total'] / 12;
                $remainingMonths = 12 - $month;
                $projectedTotal = $summary['year_total'] + ($avgMonthly * $remainingMonths);
                $projectedCompliance = min(100, round($complianceRate + (($complianceRate / $month) * $remainingMonths), 1));
            @endphp
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 5px 0;">Average Monthly</td>
                    <td style="text-align: right;">KES {{ number_format($avgMonthly, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Projected Year End</td>
                    <td style="text-align: right;"><strong>KES {{ number_format($projectedTotal, 2) }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Projected Compliance</td>
                    <td style="text-align: right;"><strong>{{ $projectedCompliance }}%</strong></td>
                </tr>
                <tr>
                    <td style="padding: 5px 0;">Target Achievement</td>
                    <td style="text-align: right;">
                        @if($projectedCompliance >= 90)
                            <span style="color: #10b981;">On Track</span>
                        @else
                            <span style="color: #f59e0b;">Needs Improvement</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>
    
    <div style="margin-top: 30px;">
        <p style="font-size: 10px; color: #666;">
            <strong>Report Generated By:</strong> {{ auth()->user()->name ?? 'Admin' }} | 
            <strong>Date:</strong> {{ now()->format('d F Y') }} | 
            <strong>Time:</strong> {{ now()->format('h:i A') }}
        </p>
    </div>
    
    <div class="footer">
        <p>Amka Mama Vision - Empowering Women Through Unity</p>
        <p>This contributions report tracks member payments and collection performance.</p>
        <p>For inquiries, contact: finance@amkamama.org | Tel: 07XX-XXX-XXX</p>
    </div>
</body>
</html>
@endsection