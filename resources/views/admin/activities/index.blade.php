@extends('admin.layouts.app')

@section('title', 'Activities Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-alt me-2"></i>Activities Management
        </h1>
        <div>
            <div class="btn-group me-2">
                <a href="{{ route('admin.activities.index', ['view' => 'list']) }}" 
                   class="btn btn-sm {{ request('view', 'list') == 'list' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    <i class="fas fa-list me-1"></i>List
                </a>
                <a href="{{ route('admin.activities.index', ['view' => 'calendar']) }}" 
                   class="btn btn-sm {{ request('view', 'list') == 'calendar' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    <i class="fas fa-calendar me-1"></i>Calendar
                </a>
            </div>
            <a href="{{ route('admin.activities.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus-circle me-1"></i>Create Event
            </a>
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
                                Total Events
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['total_events'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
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
                                Upcoming Events
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['upcoming'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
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
                                Completed
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['completed'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
                                Total Participants
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['total_participants'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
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
                <i class="fas fa-filter me-1"></i>Filter Events
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.activities.index') }}" class="row g-3">
                <input type="hidden" name="view" value="list">
                
                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           value="{{ request('search') }}" placeholder="Title or venue...">
                </div>

                <div class="col-md-2">
                    <label for="category" class="form-label">Category</label>
                    <select name="category" id="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" id="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="meeting" {{ request('type') == 'meeting' ? 'selected' : '' }}>Meeting</option>
                        <option value="training" {{ request('type') == 'training' ? 'selected' : '' }}>Training</option>
                        <option value="workshop" {{ request('type') == 'workshop' ? 'selected' : '' }}>Workshop</option>
                        <option value="event" {{ request('type') == 'event' ? 'selected' : '' }}>Event</option>
                        <option value="fundraiser" {{ request('type') == 'fundraiser' ? 'selected' : '' }}>Fundraiser</option>
                        <option value="social" {{ request('type') == 'social' ? 'selected' : '' }}>Social</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Apply Filters
                    </button>
                    <a href="{{ route('admin.activities.index', ['view' => 'list']) }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Activities Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list me-1"></i>Activities List
            </h6>
            <span class="badge bg-secondary">Total: {{ $activities->total() }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Event</th>
                            <th>Date & Time</th>
                            <th>Venue</th>
                            <th>Category</th>
                            <th>Attendance</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                        @php
                            $registeredCount = $activity->attendances()->whereIn('status', ['registered', 'attended'])->count();
                            $attendedCount = $activity->attendances()->where('status', 'attended')->count();
                            $waitingCount = $activity->attendances()->where('status', 'waiting')->count();
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <div class="rounded-circle" style="width: 10px; height: 10px; background-color: {{ $activity->category->color ?? '#0ea5e9' }};"></div>
                                    </div>
                                    <div>
                                        <strong>{{ $activity->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ ucfirst($activity->activity_type) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $activity->date->format('D, M d, Y') }}</div>
                                <small class="text-muted">{{ $activity->start_time->format('h:i A') }} - {{ $activity->end_time->format('h:i A') }}</small>
                            </td>
                            <td>
                                {{ $activity->venue }}
                                @if($activity->location_link)
                                    <br>
                                    <a href="{{ $activity->location_link }}" target="_blank" class="small">View Map →</a>
                                @endif
                            </td>
                            <td>
                                <span class="badge" style="background-color: {{ $activity->category->color ?? '#0ea5e9' }}20; color: {{ $activity->category->color ?? '#0ea5e9' }};">
                                    {{ $activity->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $registeredCount }}</strong>
                                    @if($activity->max_participants)
                                        <small class="text-muted">/ {{ $activity->max_participants }}</small>
                                    @endif
                                </div>
                                <div class="small">
                                    @if($attendedCount > 0)
                                        <span class="text-success">{{ $attendedCount }} attended</span>
                                    @endif
                                    @if($waitingCount > 0)
                                        <span class="text-warning ms-2">{{ $waitingCount }} waiting</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($activity->status == 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($activity->status == 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @elseif($activity->status == 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @elseif($activity->status == 'completed')
                                    <span class="badge bg-info">Completed</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.activities.show', $activity->id) }}" 
                                       class="btn btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.activities.edit', $activity->id) }}" 
                                       class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($activity->status == 'published')
                                    <button type="button" class="btn btn-purple" 
                                            onclick="sendReminders({{ $activity->id }})"
                                            title="Send Reminders">
                                        <i class="fas fa-bell"></i>
                                    </button>
                                    @endif
                                    <button type="button" class="btn btn-secondary" 
                                            onclick="duplicateEvent({{ $activity->id }})"
                                            title="Duplicate">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal{{ $activity->id }}"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <!-- Delete Modal -->
                                <div class="modal fade" id="deleteModal{{ $activity->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.activities.destroy', $activity->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Delete Event</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete <strong>{{ $activity->title }}</strong>?</p>
                                                    <p class="text-danger">This action cannot be undone.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No activities found</p>
                                <a href="{{ route('admin.activities.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus-circle me-1"></i>Create First Event
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $activities->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function sendReminders(activityId) {
    if (confirm('Send SMS reminders to all registered members?')) {
        window.location.href = `/admin/activities/${activityId}/remind`;
    }
}

function duplicateEvent(activityId) {
    if (confirm('Create a copy of this event?')) {
        window.location.href = `/admin/activities/${activityId}/duplicate`;
    }
}
</script>
@endpush
@endsection