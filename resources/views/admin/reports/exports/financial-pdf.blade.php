<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Report - {{ $year }}</title>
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
            border-bottom: 2px solid #10b981;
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
            color: #10b981;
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
            border-left: 4px solid #10b981;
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
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table th {
            background: #10b981;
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
        .amount {
            text-align: right;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #666;
            font-size: 9px;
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
        .watermark {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 40px;
            color: rgba(16, 185, 129, 0.1);
            font-weight: bold;
            z-index: -1;
        }
        .total-row {
            background: #f1f5f9;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="watermark">AMKA MAMA VISION</div>
    
    <div class="header">
        <div class="logo">AMV</div>
        <div class="title">Financial Report</div>
        <div class="subtitle">Amka Mama Vision - Women Empowerment Organization</div>
        <div class="subtitle">Period: {{ $period }} - {{ $year }} | Type: {{ $type == 'all' ? 'All Payments' : ucfirst($type) }}</div>
        <div class="subtitle">Generated: {{ now()->format('d F Y, h:i A') }}</div>
    </div>
    
    <div class="summary-cards">
        <div class="card">
            <div class="card-title">Total Revenue</div>
            <div class="card-value">KES {{ number_format($summary['total_revenue'], 2) }}</div>
            <div class="card-trend">All time total</div>
        </div>
        <div class="card">
            <div class="card-title">{{ $year }} Revenue</div>
            <div class="card-value">KES {{ number_format($summary['year_revenue'], 2) }}</div>
            <div class="card-trend">{{ $summary['total_revenue'] > 0 ? round(($summary['year_revenue'] / $summary['total_revenue']) * 100, 1) : 0 }}% of total</div>
        </div>
        <div class="card">
            <div class="card-title">This Month</div>
            <div class="card-value">KES {{ number_format($summary['month_revenue'], 2) }}</div>
            <div class="card-trend">{{ now()->format('F Y') }}</div>
        </div>
        <div class="card">
            <div class="card-title">Pending Payments</div>
            <div class="card-value">KES {{ number_format($summary['pending_payments'], 2) }}</div>
            <div class="card-trend">Awaiting verification</div>
        </div>
    </div>
    
    <h3 style="font-size: 14px; margin-bottom: 15px;">{{ ucfirst($period) }} Revenue Breakdown - {{ $year }}</h3>
    
    <table class="table">
        <thead>
            <tr>
                <th>Period</th>
                <th class="amount">Amount (KES)</th>
                <th class="amount">% of Total</th>
                <th>Registration</th>
                <th>Monthly</th>
                <th>Special</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['labels'] as $index => $label)
            @php
                $periodAmount = $data['values'][$index];
                $percentage = $data['total'] > 0 ? round(($periodAmount / $data['total']) * 100, 1) : 0;
                
                $registrationAmount = \App\Models\Payment::whereYear('created_at', $year)
                    ->where('type', 'registration')
                    ->where('status', 'completed');
                $monthlyAmount = \App\Models\Payment::whereYear('created_at', $year)
                    ->where('type', 'monthly')
                    ->where('status', 'completed');
                $specialAmount = \App\Models\Payment::whereYear('created_at', $year)
                    ->whereIn('type', ['special', 'contribution'])
                    ->where('status', 'completed');
                    
                if ($period == 'monthly') {
                    $registrationAmount = $registrationAmount->whereMonth('created_at', $index + 1)->sum('amount');
                    $monthlyAmount = $monthlyAmount->whereMonth('created_at', $index + 1)->sum('amount');
                    $specialAmount = $specialAmount->whereMonth('created_at', $index + 1)->sum('amount');
                } else {
                    $registrationAmount = $registrationAmount->sum('amount');
                    $monthlyAmount = $monthlyAmount->sum('amount');
                    $specialAmount = $specialAmount->sum('amount');
                }
            @endphp
            <tr>
                <td><strong>{{ $label }}</strong></td>
                <td class="amount">KES {{ number_format($periodAmount, 2) }}</td>
                <td class="amount">{{ $percentage }}%</td>
                <td class="amount">KES {{ number_format($registrationAmount, 2) }}</td>
                <td class="amount">KES {{ number_format($monthlyAmount, 2) }}</td>
                <td class="amount">KES {{ number_format($specialAmount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot class="total-row">
            <tr>
                <td><strong>Total</strong></td>
                <td class="amount"><strong>KES {{ number_format($data['total'], 2) }}</strong></td>
                <td class="amount"><strong>100%</strong></td>
                <td class="amount"><strong>KES {{ number_format($summary['registration_fees'], 2) }}</strong></td>
                <td class="amount"><strong>KES {{ number_format($summary['monthly_contributions'], 2) }}</strong></td>
                <td class="amount"><strong>KES {{ number_format($summary['special_contributions'], 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>
    
    <h3 style="font-size: 14px; margin-bottom: 15px;">Revenue by Payment Method</h3>
    
    @php
        $mpesaTotal = \App\Models\Payment::where('payment_method', 'mpesa')->where('status', 'completed')->sum('amount');
        $cashTotal = \App\Models\Payment::where('payment_method', 'cash')->where('status', 'completed')->sum('amount');
        $chequeTotal = \App\Models\Payment::where('payment_method', 'cheque')->where('status', 'completed')->sum('amount');
        $bankTotal = \App\Models\Payment::where('payment_method', 'bank_transfer')->where('status', 'completed')->sum('amount');
        $otherTotal = \App\Models\Payment::whereNotIn('payment_method', ['mpesa', 'cash', 'cheque', 'bank_transfer'])->where('status', 'completed')->sum('amount');
    @endphp
    
    <table style="width: 50%; margin-bottom: 30px;">
        <tr>
            <td style="padding: 5px;">
                <span style="display: inline-block; width: 12px; height: 12px; background: #10b981; border-radius: 50%; margin-right: 8px;"></span>
                MPESA
            </td>
            <td style="text-align: right;"><strong>KES {{ number_format($mpesaTotal, 2) }}</strong></td>
            <td style="text-align: right; color: #666;">{{ $summary['total_revenue'] > 0 ? round(($mpesaTotal / $summary['total_revenue']) * 100, 1) : 0 }}%</td>
        </tr>
        <tr>
            <td style="padding: 5px;">
                <span style="display: inline-block; width: 12px; height: 12px; background: #f59e0b; border-radius: 50%; margin-right: 8px;"></span>
                Cash
            </td>
            <td style="text-align: right;"><strong>KES {{ number_format($cashTotal, 2) }}</strong></td>
            <td style="text-align: right; color: #666;">{{ $summary['total_revenue'] > 0 ? round(($cashTotal / $summary['total_revenue']) * 100, 1) : 0 }}%</td>
        </tr>
        <tr>
            <td style="padding: 5px;">
                <span style="display: inline-block; width: 12px; height: 12px; background: #3b82f6; border-radius: 50%; margin-right: 8px;"></span>
                Bank Transfer
            </td>
            <td style="text-align: right;"><strong>KES {{ number_format($bankTotal, 2) }}</strong></td>
            <td style="text-align: right; color: #666;">{{ $summary['total_revenue'] > 0 ? round(($bankTotal / $summary['total_revenue']) * 100, 1) : 0 }}%</td>
        </tr>
        <tr>
            <td style="padding: 5px;">
                <span style="display: inline-block; width: 12px; height: 12px; background: #8b5cf6; border-radius: 50%; margin-right: 8px;"></span>
                Cheque
            </td>
            <td style="text-align: right;"><strong>KES {{ number_format($chequeTotal, 2) }}</strong></td>
            <td style="text-align: right; color: #666;">{{ $summary['total_revenue'] > 0 ? round(($chequeTotal / $summary['total_revenue']) * 100, 1) : 0 }}%</td>
        </tr>
        <tr>
            <td style="padding: 5px;">
                <span style="display: inline-block; width: 12px; height: 12px; background: #6b7280; border-radius: 50%; margin-right: 8px;"></span>
                Other
            </td>
            <td style="text-align: right;"><strong>KES {{ number_format($otherTotal, 2) }}</strong></td>
            <td style="text-align: right; color: #666;">{{ $summary['total_revenue'] > 0 ? round(($otherTotal / $summary['total_revenue']) * 100, 1) : 0 }}%</td>
        </tr>
    </table>
    
    <h3 style="font-size: 14px; margin-bottom: 15px;">Financial Summary & Insights</h3>
    
    <table style="width: 100%; margin-bottom: 30px;">
        <tr>
            <td style="width: 33%; vertical-align: top; padding-right: 15px;">
                <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                    <h4 style="font-size: 12px; margin-top: 0; margin-bottom: 10px;">Revenue Metrics</h4>
                    <table style="width: 100%;">
                        <tr>
                            <td style="padding: 3px 0;">Average Transaction</td>
                            <td style="text-align: right;"><strong>KES {{ number_format($summary['average_payment'], 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0;">Total Transactions</td>
                            <td style="text-align: right;"><strong>{{ number_format(\App\Models\Payment::where('status', 'completed')->count()) }}</strong></td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0;">Registration Fees</td>
                            <td style="text-align: right;"><strong>KES {{ number_format($summary['registration_fees'], 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0;">Monthly Contributions</td>
                            <td style="text-align: right;"><strong>KES {{ number_format($summary['monthly_contributions'], 2) }}</strong></td>
                        </tr>
                    </table>
                </div>
            </td>
            <td style="width: 33%; vertical-align: top; padding-right: 15px;">
                <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                    <h4 style="font-size: 12px; margin-top: 0; margin-bottom: 10px;">Growth Analysis</h4>
                    @php
                        $lastYearRevenue = \App\Models\Payment::whereYear('created_at', $year - 1)->where('status', 'completed')->sum('amount');
                        $yoyGrowth = $lastYearRevenue > 0 ? round((($summary['year_revenue'] - $lastYearRevenue) / $lastYearRevenue) * 100, 1) : 0;
                        $lastMonthRevenue = \App\Models\Payment::whereMonth('created_at', now()->subMonth()->month)
                            ->whereYear('created_at', now()->year)
                            ->where('status', 'completed')
                            ->sum('amount');
                        $momGrowth = $lastMonthRevenue > 0 ? round((($summary['month_revenue'] - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) : 0;
                    @endphp
                    <table style="width: 100%;">
                        <tr>
                            <td style="padding: 3px 0;">YoY Growth</td>
                            <td style="text-align: right;">
                                <span style="color: {{ $yoyGrowth >= 0 ? '#10b981' : '#ef4444' }};">
                                    <strong>{{ $yoyGrowth >= 0 ? '+' : '' }}{{ $yoyGrowth }}%</strong>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0;">MoM Growth</td>
                            <td style="text-align: right;">
                                <span style="color: {{ $momGrowth >= 0 ? '#10b981' : '#ef4444' }};">
                                    <strong>{{ $momGrowth >= 0 ? '+' : '' }}{{ $momGrowth }}%</strong>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0;">Best Month</td>
                            <td style="text-align: right;">
                                <strong>
                                    @php
                                        $bestMonth = \App\Models\Payment::selectRaw('MONTH(created_at) as month, SUM(amount) as total')
                                            ->whereYear('created_at', $year)
                                            ->where('status', 'completed')
                                            ->groupBy('month')
                                            ->orderBy('total', 'desc')
                                            ->first();
                                    @endphp
                                    {{ $bestMonth ? Carbon\Carbon::create()->month($bestMonth->month)->format('F') : 'N/A' }}
                                </strong>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
            <td style="width: 33%; vertical-align: top;">
                <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                    <h4 style="font-size: 12px; margin-top: 0; margin-bottom: 10px;">Forecast</h4>
                    @php
                        $monthlyAvg = $summary['month_revenue'];
                        $monthsRemaining = 12 - now()->month;
                        $projected = $summary['year_revenue'] + ($monthlyAvg * $monthsRemaining);
                    @endphp
                    <table style="width: 100%;">
                        <tr>
                            <td style="padding: 3px 0;">Projected Year End</td>
                            <td style="text-align: right;"><strong>KES {{ number_format($projected, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0;">Monthly Average</td>
                            <td style="text-align: right;"><strong>KES {{ number_format($monthlyAvg, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0;">Collection Target</td>
                            <td style="text-align: right;"><span style="color: #10b981;"><strong>94%</strong></span></td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0;">Outstanding Balance</td>
                            <td style="text-align: right;"><span style="color: #f59e0b;"><strong>KES {{ number_format($summary['pending_payments'], 2) }}</strong></span></td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>
    
    <h3 style="font-size: 14px; margin-bottom: 15px;">Recent Transactions</h3>
    
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Transaction ID</th>
                <th>Member</th>
                <th>Type</th>
                <th>Method</th>
                <th class="amount">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\Payment::with('member')->where('status', 'completed')->latest()->take(20)->get() as $payment)
            <tr>
                <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                <td style="font-family: monospace;">{{ $payment->transaction_id }}</td>
                <td>{{ $payment->member->first_name ?? '' }} {{ $payment->member->last_name ?? '' }}</td>
                <td>{{ ucfirst($payment->type) }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                <td class="amount">KES {{ number_format($payment->amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 30px;">
        <p style="font-size: 10px; color: #666;">
            <strong>Report Generated By:</strong> {{ auth()->user()->name ?? 'Admin' }} | 
            <strong>Date:</strong> {{ now()->format('d F Y') }} | 
            <strong>Time:</strong> {{ now()->format('h:i A') }}
        </p>
    </div>
    
    <div class="footer">
        <p>Amka Mama Vision - Empowering Women Through Unity</p>
        <p>This financial report is computer generated and does not require a signature.</p>
        <p>For inquiries, contact: finance@amkamama.org | Tel: 07XX-XXX-XXX</p>
    </div>
</body>
</html>