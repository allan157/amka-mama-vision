@extends('admin.layouts.app')

@section('title', 'Contribution Details')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-hand-holding-usd me-2"></i>Contribution Details
        </h1>
        <div>
            <a href="{{ route('admin.contributions.edit', $contribution) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <a href="{{ route('admin.contributions.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Details -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Contribution Information</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px;">Member</th>
                                <td>
                                    <a href="{{ route('admin.members.show', $contribution->member_id) }}" class="text-decoration-none">
                                        <strong>{{ $contribution->member->first_name ?? '' }} {{ $contribution->member->last_name ?? '' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $contribution->member->member_number ?? 'N/A' }}</small>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Contribution Type</th>
                                <td>
                                    <span class="badge bg-info">
                                        {{ \App\Models\Contribution::getTypes()[$contribution->contribution_type] ?? $contribution->contribution_type }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Amount</th>
                                <td>
                                    <h4 class="text-primary mb-0">{{ $contribution->formatted_amount }}</h4>
                                </td>
                            </tr>
                            <tr>
                                <th>Period</th>
                                <td>{{ $contribution->month_name }} {{ $contribution->year }}</td>
                            </tr>
                            <tr>
                                <th>Due Date</th>
                                <td>
                                    {{ $contribution->due_date->format('d F Y') }}
                                    @if($contribution->due_date->isPast() && $contribution->status == 'pending')
                                        <span class="badge bg-danger ms-2">Overdue</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Payment Date</th>
                                <td>
                                    @if($contribution->payment_date)
                                        {{ $contribution->payment_date->format('d F Y') }}
                                    @else
                                        <span class="text-muted">Not paid yet</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge {{ $contribution->status_badge_class }} fs-6">
                                        {{ ucfirst($contribution->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Transaction Reference</th>
                                <td>
                                    @if($contribution->transaction_reference)
                                        <code>{{ $contribution->transaction_reference }}</code>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Recorded By</th>
                                <td>
                                    @if($contribution->recorder)
                                        {{ $contribution->recorder->name }}
                                        <br>
                                        <small class="text-muted">{{ $contribution->created_at->format('d F Y H:i') }}</small>
                                    @else
                                        <span class="text-muted">System</span>
                                    @endif
                                </td>
                            </tr>
                            @if($contribution->notes)
                            <tr>
                                <th>Notes</th>
                                <td>
                                    <pre class="mb-0" style="white-space: pre-wrap;">{{ $contribution->notes }}</pre>
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <!-- Member Recent Contributions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history me-1"></i>Recent Contributions by this Member
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Period</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($contribution->member->contributions()->where('id', '!=', $contribution->id)->latest()->limit(5)->get() as $recent)
                                <tr>
                                    <td>{{ $recent->month_name }} {{ $recent->year }}</td>
                                    <td>{{ \App\Models\Contribution::getTypes()[$recent->contribution_type] ?? $recent->contribution_type }}</td>
                                    <td>{{ $recent->formatted_amount }}</td>
                                    <td>
                                        <span class="badge {{ $recent->status_badge_class }}">
                                            {{ ucfirst($recent->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.contributions.show', $recent) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3">
                                        <p class="text-muted mb-0">No other contributions found for this member</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-xl-4 col-lg-5">
            <!-- Status Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    @if($contribution->status != 'paid')
                        <button type="button" class="btn btn-success w-100 mb-2" 
                                data-bs-toggle="modal" data-bs-target="#markPaidModal">
                            <i class="fas fa-check-circle me-1"></i>Mark as Paid
                        </button>
                    @endif

                    @if($contribution->status != 'waived' && $contribution->status != 'paid')
                        <button type="button" class="btn btn-warning w-100 mb-2" 
                                data-bs-toggle="modal" data-bs-target="#markWaivedModal">
                            <i class="fas fa-ban me-1"></i>Mark as Waived
                        </button>
                    @endif

                    @if($contribution->status == 'pending' && $contribution->due_date->isPast())
                        <form action="{{ route('admin.contributions.update-overdue', $contribution) }}" method="POST" class="d-inline w-100">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger w-100 mb-2">
                                <i class="fas fa-exclamation-triangle me-1"></i>Update Overdue Status
                            </button>
                        </form>
                    @endif

                    <button type="button" class="btn btn-danger w-100" 
                            data-bs-toggle="modal" data-bs-target="#deleteModal">
                        <i class="fas fa-trash me-1"></i>Delete Contribution
                    </button>
                </div>
            </div>

            <!-- Member Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Member Summary</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar-circle mb-2" style="width: 80px; height: 80px; margin: 0 auto;">
                            <span class="initials" style="font-size: 32px; line-height: 80px;">
                                {{ substr($contribution->member->first_name ?? 'M', 0, 1) }}{{ substr($contribution->member->last_name ?? 'B', 0, 1) }}
                            </span>
                        </div>
                        <h5>{{ $contribution->member->first_name ?? '' }} {{ $contribution->member->last_name ?? '' }}</h5>
                        <p class="text-muted mb-0">{{ $contribution->member->member_number ?? 'N/A' }}</p>
                    </div>

                    <hr>

                    <div class="row text-center">
                        <div class="col-6">
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $contribution->member->contributions()->count() }}
                            </div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Contributions
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KSh {{ number_format($contribution->member->contributions()->where('status', 'paid')->sum('amount'), 0) }}
                            </div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Paid
                            </div>
                        </div>
                    </div>

                    <hr>

                    <a href="{{ route('admin.members.show', $contribution->member_id) }}" class="btn btn-primary w-100">
                        <i class="fas fa-user me-1"></i>View Member Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mark as Paid Modal -->
<div class="modal fade" id="markPaidModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.contributions.mark-paid', $contribution) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Mark Contribution as Paid</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Mark contribution for <strong>{{ $contribution->member->full_name }}</strong> as paid?</p>
                    <div class="mb-3">
                        <label for="transaction_reference" class="form-label">Transaction Reference</label>
                        <input type="text" class="form-control" name="transaction_reference" 
                               placeholder="e.g., MPESA receipt number">
                    </div>
                    <div class="mb-3">
                        <label for="payment_date" class="form-label">Payment Date</label>
                        <input type="date" class="form-control" name="payment_date" 
                               value="{{ now()->format('Y-m-d') }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Mark as Paid</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Mark as Waived Modal -->
<div class="modal fade" id="markWaivedModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.contributions.mark-waived', $contribution) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Mark Contribution as Waived</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to waive this contribution?</p>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Reason for waiving</label>
                        <textarea class="form-control" name="notes" rows="3" 
                                  placeholder="Enter reason for waiving this contribution"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Mark as Waived</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.contributions.destroy', $contribution) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Delete Contribution</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this contribution?</p>
                    <p class="text-danger"><strong>This action cannot be undone.</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Contribution</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 60px;
    height: 60px;
    background-color: #4e73df;
    border-radius: 50%;
    text-align: center;
}
.initials {
    position: relative;
    font-size: 24px;
    line-height: 60px;
    color: #fff;
    font-weight: bold;
}
</style>
@endsection