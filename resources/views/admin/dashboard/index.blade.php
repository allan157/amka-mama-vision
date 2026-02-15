@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <div>
            <a href="{{ route('admin.reports.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
            </a>
        </div>
    </div>

    <!-- Statistics Cards Row -->
    <div class="row">
        <!-- Total Members Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Members</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_members'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Members Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Active Members</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_members'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Members Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Approval</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_members'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">KES {{ number_format($stats['total_revenue'] ?? 0, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row Stats -->
    <div class="row">
        <!-- Collection Rate -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Collection Rate (This Month)</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $stats['collection_rate'] ?? 0 }}%</div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $stats['collection_rate'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percent fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Activities -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Upcoming Activities</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['upcoming_activities'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Members This Month -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                New Members (This Month)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['new_members_month'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Users -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Active Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_users'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-cog fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Member Growth Chart -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Member Growth</h6>
                </div>
                <div class="card-body">
                    <canvas id="memberGrowthChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Payment Chart -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Payment Summary</h6>
                </div>
                <div class="card-body">
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Recent Members -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Members</h6>
                    <a href="{{ route('admin.members.index') }}" class="btn btn-sm btn-link">View All</a>
                </div>
                <div class="card-body">
                    @forelse($recentMembers ?? [] as $member)
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-circle bg-primary mr-3">
                                <span class="avatar-initials">{{ strtoupper(substr($member->first_name ?? 'M', 0, 1)) }}{{ strtoupper(substr($member->last_name ?? 'M', 0, 1)) }}</span>
                            </div>
                            <div class="flex-grow-1">
                                <a href="{{ route('admin.members.show', $member->id) }}" class="text-decoration-none">
                                    <h6 class="mb-0">{{ $member->first_name ?? '' }} {{ $member->last_name ?? '' }}</h6>
                                </a>
                                <small class="text-muted">{{ $member->membership_number ?? 'N/A' }} • {{ $member->created_at ? $member->created_at->diffForHumans() : 'N/A' }}</small>
                            </div>
                            <div>
                                <span class="badge badge-{{ $member->status == 'active' ? 'success' : ($member->status == 'pending' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($member->status ?? 'unknown') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No recent members</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Payments -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Payments</h6>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-link">View All</a>
                </div>
                <div class="card-body">
                    @forelse($recentPayments ?? [] as $payment)
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-circle bg-info mr-3">
                                <span class="avatar-initials">KES</span>
                            </div>
                            <div class="flex-grow-1">
                                <a href="{{ route('admin.payments.show', $payment->id) }}" class="text-decoration-none">
                                    <h6 class="mb-0">{{ $payment->member->first_name ?? '' }} {{ $payment->member->last_name ?? '' }}</h6>
                                </a>
                                <small class="text-muted">
                                    {{ number_format($payment->amount ?? 0, 2) }} • 
                                    {{ ucfirst($payment->type ?? $payment->payment_type ?? 'payment') }} • 
                                    {{ $payment->created_at ? $payment->created_at->diffForHumans() : 'N/A' }}
                                </small>
                            </div>
                            <div>
                                <span class="badge badge-{{ $payment->status == 'completed' ? 'success' : ($payment->status == 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($payment->status ?? 'unknown') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No recent payments</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Upcoming Activities -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Upcoming Activities</h6>
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-sm btn-link">View All</a>
                </div>
                <div class="card-body">
                    @forelse($upcomingActivities ?? [] as $activity)
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-circle bg-warning mr-3">
                                <span class="avatar-initials">{{ strtoupper(substr($activity->activity_type ?? 'EV', 0, 2)) }}</span>
                            </div>
                            <div class="flex-grow-1">
                                <a href="{{ route('admin.activities.show', $activity->id) }}" class="text-decoration-none">
                                    <h6 class="mb-0">{{ $activity->title ?? 'Untitled' }}</h6>
                                </a>
                                <small class="text-muted">
                                    {{ $activity->date ? $activity->date->format('M d, Y') : 'N/A' }} • 
                                    {{ $activity->start_time ? $activity->start_time->format('H:i') : 'N/A' }} • 
                                    {{ $activity->venue ?? 'No venue' }}
                                </small>
                            </div>
                            <div>
                                <span class="badge badge-primary">{{ ucfirst($activity->status ?? 'draft') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No upcoming activities</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Log -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Activity Log</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @forelse($recentActivities ?? [] as $activity)
                            <div class="timeline-item">
                                <div class="timeline-icon bg-{{ $activity['color'] ?? 'secondary' }}">
                                    <i class="fas fa-{{ $activity['icon'] ?? 'circle' }}"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="mb-1">{{ $activity['title'] ?? 'Activity' }}</h6>
                                        <small class="text-muted">{{ isset($activity['time']) ? Carbon\Carbon::parse($activity['time'])->diffForHumans() : 'N/A' }}</small>
                                    </div>
                                    <p class="mb-1">{{ $activity['description'] ?? '' }}</p>
                                    <small class="text-muted">
                                        By: {{ $activity['user'] ?? 'System' }}
                                        @isset($activity['details'])
                                            • {{ $activity['details'] }}
                                        @endisset
                                    </small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted mb-0">No recent activities</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add this CSS to your admin layout or here -->
<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
}

.avatar-initials {
    font-size: 14px;
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    padding-bottom: 20px;
}

.timeline-icon {
    position: absolute;
    left: -30px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
}

.timeline-content {
    padding-left: 15px;
    border-left: 2px solid #e3e6f0;
}

.timeline-item:last-child .timeline-content {
    border-left: 2px solid transparent;
}
</style>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Member Growth Chart
    const memberCtx = document.getElementById('memberGrowthChart')?.getContext('2d');
    if (memberCtx) {
        new Chart(memberCtx, {
            type: 'line',
            data: {
                labels: @json($chartData['labels'] ?? []),
                datasets: [{
                    label: 'New Members',
                    data: @json($chartData['data'] ?? []),
                    backgroundColor: 'rgba(78, 115, 223, 0.05)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: 'rgba(78, 115, 223, 1)',
                    tension: 0.3
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }

    // Payment Chart
    const paymentCtx = document.getElementById('paymentChart')?.getContext('2d');
    if (paymentCtx) {
        new Chart(paymentCtx, {
            type: 'bar',
            data: {
                labels: @json($paymentChartData['labels'] ?? []),
                datasets: [
                    {
                        label: 'Completed Payments',
                        data: @json($paymentChartData['completed'] ?? []),
                        backgroundColor: 'rgba(28, 200, 138, 0.8)',
                        borderColor: 'rgba(28, 200, 138, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Pending Payments',
                        data: @json($paymentChartData['pending'] ?? []),
                        backgroundColor: 'rgba(246, 194, 62, 0.8)',
                        borderColor: 'rgba(246, 194, 62, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'KES ' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush