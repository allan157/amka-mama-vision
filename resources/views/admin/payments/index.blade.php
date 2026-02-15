@extends('admin.layouts.app')

@section('title', 'Payment Management - Amka Mama Vision')

@section('content')
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Payment Management</h1>
            <p class="mb-0 text-muted">
                Track and verify all member payments, including registration fees, contributions, and other transactions.
            </p>
        </div>
        <div class="mt-3 mt-sm-0 d-flex gap-2">
            <button onclick="exportPayments()" class="btn btn-outline-secondary">
                <i class="fas fa-download me-1"></i> Export
            </button>
            <button onclick="showManualPaymentModal()" class="btn btn-primary">
                <i class="fas fa-plus-circle me-1"></i> Record Manual Payment
            </button>
        </div>
    </div>

    <!-- MPESA Payment Instructions Banner -->
    <div class="alert alert-info d-flex align-items-center mb-4">
        <div class="flex-shrink-0 me-3">
            <div class="bg-white rounded-circle p-2">
                <i class="fas fa-mobile-alt text-info fa-lg"></i>
            </div>
        </div>
        <div class="flex-grow-1">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="alert-heading mb-1">MPESA Payment Instructions (Placeholder)</h5>
                <span class="badge bg-warning text-dark">
                    <i class="fas fa-flask me-1"></i> 
                </span>
            </div>
            <div class="row mt-2">
                <div class="col-md-3">
                    <div class="bg-light rounded p-2">
                        <span class="badge bg-info rounded-circle me-1">1</span> Go to MPESA
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="bg-light rounded p-2">
                        <span class="badge bg-info rounded-circle me-1">2</span> Paybill: <strong>12345</strong>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="bg-light rounded p-2">
                        <span class="badge bg-info rounded-circle me-1">3</span> Account: <strong>AMKA-MAMA</strong>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="bg-light rounded p-2">
                        <span class="badge bg-info rounded-circle me-1">4</span> Enter Transaction Code
                    </div>
                </div>
            </div>
            <p class="mt-2 mb-0 small text-muted">
                <i class="fas fa-info-circle me-1"></i>
                This is a placeholder for MPESA API. Currently payments are verified manually by admin.
                Once you register for Safaricom MPESA API, real-time verification will be enabled.
            </p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Revenue
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($stats['total_payments'] ?? 0, 2) }}
                            </div>
                            <div class="small text-muted">
                                KES {{ number_format($stats['total_today'] ?? 0, 2) }} today
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Verification
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['pending_payments'] ?? 0 }}
                            </div>
                            <div class="small text-muted">
                                KES {{ number_format($stats['pending_amount'] ?? 0, 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
            @if(($stats['pending_payments'] ?? 0) > 0)
            <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="d-block mt-1 small text-warning text-decoration-none">
                <i class="fas fa-arrow-right me-1"></i> Verify now
            </a>
            @endif
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Completed
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['completed_payments'] ?? 0 }}
                            </div>
                            <div class="small text-muted">
                                Transactions
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Failed
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['failed_payments'] ?? 0 }}
                            </div>
                            <div class="small text-muted">
                                Transactions
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Payments</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.payments.index') }}">
                <div class="row">
                    <!-- Search -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Search</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="fas fa-search text-gray-400"></i>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   class="form-control" 
                                   placeholder="Transaction ID, Member name, Phone...">
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <!-- Type Filter -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Payment Type</label>
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="registration" {{ request('type') == 'registration' ? 'selected' : '' }}>Registration</option>
                            <option value="monthly" {{ request('type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                            <option value="special" {{ request('type') == 'special' ? 'selected' : '' }}>Special</option>
                            <option value="loan" {{ request('type') == 'loan' ? 'selected' : '' }}>Loan</option>
                            <option value="contribution" {{ request('type') == 'contribution' ? 'selected' : '' }}>Contribution</option>
                        </select>
                    </div>

                    <!-- Payment Method -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="">All Methods</option>
                            <option value="mpesa" {{ request('payment_method') == 'mpesa' ? 'selected' : '' }}>MPESA</option>
                            <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="cheque" {{ request('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                            <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <!-- Date From -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Date From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                    </div>

                    <!-- Date To -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Date To</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                    </div>

                    <!-- Sort -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Sort By</label>
                        <select name="sort" class="form-select">
                            <option value="created_at" {{ request('sort', 'created_at') == 'created_at' ? 'selected' : '' }}>Date</option>
                            <option value="amount" {{ request('sort') == 'amount' ? 'selected' : '' }}>Amount</option>
                            <option value="transaction_id" {{ request('sort') == 'transaction_id' ? 'selected' : '' }}>Transaction ID</option>
                        </select>
                    </div>

                    <!-- Direction -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Order</label>
                        <select name="direction" class="form-select">
                            <option value="desc" {{ request('direction', 'desc') == 'desc' ? 'selected' : '' }}>Descending</option>
                            <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Ascending</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-undo me-1"></i> Clear Filters
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i> Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Payments List</h6>
            <span class="badge bg-primary">Total: {{ $payments->total() }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Transaction ID</th>
                            <th>Member</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="100" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-2">
                                        @if($payment->payment_method == 'mpesa')
                                            <div class="bg-success bg-opacity-10 rounded p-1">
                                                <i class="fas fa-mobile-alt text-success"></i>
                                            </div>
                                        @else
                                            <div class="bg-secondary bg-opacity-10 rounded p-1">
                                                <i class="fas fa-money-bill text-secondary"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="font-monospace fw-bold">{{ $payment->transaction_id }}</span>
                                        @if($payment->receipt_number)
                                            <br><small class="text-muted">Receipt: {{ $payment->receipt_number }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($payment->member)
                                    <div class="fw-bold">{{ $payment->member->first_name }} {{ $payment->member->last_name }}</div>
                                    <small class="text-muted">{{ $payment->member->membership_number }}</small>
                                @else
                                    <span class="text-muted">Deleted Member</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-gray-900">KES {{ number_format($payment->amount, 2) }}</div>
                                <small class="text-muted">{{ $payment->phone_number }}</small>
                            </td>
                            <td>
                                @php
                                    $typeColors = [
                                        'registration' => 'info',
                                        'monthly' => 'success',
                                        'special' => 'purple',
                                        'loan' => 'warning',
                                        'contribution' => 'primary',
                                    ];
                                    $color = $typeColors[$payment->type] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}">
                                    {{ ucfirst($payment->type) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                            </td>
                            <td>
                                @if($payment->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($payment->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($payment->status == 'failed')
                                    <span class="badge bg-danger">Failed</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($payment->status) }}</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $payment->payment_date->format('d M Y') }}</div>
                                <small class="text-muted">{{ $payment->payment_date->diffForHumans() }}</small>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.payments.show', $payment->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="View Details"
                                       data-bs-toggle="tooltip">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($payment->status == 'pending')
                                        <button onclick="verifyPayment({{ $payment->id }})" 
                                                class="btn btn-sm btn-success"
                                                title="Verify Payment"
                                                data-bs-toggle="tooltip">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                        
                                        <button onclick="failPayment({{ $payment->id }})" 
                                                class="btn btn-sm btn-danger"
                                                title="Mark as Failed"
                                                data-bs-toggle="tooltip">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    @endif
                                    
                                    @if($payment->status == 'completed')
                                        <a href="{{ route('admin.payments.receipt', $payment->id) }}" 
                                           class="btn btn-sm btn-secondary"
                                           title="Download Receipt"
                                           target="_blank"
                                           data-bs-toggle="tooltip">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-money-bill-wave fa-3x text-gray-300 mb-3"></i>
                                <h5 class="text-gray-500">No payments found</h5>
                                <p class="text-muted mb-0">Try adjusting your search or filter criteria.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="card-footer bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Showing {{ $payments->firstItem() ?? 0 }} to {{ $payments->lastItem() ?? 0 }} of {{ $payments->total() }} entries
                </div>
                <div>
                    {{ $payments->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Manual Payment Modal -->
<div class="modal fade" id="manualPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i> Record Manual Payment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="manualPaymentForm" method="POST" action="{{ route('admin.payments.manual') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Member <span class="text-danger">*</span></label>
                            <select name="member_id" class="form-select select2" required>
                                <option value="">Search and select member...</option>
                                @foreach(\App\Models\Member::orderBy('first_name')->get() as $member)
                                    <option value="{{ $member->id }}">
                                        {{ $member->first_name }} {{ $member->last_name }} - {{ $member->membership_number }} ({{ $member->phone_number }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Amount (KES) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">KES</span>
                                <input type="number" name="amount" step="0.01" min="1" 
                                       class="form-control" placeholder="0.00" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Payment Method <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" required>
                                <option value="">Select Payment Method</option>
                                <option value="mpesa" {{ old('payment_method') == 'mpesa' ? 'selected' : '' }}>📱 MPESA</option>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>💵 Cash</option>
                                <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>📝 Cheque</option>
                                <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>🏦 Bank Transfer</option>
                                <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>🔄 Other</option>
                            </select>
                        </div>
                    </div>

                    <!-- MPESA Fields - Show/Hide based on selection -->
                    <div id="mpesaFields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">MPESA Transaction Code</label>
                                <input type="text" name="mpesa_code" class="form-control" 
                                       placeholder="e.g. QW123456789">
                                <small class="text-muted">Enter the MPESA transaction code from the customer's SMS</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">MPESA Sender Name</label>
                                <input type="text" name="mpesa_sender" class="form-control" 
                                       placeholder="e.g. JOHN DOE">
                                <small class="text-muted">Name of the sender as shown in MPESA</small>
                            </div>
                        </div>
                        <div class="alert alert-info mb-3">
                            <div class="d-flex">
                                <i class="fas fa-info-circle fs-5 me-2"></i>
                                <div>
                                    <strong>MPESA Payment Verification</strong><br>
                                    <span>Paybill: <span class="fw-bold">12345</span> | Account: <span class="fw-bold">AMKA-MAMA</span></span>
                                    <br><small>Verify the transaction code matches the SMS from Safaricom before recording.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Payment Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="registration">📝 Registration Fee</option>
                                <option value="monthly">📅 Monthly Contribution</option>
                                <option value="special">⭐ Special Contribution</option>
                                <option value="loan">💰 Loan Repayment</option>
                                <option value="contribution">🤝 Other Contribution</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Payment Date <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" 
                                   class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Reference Number (Optional)</label>
                        <input type="text" name="reference" class="form-control" 
                               placeholder="Cheque number, MPESA code, bank reference, etc.">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Notes</label>
                        <textarea name="notes" rows="2" class="form-control" 
                                  placeholder="Additional details about this payment..."></textarea>
                    </div>
                    
                    <div class="alert alert-info mb-0">
                        <div class="d-flex">
                            <i class="fas fa-info-circle fs-5 me-2"></i>
                            <div>
                                <strong>Manual Payment Recording</strong><br>
                                This payment will be marked as completed immediately and a receipt will be generated.
                                @if(($stats['pending_payments'] ?? 0) > 0)
                                    <br><small>Note: There are {{ $stats['pending_payments'] }} pending payments waiting for verification.</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Verify Payment Modal -->
<div class="modal fade" id="verifyPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i> Verify Payment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="verifyPaymentForm" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="payment_id" id="verifyPaymentId">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Verification Notes</label>
                        <textarea name="notes" rows="3" class="form-control" 
                                  placeholder="Add any notes about this verification..."></textarea>
                    </div>
                    
                    <div class="alert alert-success mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        For MPESA payments, verify the transaction code matches the SMS from Safaricom.
                        <br><span class="font-monospace">Paybill: 12345 | Account: AMKA-MAMA</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle me-1"></i> Verify Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Fail Payment Modal -->
<div class="modal fade" id="failPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i> Mark Payment as Failed
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="failPaymentForm" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="payment_id" id="failPaymentId">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Reason <span class="text-danger">*</span></label>
                        <select name="reason" class="form-select mb-3" required>
                            <option value="">Select reason</option>
                            <option value="Invalid transaction code">Invalid transaction code</option>
                            <option value="Insufficient amount">Insufficient amount</option>
                            <option value="Duplicate transaction">Duplicate transaction</option>
                            <option value="Transaction not found">Transaction not found</option>
                            <option value="Other">Other</option>
                        </select>
                        <textarea name="additional_reason" rows="2" class="form-control" 
                                  placeholder="Additional details..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times-circle me-1"></i> Mark as Failed
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Initialize Select2 for member search
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Search member...',
            allowClear: true
        });
    });

    function showManualPaymentModal() {
        $('#manualPaymentModal').modal('show');
    }

    function verifyPayment(paymentId) {
        $('#verifyPaymentId').val(paymentId);
        $('#verifyPaymentForm').attr('action', `/admin/payments/${paymentId}/verify`);
        $('#verifyPaymentModal').modal('show');
    }

    function failPayment(paymentId) {
        $('#failPaymentId').val(paymentId);
        $('#failPaymentForm').attr('action', `/admin/payments/${paymentId}/fail`);
        $('#failPaymentModal').modal('show');
    }

    function exportPayments() {
        const url = new URL(window.location.href);
        window.location.href = url.pathname.replace('payments', 'payments/export') + url.search;
    }
</script>
@endpush

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush
@endsection