<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contributions Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
        }
        .summary {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-item {
            display: table-cell;
            width: 25%;
            text-align: center;
        }
        .summary-item h3 {
            margin: 0;
            font-size: 14px;
            color: #333;
        }
        .summary-item .value {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
            margin: 5px 0 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #007bff;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 11px;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #dee2e6;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .status-paid {
            color: #28a745;
            font-weight: bold;
        }
        .status-pending {
            color: #ffc107;
            font-weight: bold;
        }
        .status-overdue {
            color: #dc3545;
            font-weight: bold;
        }
        .status-waived {
            color: #6c757d;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #dee2e6;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Amka Mama Vision</h1>
        <p>Contributions Report - Generated on {{ now()->format('F d, Y H:i:s') }}</p>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <h3>Total Contributions</h3>
                <div class="value">KSh {{ number_format($totals['total'], 2) }}</div>
            </div>
            <div class="summary-item">
                <h3>Collected</h3>
                <div class="value">KSh {{ number_format($totals['paid'], 2) }}</div>
            </div>
            <div class="summary-item">
                <h3>Pending</h3>
                <div class="value">KSh {{ number_format($totals['pending'], 2) }}</div>
            </div>
            <div class="summary-item">
                <h3>Waived</h3>
                <div class="value">KSh {{ number_format($totals['waived'], 2) }}</div>
            </div>
        </div>
    </div>

    @if($contributions->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Member #</th>
                    <th>Member Name</th>
                    <th>Type</th>
                    <th>Period</th>
                    <th>Amount</th>
                    <th>Due Date</th>
                    <th>Payment Date</th>
                    <th>Status</th>
                    <th>Reference</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contributions as $contribution)
                    <tr>
                        <td>{{ $contribution->member->member_number ?? 'N/A' }}</td>
                        <td>{{ $contribution->member->full_name ?? 'N/A' }}</td>
                        <td>{{ \App\Models\Contribution::getTypes()[$contribution->contribution_type] ?? $contribution->contribution_type }}</td>
                        <td>{{ $contribution->month_name }} {{ $contribution->year }}</td>
                        <td>KSh {{ number_format($contribution->amount, 2) }}</td>
                        <td>{{ $contribution->due_date->format('d/m/Y') }}</td>
                        <td>{{ $contribution->payment_date ? $contribution->payment_date->format('d/m/Y') : '-' }}</td>
                        <td class="status-{{ $contribution->status }}">
                            {{ strtoupper($contribution->status) }}
                        </td>
                        <td>{{ $contribution->transaction_reference ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; padding: 20px; color: #666;">
            No contributions found for the selected criteria.
        </p>
    @endif

    <div class="footer">
        <p>This report was generated by {{ auth()->user()->name }} on {{ now()->format('F d, Y H:i:s') }}</p>
        <p>Amka Mama Vision - Contributions Management System</p>
    </div>
</body>
</html>