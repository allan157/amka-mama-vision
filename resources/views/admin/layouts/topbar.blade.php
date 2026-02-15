<nav class="topbar navbar navbar-expand navbar-light bg-white mb-4 rounded-3">
    <button id="sidebarToggle" class="btn btn-link d-md-none rounded-circle me-3">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="navbar-nav me-auto">
        <h5 class="mb-0 text-gray-800">@yield('title', 'Dashboard')</h5>
    </div>
    
    <!-- Topbar Navbar -->
    <ul class="navbar-nav ms-auto">
        <!-- Notification Dropdown -->
        <li class="nav-item dropdown mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" 
               data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                <!-- Counter - Notifications -->
                <span class="badge bg-danger badge-counter">3+</span>
            </a>
            <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header fw-bold">
                    Notifications
                </h6>
                <a class="dropdown-item" href="#">
                    <i class="fas fa-user-plus me-2 text-success"></i>
                    <span class="small">New member registered</span>
                    <span class="dropdown-text text-xs">2 min ago</span>
                </a>
                <a class="dropdown-item" href="#">
                    <i class="fas fa-money-bill me-2 text-info"></i>
                    <span class="small">Payment received</span>
                    <span class="dropdown-text text-xs">15 min ago</span>
                </a>
                <a class="dropdown-item" href="#">
                    <i class="fas fa-calendar me-2 text-warning"></i>
                    <span class="small">Activity reminder</span>
                    <span class="dropdown-text text-xs">1 hour ago</span>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-center small text-gray-800" href="#">Show All Notifications</a>
            </div>
        </li>
        
        <!-- User Dropdown with Logout -->
        <!-- User Dropdown with Logout -->
<li class="nav-item dropdown mx-1">
    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
       data-bs-toggle="dropdown" aria-expanded="false">
        <div class="d-flex align-items-center">
            @if(Auth::user()->profile_photo)
                <img src="{{ Storage::url(Auth::user()->profile_photo) }}" 
                     alt="{{ Auth::user()->name }}" 
                     class="rounded-circle me-2"
                     style="width: 32px; height: 32px; object-fit: cover;">
            @else
                <div class="avatar-circle bg-primary avatar-sm me-2">
                    <span class="avatar-initials">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}</span>
                </div>
            @endif
            <span class="d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name ?? 'User' }}</span>
        </div>
    </a>
    <div class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
        <div class="dropdown-header text-gray-800">
            <strong>{{ Auth::user()->name ?? '' }}</strong>
            <br>
            <span class="small text-muted">{{ Auth::user()->email ?? '' }}</span>
        </div>
        <div class="dropdown-divider"></div>
        
        <!-- Profile Option -->
        <a class="dropdown-item" href="{{ route('admin.profile.index') }}">
            <i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i>
            My Profile
        </a>
        
        <!-- Settings Option -->
        <a class="dropdown-item" href="{{ route('admin.settings.index') }}">
            <i class="fas fa-cog fa-sm fa-fw me-2 text-gray-400"></i>
            Settings
        </a>
        
        <!-- Activity Log Option -->
        <a class="dropdown-item" href="{{ route('admin.activity-logs.index') }}">
            <i class="fas fa-history fa-sm fa-fw me-2 text-gray-400"></i>
            Activity Log
        </a>
        
        <div class="dropdown-divider"></div>
        
        <!-- Two Factor Auth Status -->
        @if(Auth::user()->two_factor_enabled ?? false)
            <a class="dropdown-item" href="{{ route('admin.profile.two-factor') }}">
                <i class="fas fa-shield-alt fa-sm fa-fw me-2 text-success"></i>
                2FA Enabled
            </a>
        @endif
        
        <!-- LOGOUT BUTTON -->
        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i>
            Logout
        </a>
    </div>
</li>
    </ul>
</nav>

@push('scripts')
<script>
    // Optional: Handle logout directly without modal if preferred
    document.addEventListener('DOMContentLoaded', function() {
        const logoutLinks = document.querySelectorAll('a[data-bs-target="#logoutModal"]');
        logoutLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));
                logoutModal.show();
            });
        });
    });
</script>
@endpush