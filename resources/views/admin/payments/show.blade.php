@extends('admin.layouts.app')

@section('title', 'Payment Details - ' . $payment->transaction_id)

@section('content')
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary me-3">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="h3 mb-0 text-gray-800">Payment Details</h1>
                <p class="mb-0 text-muted">
                    Transaction ID: <span class="font-monospace fw-bold">{{ $payment->transaction_id }}</span>
                </p>
            </div>
        </div>
        <div class="mt-3 mt-sm-0 d-flex gap-2">
            @if($payment->status == 'pending')
                <button onclick="verifyPayment({{ $payment->id }})" class="btn btn-success">
                    <i class="fas fa-check-circle me-1"></i> Verify Payment
                </button>
                <button onclick="failPayment({{ $payment->id }})" class="btn btn-outline-danger">
                    <i class="fas fa-times-circle me-1"></i> Mark as Failed
                </button>
            @endif
            
            @if($payment->status == 'completed')
                <a href="{{ route('admin.payments.receipt', $payment->id) }}" target="_blank" class="btn btn-outline-primary">
                    <i class="fas fa-download me-1"></i> Download Receipt
                </a>
            @endif
        </div>
    </div>

    <!-- Status Banner -->
    @if($payment->status == 'pending')
        <div class="alert alert-warning d-flex align-items-center mb-4">
            <i class="fas fa-clock fs-4 me-3"></i>
            <div>
                <strong>Pending Verification:</strong> 
                This payment is waiting for admin verification.
                @if($payment->payment_method == 'mpesa')
                    Verify the transaction code <span class="font-monospace fw-bold">{{ $payment->transaction_id }}</span> 
                    with MPESA Paybill <span class="font-monospace fw-bold">12345</span> (Account: AMKA-MAMA).
                @else
                    Confirm receipt of {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }} payment.
                @endif
            </div>
        </div>
    @elseif($payment->status == 'completed')
        <div class="alert alert-success d-flex align-items-center mb-4">
            <i class="fas fa-check-circle fs-4 me-3"></i>
            <div>
                <strong>Payment Verified:</strong> 
                This payment was verified on {{ $payment->verified_at->format('F d, Y \a\t h:i A') }}.
                @if($payment->verified_by)
                    Verified by: {{ auth()->user()->name ?? 'Admin' }}
                @endif
            </div>
        </div>
    @elseif($payment->status == 'failed')
        <div class="alert alert-danger d-flex align-items-center mb-4">
            <i class="fas fa-times-circle fs-4 me-3"></i>
            <div>
                <strong>Payment Failed:</strong> 
                {{ $payment->verification_notes ?? 'No reason provided.' }}
            </div>
        </div>
    @endif

    <!-- Main Content Grid -->
    <div class="row">
        <!-- Payment Details Card -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-money-bill-wave me-2"></i> Payment Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="border-start border-primary border-4 ps-3">
                                <small class="text-muted d-block">Transaction ID</small>
                                <strong class="font-monospace fs-6">{{ $payment->transaction_id }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="border-start border-info border-4 ps-3">
                                <small class="text-muted d-block">Receipt Number</small>
                                <strong>{{ $payment->receipt_number ?? 'Not generated' }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="border-start border-success border-4 ps-3">
                                <small class="text-muted d-block">Amount</small>
                                <span class="fs-3 fw-bold text-success">KES {{ number_format($payment->amount, 2) }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="border-start border-secondary border-4 ps-3">
                                <small class="text-muted d-block">Payment Method</small>
                                <div class="d-flex align-items-center">
                                    @if($payment->payment_method == 'mpesa')
                                        <i class="fas fa-mobile-alt text-success me-2"></i>
                                    @endif
                                    <strong>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="border-start border-warning border-4 ps-3">
                                <small class="text-muted d-block">Payment Type</small>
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
                                <span class="badge bg-{{ $color }} fs-6">{{ ucfirst($payment->type) }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="border-start border-info border-4 ps-3">
                                <small class="text-muted d-block">Phone Number</small>
                                <strong>{{ $payment->phone_number }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="border-start border-secondary border-4 ps-3">
                                <small class="text-muted d-block">Payment Date</small>
                                <strong>{{ $payment->payment_date->format('l, F d, Y \a\t h:i A') }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="border-start border-secondary border-4 ps-3">
                                <small class="text-muted d-block">Status</small>
                                @if($payment->status == 'completed')
                                    <span class="badge bg-success fs-6">Completed</span>
                                @elseif($payment->status == 'pending')
                                    <span class="badge bg-warning text-dark fs-6">Pending</span>
                                @elseif($payment->status == 'failed')
                                    <span class="badge bg-danger fs-6">Failed</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @if($payment->description)
                        <hr>
                        <div class="mt-3">
                            <small class="text-muted d-block mb-2">Description / Notes</small>
                            <p class="mb-0">{{ $payment->description }}</p>
                        </div>
                    @endif
                    
                    @if($payment->verification_notes)
                        <hr>
                        <div class="mt-3">
                            <small class="text-muted d-block mb-2">Verification Notes</small>
                            <p class="mb-0">{{ $payment->verification_notes }}</p>
                            @if($payment->verified_at)
                                <small class="text-muted d-block mt-2">
                                    Verified on {{ $payment->verified_at->format('F d, Y \a\t h:i A') }}
                                </small>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Member Information Sidebar -->
        <div class="col-lg-4 mb-4">
            @if($payment->member)
            <div class="card shadow mb-4">
                <div class="card-header bg-gradient-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-circle me-2"></i> Member Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if($payment->member->photo_path)
                            <img src="{{ Storage::url($payment->member->photo_path) }}" 
                                 alt="{{ $payment->member->first_name }}" 
                                 class="rounded-circle border border-3 border-primary"
                                 style="width: 100px; height: 100px; object-fit: cover;">
                        @else
                            <div class="bg-gradient-primary rounded-circle d-inline-flex align-items-center justify-content-center"
                                 style="width: 100px; height: 100px;">
                                <span class="text-white fs-1 fw-bold">
                                    {{ substr($payment->member->first_name, 0, 1) }}{{ substr($payment->member->last_name, 0, 1) }}
                                </span>
                            </div>
                        @endif
                        <h5 class="mt-3 mb-1">{{ $payment->member->first_name }} {{ $payment->member->last_name }}</h5>
                        <p class="text-muted mb-0">{{ $payment->member->membership_number }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Contact Information</small>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-phone-alt text-primary me-2" style="width: 20px;"></i>
                            <span>{{ $payment->member->phone_number }}</span>
                        </div>
                        @if($payment->member->email)
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-envelope text-primary me-2" style="width: 20px;"></i>
                            <span>{{ $payment->member->email }}</span>
                        </div>
                        @endif
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-primary me-2" style="width: 20px;"></i>
                            <span>{{ $payment->member->county }}, {{ $payment->member->ward }}</span>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <a href="{{ route('admin.members.show', $payment->member->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-external-link-alt me-1"></i> View Member Profile
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- MPESA Instructions Card -->
            @if($payment->payment_method == 'mpesa')
            <div class="card shadow bg-gradient-primary text-white">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-shield-alt me-2"></i> MPESA Verification Guide
                    </h5>
                    
                    <div class="list-group list-group-flush bg-transparent">
                        <div class="list-group-item bg-transparent text-white border-white-20">
                            <span class="badge bg-white text-primary me-2">1</span>
                            Check customer's MPESA message
                        </div>
                        <div class="list-group-item bg-transparent text-white border-white-20">
                            <span class="badge bg-white text-primary me-2">2</span>
                            Verify Paybill: <strong>12345</strong>
                        </div>
                        <div class="list-group-item bg-transparent text-white border-white-20">
                            <span class="badge bg-white text-primary me-2">3</span>
                            Verify Account: <strong>AMKA-MAMA</strong>
                        </div>
                        <div class="list-group-item bg-transparent text-white border-white-20">
                            <span class="badge bg-white text-primary me-2">4</span>
                            Confirm amount: <strong>KES {{ number_format($payment->amount, 2) }}</strong>
                        </div>
                        <div class="list-group-item bg-transparent text-white border-white-20">
                            <span class="badge bg-white text-primary me-2">5</span>
                            Transaction code: <strong class="font-monospace">{{ $payment->transaction_id }}</strong>
                        </div>
                    </div>
                    
                    <div class="mt-3 pt-3 border-top border-white-20">
                        <small class="text-white-50">
                            <i class="fas fa-info-circle me-1"></i>
                            This is a manual verification placeholder. Real-time MPESA API verification will be enabled after Safaricom registration.
                        </small>
                    </div>
                </div>
            </div>
            @endif

            <!-- Verification Timeline -->
            <div class="card shadow mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i> Timeline
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item">
                            <div class="d-flex">
                                <div class="me-3">
                                    <span class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="fas fa-credit-card text-secondary"></i>
                                    </span>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Payment Created</small>
                                    <strong>{{ $payment->created_at->format('d M Y, h:i A') }}</strong>
                                </div>
                            </div>
                        </div>
                        
                        @if($payment->verified_at)
                        <div class="list-group-item">
                            <div class="d-flex">
                                <div class="me-3">
                                    <span class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </span>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Payment Verified</small>
                                    <strong>{{ $payment->verified_at->format('d M Y, h:i A') }}</strong>
                                    @if($payment->verified_by)
                                        <small class="text-muted d-block">By: {{ auth()->user()->name ?? 'Admin' }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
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
                        This will mark the payment as completed and generate a receipt.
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
</script>
@endpush
@endsection