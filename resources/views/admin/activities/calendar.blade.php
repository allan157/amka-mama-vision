@extends('admin.layouts.app')

@section('title', 'Event Calendar')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-alt me-2"></i>Event Calendar
        </h1>
        <div>
            <div class="btn-group me-2">
                <a href="{{ route('admin.activities.index', ['view' => 'list']) }}" 
                   class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-list me-1"></i>List
                </a>
                <a href="{{ route('admin.activities.index', ['view' => 'calendar']) }}" 
                   class="btn btn-sm btn-primary">
                    <i class="fas fa-calendar me-1"></i>Calendar
                </a>
            </div>
            <a href="{{ route('admin.activities.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus-circle me-1"></i>Create Event
            </a>
        </div>
    </div>

    <!-- Calendar Stats -->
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
                                This Month
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $eventsThisMonth ?? 0 }}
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
                                Upcoming
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['upcoming'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-arrow-up fa-2x text-gray-300"></i>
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

    <!-- Calendar Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calendar-week me-1"></i>Calendar View
            </h6>
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="calendar-prev">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="calendar-today">
                    Today
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="calendar-next">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div id="calendar"></div>
        </div>
    </div>

    <!-- Upcoming Events Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-clock me-1"></i>Upcoming Events
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Venue</th>
                            <th>Registered</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($upcomingEvents as $event)
                        <tr>
                            <td>
                                <strong>{{ $event->title }}</strong>
                                <br>
                                <small class="text-muted">{{ ucfirst($event->activity_type) }}</small>
                            </td>
                            <td>{{ $event->date->format('D, M d, Y') }}</td>
                            <td>{{ $event->start_time->format('h:i A') }}</td>
                            <td>{{ $event->venue }}</td>
                            <td>
                                {{ $event->attendances()->whereIn('status', ['registered', 'attended'])->count() }}
                                @if($event->max_participants)
                                    / {{ $event->max_participants }}
                                @endif
                            </td>
                            <td>
                                @if($event->status == 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($event->status == 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @elseif($event->status == 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.activities.show', $event->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <p class="text-muted mb-0">No upcoming events</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Event Details Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventModalTitle">Event Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="eventModalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" id="eventModalViewBtn" class="btn btn-primary">View Full Details</a>
            </div>
        </div>
    </div>
</div>

@push('styles')
<!-- FullCalendar CSS -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<style>
    #calendar {
        min-height: 600px;
    }
    .fc-event {
        cursor: pointer;
    }
    .fc-event-title {
        font-weight: 500;
    }
    .fc-day-today {
        background-color: rgba(78, 115, 223, 0.05) !important;
    }
</style>
@endpush

@push('scripts')
<!-- FullCalendar JS -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: {!! json_encode($events) !!},
        eventClick: function(info) {
            showEventDetails(info.event);
        },
        dateClick: function(info) {
            // Optionally handle date click
            console.log(info.dateStr);
        },
        eventDidMount: function(info) {
            // Add tooltip or additional styling
            $(info.el).tooltip({
                title: info.event.title,
                placement: 'top',
                trigger: 'hover',
                container: 'body'
            });
        },
        loading: function(isLoading) {
            if (isLoading) {
                // Show loading indicator
            } else {
                // Hide loading indicator
            }
        }
    });
    
    calendar.render();

    // Calendar navigation buttons
    document.getElementById('calendar-prev').addEventListener('click', function() {
        calendar.prev();
    });
    
    document.getElementById('calendar-next').addEventListener('click', function() {
        calendar.next();
    });
    
    document.getElementById('calendar-today').addEventListener('click', function() {
        calendar.today();
    });
});

function showEventDetails(event) {
    const modal = new bootstrap.Modal(document.getElementById('eventModal'));
    
    // Show modal with loading spinner
    modal.show();
    
    // Fetch event details
    fetch(`/admin/activities/${event.id}/details`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('eventModalTitle').textContent = data.title;
            
            let html = `
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="font-weight-bold">Event Details</h6>
                        <table class="table table-sm">
                            <tr>
                                <th>Type:</th>
                                <td>${data.activity_type}</td>
                            </tr>
                            <tr>
                                <th>Category:</th>
                                <td>
                                    <span class="badge" style="background-color: ${data.category_color}20; color: ${data.category_color}">
                                        ${data.category_name}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Date:</th>
                                <td>${data.date}</td>
                            </tr>
                            <tr>
                                <th>Time:</th>
                                <td>${data.start_time} - ${data.end_time}</td>
                            </tr>
                            <tr>
                                <th>Venue:</th>
                                <td>${data.venue}</td>
                            </tr>
                            <tr>
                                <th>Address:</th>
                                <td>${data.address || 'N/A'}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="font-weight-bold">Registration Stats</h6>
                        <table class="table table-sm">
                            <tr>
                                <th>Registered:</th>
                                <td>${data.registered_count}</td>
                            </tr>
                            <tr>
                                <th>Attended:</th>
                                <td>${data.attended_count}</td>
                            </tr>
                            <tr>
                                <th>Waiting:</th>
                                <td>${data.waiting_count}</td>
                            </tr>
                            <tr>
                                <th>Capacity:</th>
                                <td>${data.max_participants || 'Unlimited'}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge bg-${data.status_badge}">${data.status}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            `;
            
            if (data.description) {
                html += `
                    <div class="mt-3">
                        <h6 class="font-weight-bold">Description</h6>
                        <p class="text-muted">${data.description}</p>
                    </div>
                `;
            }
            
            document.getElementById('eventModalBody').innerHTML = html;
            document.getElementById('eventModalViewBtn').href = `/admin/activities/${event.id}`;
        })
        .catch(error => {
            document.getElementById('eventModalBody').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error loading event details. Please try again.
                </div>
            `;
        });
}
</script>
@endpush
@endsection