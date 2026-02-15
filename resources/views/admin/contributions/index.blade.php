@extends('admin.layouts.app')

@section('title', 'Contributions Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-hand-holding-usd me-2"></i>Contributions Management
        </h1>
        <div>
            <a href="{{ route('admin.contributions.bulk.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-layer-group me-1"></i>Bulk Create
            </a>
            <a href="{{ route('admin.contributions.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus-circle me-1"></i>Add Contribution
            </a>
            <div class="btn-group">
                <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i>Export
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.contributions.export.csv', request()->query()) }}">
                            <i class="fas fa-file-csv me-2"></i>CSV Export
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.contributions.export.pdf', request()->query()) }}">
                            <i class="fas fa-file-pdf me-2"></i>PDF Export
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Contributions
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KSh {{ number_format($stats['total_amount'], 2) }}
                            </div>
                            <small class="text-muted">{{ $stats['total_count'] }} contributions</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calculator fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Collected Amount
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KSh {{ number_format($stats['collected_amount'], 2) }}
                            </div>
                            <small class="text-muted">{{ $stats['paid_count'] }} paid</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Collection Rate
                            </div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                        {{ $stats['collection_rate'] }}%
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div class="progress-bar bg-info" role="progressbar" 
                                            style="width: {{ $stats['collection_rate'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted">Pending: KSh {{ number_format($stats['pending_amount'], 2) }}</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Overdue
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['overdue_count'] }}
                            </div>
                            <small class="text-muted">Contributions overdue</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-filter me-1"></i>Filter Contributions
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.contributions.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="member_id" class="form-label">Member</label>
                    <select name="member_id" id="member_id" class="form-select">
                        <option value="">All Members</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ request('member_id') == $member->id ? 'selected' : '' }}>
                                {{ $member->member_number }} - {{ $member->first_name }} {{ $member->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="contribution_type" class="form-label">Type</label>
                    <select name="contribution_type" id="contribution_type" class="form-select">
                        <option value="">All Types</option>
                        @foreach($types as $key => $type)
                            <option value="{{ $key }}" {{ request('contribution_type') == $key ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="month" class="form-label">Month</label>
                    <select name="month" id="month" class="form-select">
                        <option value="">All Months</option>
                        @foreach($months as $key => $month)
                            <option value="{{ $key }}" {{ request('month') == $key ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="year" class="form-label">Year</label>
                    <select name="year" id="year" class="form-select">
                        <option value="">All Years</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach($statuses as $key => $status)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Contributions Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list me-1"></i>Contributions List
            </h6>
            <span class="badge bg-secondary">Total: {{ $contributions->total() }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Member</th>
                            <th>Type</th>
                            <th>Period</th>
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
                                <td>{{ $contribution->id }}</td>
                                <td>
                                    <a href="{{ route('admin.members.show', $contribution->member_id) }}" class="text-decoration-none">
                                        <strong>{{ $contribution->member->member_number ?? 'N/A' }}</strong><br>
                                        <small>{{ $contribution->member->first_name ?? '' }} {{ $contribution->member->last_name ?? '' }}</small>
                                    </a>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $types[$contribution->contribution_type] ?? $contribution->contribution_type }}
                                    </span>
                                </td>
                                <td>
                                    {{ $contribution->month_name }} {{ $contribution->year }}
                                </td>
                                <td>
                                    <strong class="text-primary">{{ $contribution->formatted_amount }}</strong>
                                </td>
                                <td>
                                    {{ $contribution->due_date->format('d/m/Y') }}
                                    @if($contribution->due_date->isPast() && $contribution->status == 'pending')
                                        <span class="badge bg-danger">Overdue</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $contribution->payment_date ? $contribution->payment_date->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    <span class="badge {{ $contribution->status_badge_class }}">
                                        {{ ucfirst($contribution->status) }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $contribution->transaction_reference ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.contributions.show', $contribution) }}" 
                                           class="btn btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.contributions.edit', $contribution) }}" 
                                           class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($contribution->status != 'paid')
                                            <button type="button" class="btn btn-success" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#markPaidModal{{ $contribution->id }}"
                                                    title="Mark as Paid">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                        @endif
                                        @if($contribution->status != 'waived' && $contribution->status != 'paid')
                                            <button type="button" class="btn btn-secondary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#markWaivedModal{{ $contribution->id }}"
                                                    title="Mark as Waived">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Mark as Paid Modal -->
                                    <div class="modal fade" id="markPaidModal{{ $contribution->id }}" tabindex="-1">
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
                                                                   placeholder="e.g., MPESA receipt">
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
                                    <div class="modal fade" id="markWaivedModal{{ $contribution->id }}" tabindex="-1">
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
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No contributions found</p>
                                    <a href="{{ route('admin.contributions.create') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus-circle"></i> Add First Contribution
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $contributions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-submit filter on change (optional)
    document.querySelectorAll('#member_id, #contribution_type, #month, #year, #status').forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
</script>
@endpush