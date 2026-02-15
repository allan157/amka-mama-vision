@extends('admin.layouts.app')

@section('title', 'Member Contributions')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-coins me-2"></i>Contributions: {{ $member->first_name }} {{ $member->last_name }}
        </h1>
        <div>
            <a href="{{ route('admin.members.show', $member) }}" class="btn btn-info btn-sm me-2">
                <i class="fas fa-user me-1"></i>View Member
            </a>
            <a href="{{ route('admin.contributions.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back to All Contributions
            </a>
        </div>
    </div>

    <!-- Member Summary -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Total Paid</small>
                            <h4 class="mb-0 text-white">KES {{ number_format($summary['total_paid'], 2) }}</h4>
                        </div>
                        <i class="fas fa-money-bill-wave fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Pending Amount</small>
                            <h4 class="mb-0 text-white">KES {{ number_format($summary['total_pending'], 2) }}</h4>
                        </div>
                        <i class="fas fa-clock fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Paid Months</small>
                            <h4 class="mb-0 text-white">{{ $summary['paid_months'] }}</h4>
                        </div>
                        <i class="fas fa-check-circle fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Last Payment</small>
                            <h6 class="mb-0 text-white">
                                @if($summary['last_payment'])
                                    {{ $summary['last_payment']->payment_date->format('d M Y') }}
                                @else
                                    No payments yet
                                @endif
                            </h6>
                        </div>
                        <i class="fas fa-calendar-check fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contributions Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Contribution History</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Period</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Payment Date</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contributions as $contribution)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $contribution->month }}</span>
                                    <br>
                                    <small class="text-muted">{{ $contribution->year }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($contribution->contribution_type) }}</span>
                                </td>
                                <td class="fw-bold text-success">KES {{ number_format($contribution->amount, 2) }}</td>
                                <td>
                                    {{ $contribution->due_date->format('d/m/Y') }}
                                    @if($contribution->is_overdue)
                                        <br><span class="badge bg-danger">Overdue</span>
                                    @endif
                                </td>
                                <td>
                                    @if($contribution->payment_date)
                                        {{ $contribution->payment_date->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $contribution->status_badge_class }}">
                                        {{ ucfirst($contribution->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($contribution->transaction_reference)
                                        <small>{{ $contribution->transaction_reference }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.contributions.show', $contribution) }}" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-coins fa-3x text-gray-300 mb-3"></i>
                                    <p class="text-muted mb-0">No contributions found for this member</p>
                                    @can('create-contributions')
                                    <a href="{{ route('admin.contributions.create', ['member_id' => $member->id]) }}" 
                                       class="btn btn-primary btn-sm mt-3">
                                        <i class="fas fa-plus-circle me-1"></i>Add Contribution
                                    </a>
                                    @endcan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $contributions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection