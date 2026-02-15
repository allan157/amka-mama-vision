@extends('admin.layouts.app')

@section('title', 'Activity Attendance - ' . $activity->title)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-check me-2"></i>Attendance: {{ $activity->title }}
        </h1>
        <div>
            <a href="{{ route('admin.activities.show', $activity) }}" class="btn btn-info btn-sm me-2">
                <i class="fas fa-calendar me-1"></i>View Activity
            </a>
            <a href="{{ route('admin.attendance.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back to Attendance
            </a>
        </div>
    </div>

    <!-- Activity Info -->
    <div class="card shadow mb-4 bg-primary text-white">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <small class="text-white-50">Date & Time</small>
                    <h6 class="mb-0 text-white">
                        {{ $activity->date->format('l, d M Y') }} at {{ $activity->start_time->format('H:i') }}
                    </h6>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50">Venue</small>
                    <h6 class="mb-0 text-white">{{ $activity->venue ?? 'Not specified' }}</h6>
                </div>
                <div class="col-md-2">
                    <small class="text-white-50">Registered</small>
                    <h6 class="mb-0 text-white">{{ $stats['total_registered'] }} members</h6>
                </div>
                <div class="col-md-2">
                    <small class="text-white-50">Checked In</small>
                    <h6 class="mb-0 text-white">{{ $stats['checked_in'] }} / {{ $stats['total_registered'] }}</h6>
                </div>
                <div class="col-md-2">
                    <small class="text-white-50">Attendance Rate</small>
                    <h6 class="mb-0 text-white">{{ $stats['checked_in_percentage'] }}%</h6>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2 mb-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Present</small>
                            <h4 class="mb-0 text-white">{{ $stats['checked_in'] }}</h4>
                        </div>
                        <i class="fas fa-user-check fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Late</small>
                            <h4 class="mb-0 text-white">{{ $stats['late'] }}</h4>
                        </div>
                        <i class="fas fa-clock fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Absent</small>
                            <h4 class="mb-0 text-white">{{ $stats['absent'] }}</h4>
                        </div>
                        <i class="fas fa-user-times fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Excused</small>
                            <h4 class="mb-0 text-white">{{ $stats['excused'] }}</h4>
                        </div>
                        <i class="fas fa-calendar-check fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-secondary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Not Marked</small>
                            <h4 class="mb-0 text-white">{{ $stats['not_marked'] }}</h4>
                        </div>
                        <i class="fas fa-question-circle fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Waiting List</small>
                            <h4 class="mb-0 text-white">{{ $stats['waiting_list_count'] }}</h4>
                        </div>
                        <i class="fas fa-clock fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-bolt me-2"></i>Quick Actions
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-success" id="markAllPresent">
                            <i class="fas fa-check-circle me-1"></i>Mark All Present
                        </button>
                        <button type="button" class="btn btn-warning" id="markAllLate">
                            <i class="fas fa-clock me-1"></i>Mark All Late
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-danger" id="markAllAbsent">
                            <i class="fas fa-times-circle me-1"></i>Mark All Absent
                        </button>
                        <button type="button" class="btn btn-info" id="markAllExcused">
                            <i class="fas fa-calendar-check me-1"></i>Mark All Excused
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Participants Attendance -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-users me-2"></i>Registered Participants ({{ $participants->count() }})
            </h6>
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-outline-primary" id="showCheckedIn">
                    <i class="fas fa-check-circle me-1"></i>Checked In
                </button>
                <button type="button" class="btn btn-sm btn-outline-warning" id="showLate">
                    <i class="fas fa-clock me-1"></i>Late
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" id="showAbsent">
                    <i class="fas fa-times-circle me-1"></i>Absent
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="showAll">
                    <i class="fas fa-list me-1"></i>All
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="attendanceTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th>Member</th>
                            <th>Membership #</th>
                            <th>Phone</th>
                            <th>Registered At</th>
                            <th>Status</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($participants as $index => $participant)
                            <tr class="attendance-row" data-status="{{ $participant['attendance']['status'] ?? 'none' }}">
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ route('admin.members.show', $participant['id']) }}" 
                                       class="text-decoration-none fw-bold">
                                        {{ $participant['name'] }}
                                    </a>
                                </td>
                                <td>{{ $participant['membership_number'] }}</td>
                                <td>{{ $participant['phone'] }}</td>
                                <td>
                                    @if($participant['registered_at'])
                                        {{ \Carbon\Carbon::parse($participant['registered_at'])->format('d/m/Y H:i') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($participant['attendance'])
                                        <span class="badge bg-{{ $participant['attendance']['badge_class'] }}">
                                            <i class="fas fa-{{ $participant['attendance']['icon'] }} me-1"></i>
                                            {{ ucfirst($participant['attendance']['status']) }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-clock me-1"></i>Not Marked
                                        </span>
                                    @endif
                                </td>
                                <td class="check-in-time">
                                    {{ $participant['attendance']['checked_in_at'] ? \Carbon\Carbon::parse($participant['attendance']['checked_in_at'])->format('H:i') : '-' }}
                                </td>
                                <td class="check-out-time">
                                    {{ $participant['attendance']['checked_out_at'] ? \Carbon\Carbon::parse($participant['attendance']['checked_out_at'])->format('H:i') : '-' }}
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" 
                                                class="btn btn-sm btn-success mark-attendance" 
                                                data-member-id="{{ $participant['id'] }}"
                                                data-status="present"
                                                title="Mark Present"
                                                {{ $participant['attendance']['status'] == 'present' ? 'disabled' : '' }}>
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="button" 
                                                class="btn btn-sm btn-warning mark-attendance" 
                                                data-member-id="{{ $participant['id'] }}"
                                                data-status="late"
                                                title="Mark Late"
                                                {{ $participant['attendance']['status'] == 'late' ? 'disabled' : '' }}>
                                            <i class="fas fa-clock"></i>
                                        </button>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger mark-attendance" 
                                                data-member-id="{{ $participant['id'] }}"
                                                data-status="absent"
                                                title="Mark Absent"
                                                {{ $participant['attendance']['status'] == 'absent' ? 'disabled' : '' }}>
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <button type="button" 
                                                class="btn btn-sm btn-info mark-attendance" 
                                                data-member-id="{{ $participant['id'] }}"
                                                data-status="excused"
                                                title="Mark Excused"
                                                {{ $participant['attendance']['status'] == 'excused' ? 'disabled' : '' }}>
                                            <i class="fas fa-calendar-check"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Waiting List -->
    @if($waitingList->count() > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fas fa-clock me-2"></i>Waiting List ({{ $waitingList->count() }})
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Member</th>
                            <th>Membership #</th>
                            <th>Phone</th>
                            <th>Registered At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($waitingList as $index => $member)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ route('admin.members.show', $member['id']) }}" 
                                       class="text-decoration-none">
                                        {{ $member['name'] }}
                                    </a>
                                </td>
                                <td>{{ $member['membership_number'] }}</td>
                                <td>{{ $member['phone'] }}</td>
                                <td>{{ \Carbon\Carbon::parse($member['registered_at'])->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Mark individual attendance
    $('.mark-attendance').click(function() {
        const button = $(this);
        const memberId = button.data('member-id');
        const status = button.data('status');
        const activityId = {{ $activity->id }};
        const row = button.closest('tr');

        $.ajax({
            url: '{{ route("admin.attendance.mark", $activity) }}',
            method: 'POST',
            data: {
                member_id: memberId,
                status: status,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update status badge
                    const statusCell = row.find('td:eq(5)');
                    statusCell.html(`
                        <span class="badge bg-${response.attendance.badge_class}">
                            <i class="fas fa-${response.attendance.icon} me-1"></i>
                            ${response.attendance.status.charAt(0).toUpperCase() + response.attendance.status.slice(1)}
                        </span>
                    `);

                    // Update check-in time
                    row.find('.check-in-time').text(response.attendance.checked_in_at);

                    // Disable all attendance buttons for this row
                    row.find('.mark-attendance').prop('disabled', true);
                    
                    // Update row status attribute
                    row.attr('data-status', status);

                    // Show success toast
                    toastr.success(response.message);
                }
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'Failed to mark attendance');
            }
        });
    });

    // Mark all present
    $('#markAllPresent').click(function() {
        markAllAttendance('present');
    });

    // Mark all late
    $('#markAllLate').click(function() {
        markAllAttendance('late');
    });

    // Mark all absent
    $('#markAllAbsent').click(function() {
        markAllAttendance('absent');
    });

    // Mark all excused
    $('#markAllExcused').click(function() {
        markAllAttendance('excused');
    });

    function markAllAttendance(status) {
        if (!confirm(`Are you sure you want to mark all participants as ${status}?`)) {
            return;
        }

        const attendances = [];
        $('.attendance-row').each(function() {
            const row = $(this);
            const memberId = row.find('.mark-attendance:first').data('member-id');
            attendances.push({
                member_id: memberId,
                status: status
            });
        });

        $.ajax({
            url: '{{ route("admin.attendance.bulk", $activity) }}',
            method: 'POST',
            data: {
                attendances: attendances,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            },
            error: function(xhr) {
                toastr.error('Failed to mark attendance');
            }
        });
    }

    // Filter attendance
    $('#showCheckedIn').click(function() {
        filterAttendance('present');
    });

    $('#showLate').click(function() {
        filterAttendance('late');
    });

    $('#showAbsent').click(function() {
        filterAttendance('absent');
    });

    $('#showAll').click(function() {
        $('.attendance-row').show();
    });

    function filterAttendance(status) {
        $('.attendance-row').each(function() {
            const row = $(this);
            const rowStatus = row.data('status');
            if (rowStatus === status) {
                row.show();
            } else {
                row.hide();
            }
        });
    }
});
</script>
@endpush