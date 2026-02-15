@extends('admin.layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chart-pie me-2"></i>Reports & Analytics
        </h1>
        <div>
            <a href="{{ route('admin.reports.custom') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus-circle me-1"></i>Custom Report Builder
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Members
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format(\App\Models\Member::count()) }}
                            </div>
                            <small class="text-muted">
                                +{{ \App\Models\Member::whereMonth('created_at', now()->month)->count() }} this month
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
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
                                Total Revenue
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format(\App\Models\Payment::where('status', 'completed')->sum('amount'), 2) }}
                            </div>
                            <small class="text-muted">
                                +KES {{ number_format(\App\Models\Payment::whereMonth('created_at', now()->month)->where('status', 'completed')->sum('amount'), 2) }} this month
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill fa-2x text-gray-300"></i>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $collectionRate ?? 0 }}%
                            </div>
                            <small class="text-muted">
                                {{ \App\Models\Contribution::where('status', 'pending')->count() }} pending
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percent fa-2x text-gray-300"></i>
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
                                Activities
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Activity::whereYear('date', now()->year)->count() }}
                            </div>
                            <small class="text-muted">
                                {{ \App\Models\Activity::where('date', '>=', now())->count() }} upcoming
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Categories -->
    <div class="row">
        <!-- Member Growth Report -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-line me-2"></i>Member Growth
                    </h6>
                    <span class="badge bg-info">Updated daily</span>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Track member acquisition and growth trends over time.</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small">Total: {{ number_format(\App\Models\Member::count()) }}</span>
                        <a href="{{ route('admin.reports.member-growth') }}" class="btn btn-primary btn-sm">
                            View Report <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Report -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-money-bill-wave me-2"></i>Financial Report
                    </h6>
                    <span class="badge bg-success">KES {{ number_format(\App\Models\Payment::where('status', 'completed')->sum('amount'), 0) }}</span>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Analyze revenue, payment trends, and financial health.</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small">This month: KES {{ number_format(\App\Models\Payment::whereMonth('created_at', now()->month)->where('status', 'completed')->sum('amount'), 2) }}</span>
                        <a href="{{ route('admin.reports.financial') }}" class="btn btn-success btn-sm">
                            View Report <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Demographics Report -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-users me-2"></i>Demographics
                    </h6>
                    <span class="badge bg-info">{{ \App\Models\Member::distinct('county')->count() }} counties</span>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Understand your membership composition and diversity.</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small">Avg. Age: {{ round(\DB::select("SELECT AVG(TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE())) as avg_age FROM members")[0]->avg_age ?? 0, 1) }}</span>
                        <a href="{{ route('admin.reports.demographics') }}" class="btn btn-info btn-sm">
                            View Report <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contributions Report -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-hand-holding-usd me-2"></i>Contributions
                    </h6>
                    <span class="badge bg-warning text-dark">Collection: {{ $collectionRate ?? 0 }}%</span>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Track member contributions and payment compliance.</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small">Total: KES {{ number_format(\App\Models\Contribution::sum('amount'), 2) }}</span>
                        <a href="{{ route('admin.reports.contributions') }}" class="btn btn-warning btn-sm">
                            View Report <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activities Report -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-danger">
                        <i class="fas fa-calendar-alt me-2"></i>Activities & Events
                    </h6>
                    <span class="badge bg-danger">{{ \App\Models\Activity::whereYear('date', now()->year)->count() }} events</span>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Analyze event participation and attendance trends.</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small">Avg. Attendance: {{ round(\App\Models\Activity::avg('participants') ?? 0, 1) }}</span>
                        <a href="{{ route('admin.reports.activities') }}" class="btn btn-danger btn-sm">
                            View Report <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Dashboard -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-secondary">
                        <i class="fas fa-chart-bar me-2"></i>Analytics Dashboard
                    </h6>
                    <span class="badge bg-secondary">Live data</span>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Real-time visualizations and key performance indicators.</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small">Updated in real-time</span>
                        <a href="{{ route('admin.reports.analytics') }}" class="btn btn-secondary btn-sm">
                            View Dashboard <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Reports -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-bolt me-2"></i>Quick Reports
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="{{ route('admin.reports.member-growth', ['period' => 'monthly', 'export' => 'pdf']) }}" 
                       class="btn btn-outline-danger w-100 text-start">
                        <i class="fas fa-file-pdf me-2"></i>Member Roster PDF
                        <small class="d-block text-muted">Complete member list</small>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="{{ route('admin.reports.financial', ['period' => 'yearly', 'export' => 'pdf']) }}" 
                       class="btn btn-outline-success w-100 text-start">
                        <i class="fas fa-file-pdf me-2"></i>Annual Financials
                        <small class="d-block text-muted">Year to date summary</small>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="{{ route('admin.reports.contributions', ['export' => 'pdf']) }}" 
                       class="btn btn-outline-warning w-100 text-start">
                        <i class="fas fa-file-pdf me-2"></i>Contributions Report
                        <small class="d-block text-muted">Monthly collection summary</small>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="{{ route('admin.reports.custom') }}" 
                       class="btn btn-outline-primary w-100 text-start">
                        <i class="fas fa-plus-circle me-2"></i>Custom Report
                        <small class="d-block text-muted">Build your own report</small>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Member Activity -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-history me-2"></i>Recent Member Activity
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Membership #</th>
                            <th>Status</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\Member::latest()->take(5)->get() as $member)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-2" style="width: 30px; height: 30px; background-color: #4e73df;">
                                        <span class="initials text-white" style="font-size: 12px; line-height: 30px;">
                                            {{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        {{ $member->first_name }} {{ $member->last_name }}
                                    </div>
                                </div>
                            </td>
                            <td>{{ $member->membership_number }}</td>
                            <td>
                                @if($member->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($member->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($member->status) }}</span>
                                @endif
                            </td>
                            <td>{{ $member->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer text-center">
            <a href="{{ route('admin.members.index') }}" class="text-decoration-none">
                View All Members <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 30px;
    height: 30px;
    background-color: #4e73df;
    border-radius: 50%;
    text-align: center;
}
.initials {
    font-size: 12px;
    line-height: 30px;
    color: #fff;
    font-weight: bold;
}
</style>

@push('scripts')
<script>
// Collection rate AJAX update
document.addEventListener('DOMContentLoaded', function() {
    fetch('{{ route("admin.reports.collection-rate") }}')
        .then(response => response.json())
        .then(data => {
            document.querySelectorAll('.collection-rate').forEach(el => {
                el.textContent = data.rate + '%';
            });
        })
        .catch(error => console.error('Error fetching collection rate:', error));
});
</script>
@endpush
@endsection