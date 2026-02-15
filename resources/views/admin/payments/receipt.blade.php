<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt - {{ $payment->receipt_number }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            background: white;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #0ea5e9;
            padding-bottom: 20px;
        }
        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #0ea5e9, #ec4899);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #0ea5e9;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 14px;
            color: #666;
        }
        .receipt-details {
            margin-bottom: 30px;
        }
        .receipt-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .receipt-number {
            font-size: 16px;
            font-weight: bold;
            color: #0ea5e9;
        }
        .receipt-date {
            font-size: 14px;
            color: #666;
        }
        .member-info {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #0ea5e9;
        }
        .member-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .member-details {
            color: #666;
            font-size: 12px;
        }
        .payment-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .payment-table th {
            background: #0ea5e9;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 12px;
        }
        .payment-table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .payment-table tr:last-child td {
            border-bottom: none;
        }
        .total-section {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-right: 4px solid #0ea5e9;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .total-label {
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }
        .total-amount {
            font-size: 24px;
            font-weight: bold;
            color: #0ea5e9;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #666;
            font-size: 11px;
        }
        .thank-you {
            font-size: 16px;
            font-weight: bold;
            color: #0ea5e9;
            margin-bottom: 10px;
        }
        .verification-badge {
            background: #10b981;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            display: inline-block;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 60px;
            color: rgba(14, 165, 233, 0.1);
            font-weight: bold;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="watermark">AMKA MAMA VISION</div>
        
        <div class="header">
            <div class="logo">
                <span>AMV</span>
            </div>
            <div class="title">Amka Mama Vision</div>
            <div class="subtitle">Women Empowerment Organization</div>
            <div class="subtitle">Official Payment Receipt</div>
        </div>

        <div class="receipt-details">
            <div class="receipt-header">
                <div>
                    <div class="receipt-number">Receipt No: {{ $payment->receipt_number ?? 'RCT-' . date('Y') . '-' . str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</div>
                    <div style="margin-top: 5px;">
                        <span class="verification-badge">✓ VERIFIED PAYMENT</span>
                    </div>
                </div>
                <div class="receipt-date">
                    <div>Date: {{ $payment->payment_date->format('d F Y') }}</div>
                    <div>Time: {{ $payment->payment_date->format('h:i A') }}</div>
                </div>
            </div>

            <div class="member-info">
                <div class="member-name">{{ $payment->member->first_name }} {{ $payment->member->last_name }}</div>
                <div class="member-details">
                    Membership No: {{ $payment->member->membership_number }}<br>
                    Phone: {{ $payment->member->phone_number }}<br>
                    National ID: {{ $payment->member->national_id }}
                </div>
            </div>

            <table class="payment-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Transaction ID</th>
                        <th>Method</th>
                        <th style="text-align: right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>{{ ucfirst($payment->type) }} Payment</strong><br>
                            <small style="color: #666;">{{ $payment->description ?? 'Membership payment' }}</small>
                        </td>
                        <td style="font-family: monospace;">{{ $payment->transaction_id }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                        <td style="text-align: right; font-weight: bold;">KES {{ number_format($payment->amount, 2) }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="total-section">
                <div class="total-row">
                    <span class="total-label">Total Amount Paid</span>
                    <span class="total-amount">KES {{ number_format($payment->amount, 2) }}</span>
                </div>
                <div style="margin-top: 10px; color: #666; font-size: 11px;">
                    Amount in words: <strong>{{ ucwords($amountInWords ?? '') }} Kenya Shillings only</strong>
                </div>
            </div>

            @if($payment->verification_notes)
            <div style="margin-bottom: 30px; padding: 15px; background: #fef3c7; border-radius: 8px;">
                <strong style="color: #92400e;">Notes:</strong>
                <p style="margin-top: 5px; color: #666;">{{ $payment->verification_notes }}</p>
            </div>
            @endif

            <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
                <div style="text-align: center; flex: 1;">
                    <div style="margin-bottom: 5px; color: #666;">Verified By</div>
                    <div style="font-weight: bold;">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div style="font-size: 11px; color: #666;">{{ now()->format('d F Y') }}</div>
                </div>
                <div style="text-align: center; flex: 1;">
                    <div style="margin-bottom: 5px; color: #666;">Authorized Signature</div>
                    <div style="margin-top: 20px; border-top: 1px solid #333; width: 80%; margin-left: auto; margin-right: auto;"></div>
                </div>
            </div>

            <div class="footer">
                <div class="thank-you">Thank You for Supporting Amka Mama Vision!</div>
                <div>Together we rise, together we thrive.</div>
                <div style="margin-top: 15px;">
                    This is a computer-generated receipt. No signature is required.<br>
                    Paybill: 12345 | Account: AMKA-MAMA | For inquiries: info@amkamama.org
                </div>
            </div>
        </div>
    </div>
</body>
</html>