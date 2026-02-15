@extends('admin.layouts.app')

@section('title', 'Member Management - Amka Mama Vision')

@section('content')
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Member Management</h1>
            <p class="mb-0 text-muted">
                Manage all registered members, approve applications, and track member activities.
            </p>
        </div>
        <div class="mt-3 mt-sm-0 d-flex gap-2">
            <button onclick="exportMembers()" class="btn btn-outline-secondary">
                <i class="fas fa-download me-1"></i> Export
            </button>
            <button onclick="showBulkActions()" class="btn btn-outline-primary">
                <i class="fas fa-tasks me-1"></i> Bulk Actions
            </button>
        </div>
    </div>

    <!-- Status Summary Cards -->
    <div class="row mb-4">
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('admin.members.index', ['status' => 'pending']) }}" class="text-decoration-none">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Pending
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $statusCounts['pending'] ?? 0 }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('admin.members.index', ['status' => 'active']) }}" class="text-decoration-none">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Active
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $statusCounts['active'] ?? 0 }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-check fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('admin.members.index', ['status' => 'suspended']) }}" class="text-decoration-none">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Suspended
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $statusCounts['suspended'] ?? 0 }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-ban fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('admin.members.index', ['status' => 'inactive']) }}" class="text-decoration-none">
                <div class="card border-left-secondary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                    Inactive
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $statusCounts['inactive'] ?? 0 }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-slash fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Members</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.members.index') }}">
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
                                   placeholder="Name, ID, Phone, Email...">
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <!-- County Filter -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">County</label>
                        <select name="county" class="form-select">
                            <option value="">All Counties</option>
                            @foreach($counties as $county)
                                <option value="{{ $county }}" {{ request('county') == $county ? 'selected' : '' }}>{{ $county }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Membership Type -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Membership Type</label>
                        <select name="membership_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="regular" {{ request('membership_type') == 'regular' ? 'selected' : '' }}>Regular</option>
                            <option value="associate" {{ request('membership_type') == 'associate' ? 'selected' : '' }}>Associate</option>
                            <option value="honorary" {{ request('membership_type') == 'honorary' ? 'selected' : '' }}>Honorary</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <!-- Date From -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Registered From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                    </div>

                    <!-- Date To -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Registered To</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                    </div>

                    <!-- Sort -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label small fw-bold">Sort By</label>
                        <select name="sort" class="form-select">
                            <option value="created_at" {{ request('sort', 'created_at') == 'created_at' ? 'selected' : '' }}>Registration Date</option>
                            <option value="first_name" {{ request('sort') == 'first_name' ? 'selected' : '' }}>First Name</option>
                            <option value="last_name" {{ request('sort') == 'last_name' ? 'selected' : '' }}>Last Name</option>
                            <option value="membership_number" {{ request('sort') == 'membership_number' ? 'selected' : '' }}>Membership No</option>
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
                    <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">
                        <i class="fas fa-undo me-1"></i> Clear Filters
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i> Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Members Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Members List</h6>
            <span class="badge bg-primary">Total: {{ $members->total() }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th width="40" class="text-center">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th>Member</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Payments</th>
                            <th width="120" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" name="member_ids[]" value="{{ $member->id }}" 
                                       class="member-checkbox form-check-input">
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        @if($member->photo_path)
                                            <img src="{{ Storage::url($member->photo_path) }}" 
                                                 alt="{{ $member->first_name }}" 
                                                 class="rounded-circle"
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="avatar-circle bg-primary" 
                                                 style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                <span class="text-white fw-bold">
                                                    {{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $member->first_name }} {{ $member->last_name }}</div>
                                        <small class="text-muted">{{ $member->membership_number }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $member->phone_number }}</div>
                                <small class="text-muted">{{ $member->email ?? 'No email' }}</small>
                            </td>
                            <td>
                                <div>{{ $member->county }}</div>
                                <small class="text-muted">{{ $member->ward }}</small>
                            </td>
                            <td>
                                @switch($member->status)
                                    @case('active')
                                        <span class="badge bg-success">Active</span>
                                        @break
                                    @case('pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                        @break
                                    @case('suspended')
                                        <span class="badge bg-danger">Suspended</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ ucfirst($member->status) }}</span>
                                @endswitch
                            </td>
                            <td>
                                <div>{{ $member->created_at->format('d M Y') }}</div>
                                <small class="text-muted">{{ $member->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">KES {{ number_format($member->payments->sum('amount'), 2) }}</div>
                                <small class="text-muted">{{ $member->payments->count() }} transactions</small>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.members.show', $member->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="View Member"
                                       data-bs-toggle="tooltip">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($member->status == 'pending')
                                        <button onclick="verifyPayment({{ $member->id }})" 
                                                class="btn btn-sm btn-success"
                                                title="Approve Member"
                                                data-bs-toggle="tooltip">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                        
                                        <button onclick="rejectMember({{ $member->id }})" 
                                                class="btn btn-sm btn-danger"
                                                title="Reject Member"
                                                data-bs-toggle="tooltip">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    @endif
                                    
                                    @if($member->status == 'active')
                                        <button onclick="suspendMember({{ $member->id }})" 
                                                class="btn btn-sm btn-warning"
                                                title="Suspend Member"
                                                data-bs-toggle="tooltip">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    @endif
                                    
                                    <a href="{{ route('admin.members.edit', $member->id) }}" 
                                       class="btn btn-sm btn-primary"
                                       title="Edit Member"
                                       data-bs-toggle="tooltip">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-users fa-3x text-gray-300 mb-3"></i>
                                <h5 class="text-gray-500">No members found</h5>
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
                    Showing {{ $members->firstItem() ?? 0 }} to {{ $members->lastItem() ?? 0 }} of {{ $members->total() }} entries
                </div>
                <div>
                    {{ $members->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Actions Modal -->
<div class="modal fade" id="bulkActionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-tasks me-2"></i> Bulk Actions
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="bulkActionForm" method="POST" action="{{ route('admin.members.bulk') }}">
                @csrf
                <div class="modal-body">
                    <div id="selectedMembersInputs"></div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-1"></i>
                        You have selected <span id="selectedCount" class="fw-bold">0</span> member(s).
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Action</label>
                        <select name="action" class="form-select" required>
                            <option value="">Choose action...</option>
                            <option value="approve">✅ Approve Selected</option>
                            <option value="reject">❌ Reject Selected</option>
                            <option value="activate">🔄 Activate Selected</option>
                            <option value="suspend">⚠️ Suspend Selected</option>
                            <option value="delete">🗑️ Delete Selected</option>
                            <option value="export">📊 Export Selected</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Reason (if applicable)</label>
                        <textarea name="bulk_reason" rows="3" class="form-control" 
                                  placeholder="Enter reason for this action..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check me-1"></i> Apply Action
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modals -->
@include('admin.partials.verify-modal')
@include('admin.partials.reject-modal')
@include('admin.partials.suspend-modal')

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Select All functionality
        $('#selectAll').on('change', function() {
            $('.member-checkbox').prop('checked', $(this).prop('checked'));
            updateSelectedCount();
        });
        
        // Individual checkbox change
        $('.member-checkbox').on('change', function() {
            const allChecked = $('.member-checkbox:checked').length === $('.member-checkbox').length;
            $('#selectAll').prop('checked', allChecked);
            updateSelectedCount();
        });
    });

    function updateSelectedCount() {
        const selected = $('.member-checkbox:checked').length;
        $('#selectedCount').text(selected);
    }

    function showBulkActions() {
        const selected = $('.member-checkbox:checked');
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Selection',
                text: 'Please select at least one member.',
                confirmButtonColor: '#4e73df'
            });
            return;
        }
        
        // Add hidden inputs for selected members
        const container = $('#selectedMembersInputs');
        container.empty();
        selected.each(function() {
            container.append(`<input type="hidden" name="member_ids[]" value="${$(this).val()}">`);
        });
        
        $('#selectedCount').text(selected.length);
        $('#bulkActionsModal').modal('show');
    }

    function exportMembers() {
        const url = new URL(window.location.href);
        window.location.href = url.pathname.replace('members', 'members/export') + url.search;
    }

    function suspendMember(memberId) {
        $('#suspendMemberId').val(memberId);
        $('#suspendForm').attr('action', `/admin/members/${memberId}/suspend`);
        $('#suspendModal').modal('show');
    }

    function verifyPayment(memberId) {
        $('#verifyMemberId').val(memberId);
        $('#verifyForm').attr('action', `/admin/members/${memberId}/approve`);
        $('#verifyModal').modal('show');
    }

    function rejectMember(memberId) {
        $('#rejectMemberId').val(memberId);
        $('#rejectForm').attr('action', `/admin/members/${memberId}/reject`);
        $('#rejectModal').modal('show');
    }
</script>
@endpush
@endsection