@extends('admin.layouts.app')

@section('title', 'Login History')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Login History</h1>
        <a href="{{ route('admin.profile.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Profile
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Recent Login Activity</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>IP Address</th>
                            <th>Device</th>
                            <th>Browser</th>
                            <th>Platform</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Logout Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loginHistories as $history)
                            <tr>
                                <td>{{ $history->login_at->format('M d, Y H:i:s') }}</td>
                                <td>{{ $history->ip_address ?? 'N/A' }}</td>
                                <td>
                                    @if($history->device_type == 'Mobile')
                                        <i class="fas fa-mobile-alt me-1"></i>
                                    @elseif($history->device_type == 'Tablet')
                                        <i class="fas fa-tablet-alt me-1"></i>
                                    @else
                                        <i class="fas fa-desktop me-1"></i>
                                    @endif
                                    {{ $history->device_type ?? 'Unknown' }}
                                </td>
                                <td>{{ $history->browser ?? 'N/A' }}</td>
                                <td>{{ $history->platform ?? 'N/A' }}</td>
                                <td>{{ $history->location ?? 'N/A' }}</td>
                                <td>
                                    @if($history->is_successful)
                                        <span class="badge bg-success">Success</span>
                                    @else
                                        <span class="badge bg-danger">Failed</span>
                                    @endif
                                </td>
                                <td>{{ $history->logout_at ? $history->logout_at->format('M d, Y H:i:s') : 'Active' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-history fa-3x text-gray-300 mb-3"></i>
                                    <p class="text-muted mb-0">No login history found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $loginHistories->links() }}
            </div>
        </div>
    </div>
</div>
@endsection