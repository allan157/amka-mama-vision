<ul class="sidebar navbar-nav">
    <!-- Sidebar Brand -->
    <div class="sidebar-brand d-flex align-items-center justify-content-center py-3">
        <div class="sidebar-brand-icon">
            @if(setting('organization_logo'))
                <img src="{{ Storage::url(setting('organization_logo')) }}" alt="Logo" height="40">
            @else
                <i class="fas fa-hand-holding-heart fa-2x text-white"></i>
            @endif
        </div>
        <div class="sidebar-brand-text mx-3 text-white fw-bold">
            {{ setting('organization_name', 'AMKA MAMA') }}
        </div>
    </div>
    
    <hr class="sidebar-divider my-0 bg-light">
    
    <!-- Dashboard (No Submenu) -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>
    
    <hr class="sidebar-divider bg-light">
    <div class="sidebar-heading text-white-50 text-xs fw-bold text-uppercase px-3">
        Management
    </div>
    
    <!-- MEMBERS MODULE - With Submenu (Fixed) -->
    <li class="nav-item {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
        <a class="nav-link" href="javascript:void(0);" onclick="toggleSubmenu('collapseMembers')" 
           aria-expanded="{{ request()->routeIs('admin.members.*') ? 'true' : 'false' }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Members</span>
            <i class="fas fa-chevron-{{ request()->routeIs('admin.members.*') ? 'down' : 'right' }} ms-auto small"></i>
        </a>
        <div id="collapseMembers" class="collapse {{ request()->routeIs('admin.members.*') ? 'show' : '' }}">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->routeIs('admin.members.index') && !request()->has('status') ? 'active' : '' }}" 
                   href="{{ route('admin.members.index') }}">
                    <i class="fas fa-list me-2"></i>All Members
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.members.create') ? 'active' : '' }}" 
                   href="{{ route('admin.members.create') }}">
                    <i class="fas fa-plus-circle me-2"></i>Add New Member
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.members.index') && request('status') == 'pending' ? 'active' : '' }}" 
                   href="{{ route('admin.members.index', ['status' => 'pending']) }}">
                    <i class="fas fa-clock me-2"></i>Pending Approvals
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.members.export') ? 'active' : '' }}" 
                   href="{{ route('admin.members.export', 'csv') }}">
                    <i class="fas fa-download me-2"></i>Export Members
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.members.search') ? 'active' : '' }}" 
                   href="{{ route('admin.members.search') }}">
                    <i class="fas fa-search me-2"></i>Search Members
                </a>
            </div>
        </div>
    </li>
    
    <!-- PAYMENTS MODULE - With Submenu (Fixed) -->
    <li class="nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
        <a class="nav-link" href="javascript:void(0);" onclick="toggleSubmenu('collapsePayments')" 
           aria-expanded="{{ request()->routeIs('admin.payments.*') ? 'true' : 'false' }}">
            <i class="fas fa-fw fa-money-bill-wave"></i>
            <span>Payments</span>
            <i class="fas fa-chevron-{{ request()->routeIs('admin.payments.*') ? 'down' : 'right' }} ms-auto small"></i>
        </a>
        <div id="collapsePayments" class="collapse {{ request()->routeIs('admin.payments.*') ? 'show' : '' }}">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->routeIs('admin.payments.index') && !request()->has('status') ? 'active' : '' }}" 
                   href="{{ route('admin.payments.index') }}">
                    <i class="fas fa-list me-2"></i>All Payments
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.payments.manual') ? 'active' : '' }}" 
                   href="{{ route('admin.payments.manual') }}">
                    <i class="fas fa-plus-circle me-2"></i>Record Payment
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.payments.index') && request('status') == 'pending' ? 'active' : '' }}" 
                   href="{{ route('admin.payments.index', ['status' => 'pending']) }}">
                    <i class="fas fa-clock me-2"></i>Pending Verification
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.payments.export') ? 'active' : '' }}" 
                   href="{{ route('admin.payments.export') }}">
                    <i class="fas fa-download me-2"></i>Export Payments
                </a>
            </div>
        </div>
    </li>
    
    <!-- CONTRIBUTIONS MODULE - With Submenu (Fixed) -->
    <li class="nav-item {{ request()->routeIs('admin.contributions.*') ? 'active' : '' }}">
        <a class="nav-link" href="javascript:void(0);" onclick="toggleSubmenu('collapseContributions')" 
           aria-expanded="{{ request()->routeIs('admin.contributions.*') ? 'true' : 'false' }}">
            <i class="fas fa-fw fa-coins"></i>
            <span>Contributions</span>
            <i class="fas fa-chevron-{{ request()->routeIs('admin.contributions.*') ? 'down' : 'right' }} ms-auto small"></i>
        </a>
        <div id="collapseContributions" class="collapse {{ request()->routeIs('admin.contributions.*') ? 'show' : '' }}">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->routeIs('admin.contributions.index') && !request()->has('status') ? 'active' : '' }}" 
                   href="{{ route('admin.contributions.index') }}">
                    <i class="fas fa-list me-2"></i>All Contributions
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.contributions.create') ? 'active' : '' }}" 
                   href="{{ route('admin.contributions.create') }}">
                    <i class="fas fa-plus-circle me-2"></i>Add Contribution
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.contributions.bulk.create') ? 'active' : '' }}" 
                   href="{{ route('admin.contributions.bulk.create') }}">
                    <i class="fas fa-layer-group me-2"></i>Bulk Create
                </a>
                <div class="dropdown-divider"></div>
                <h6 class="collapse-header text-primary">Status Filters</h6>
                <a class="collapse-item" href="{{ route('admin.contributions.index', ['status' => 'pending']) }}">
                    <i class="fas fa-clock me-2 text-warning"></i>Pending
                </a>
                <a class="collapse-item" href="{{ route('admin.contributions.index', ['status' => 'paid']) }}">
                    <i class="fas fa-check-circle me-2 text-success"></i>Paid
                </a>
                <a class="collapse-item" href="{{ route('admin.contributions.index', ['status' => 'overdue']) }}">
                    <i class="fas fa-exclamation-triangle me-2 text-danger"></i>Overdue
                </a>
                <div class="dropdown-divider"></div>
                <h6 class="collapse-header text-primary">Exports</h6>
                <a class="collapse-item" href="{{ route('admin.contributions.export.csv') }}">
                    <i class="fas fa-file-csv me-2 text-success"></i>Export CSV
                </a>
                <a class="collapse-item" href="{{ route('admin.contributions.export.pdf') }}">
                    <i class="fas fa-file-pdf me-2 text-danger"></i>Export PDF
                </a>
            </div>
        </div>
    </li>
    
    <!-- ACTIVITIES MODULE - With Submenu (Fixed) -->
    <li class="nav-item {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}">
        <a class="nav-link" href="javascript:void(0);" onclick="toggleSubmenu('collapseActivities')" 
           aria-expanded="{{ request()->routeIs('admin.activities.*') ? 'true' : 'false' }}">
            <i class="fas fa-fw fa-calendar-alt"></i>
            <span>Activities</span>
            <i class="fas fa-chevron-{{ request()->routeIs('admin.activities.*') ? 'down' : 'right' }} ms-auto small"></i>
        </a>
        <div id="collapseActivities" class="collapse {{ request()->routeIs('admin.activities.*') ? 'show' : '' }}">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->routeIs('admin.activities.index') && request('view', 'list') == 'list' ? 'active' : '' }}" 
                   href="{{ route('admin.activities.index', ['view' => 'list']) }}">
                    <i class="fas fa-list me-2"></i>List View
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.activities.index') && request('view') == 'calendar' ? 'active' : '' }}" 
                   href="{{ route('admin.activities.index', ['view' => 'calendar']) }}">
                    <i class="fas fa-calendar me-2"></i>Calendar View
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.activities.create') ? 'active' : '' }}" 
                   href="{{ route('admin.activities.create') }}">
                    <i class="fas fa-plus-circle me-2"></i>Create Event
                </a>
                <div class="dropdown-divider"></div>
                <h6 class="collapse-header text-primary">Status Filters</h6>
                <a class="collapse-item" href="{{ route('admin.activities.index', ['status' => 'published']) }}">
                    <i class="fas fa-check-circle me-2 text-success"></i>Published
                </a>
                <a class="collapse-item" href="{{ route('admin.activities.index', ['status' => 'draft']) }}">
                    <i class="fas fa-pen me-2 text-secondary"></i>Drafts
                </a>
                <a class="collapse-item" href="{{ route('admin.activities.index', ['status' => 'completed']) }}">
                    <i class="fas fa-check-double me-2 text-info"></i>Completed
                </a>
            </div>
        </div>
    </li>
    
    <!-- ATTENDANCE MODULE - With Submenu (Fixed) -->
    <li class="nav-item {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">
        <a class="nav-link" href="javascript:void(0);" onclick="toggleSubmenu('collapseAttendance')" 
           aria-expanded="{{ request()->routeIs('admin.attendance.*') ? 'true' : 'false' }}">
            <i class="fas fa-fw fa-check-circle"></i>
            <span>Attendance</span>
            <i class="fas fa-chevron-{{ request()->routeIs('admin.attendance.*') ? 'down' : 'right' }} ms-auto small"></i>
        </a>
        <div id="collapseAttendance" class="collapse {{ request()->routeIs('admin.attendance.*') ? 'show' : '' }}">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->routeIs('admin.attendance.index') ? 'active' : '' }}" 
                   href="{{ route('admin.attendance.index') }}">
                    <i class="fas fa-list me-2"></i>All Records
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.attendance.today') ? 'active' : '' }}" 
                   href="{{ route('admin.attendance.today') }}">
                    <i class="fas fa-sun me-2"></i>Today's Attendance
                </a>
                <div class="dropdown-divider"></div>
                <a class="collapse-item {{ request()->routeIs('admin.attendance.export') ? 'active' : '' }}" 
                   href="{{ route('admin.attendance.export') }}">
                    <i class="fas fa-download me-2"></i>Export
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.attendance.stats') ? 'active' : '' }}" 
                   href="{{ route('admin.attendance.stats') }}">
                    <i class="fas fa-chart-line me-2"></i>Statistics
                </a>
            </div>
        </div>
    </li>
    
    <hr class="sidebar-divider bg-light">
    <div class="sidebar-heading text-white-50 text-xs fw-bold text-uppercase px-3">
        Communications
    </div>
    
    <!-- SMS MODULE - With Submenu (Fixed) -->
    <li class="nav-item {{ request()->routeIs('admin.sms.*') ? 'active' : '' }}">
        <a class="nav-link" href="javascript:void(0);" onclick="toggleSubmenu('collapseSMS')" 
           aria-expanded="{{ request()->routeIs('admin.sms.*') ? 'true' : 'false' }}">
            <i class="fas fa-fw fa-comment"></i>
            <span>SMS</span>
            <i class="fas fa-chevron-{{ request()->routeIs('admin.sms.*') ? 'down' : 'right' }} ms-auto small"></i>
        </a>
        <div id="collapseSMS" class="collapse {{ request()->routeIs('admin.sms.*') ? 'show' : '' }}">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->routeIs('admin.sms.index') ? 'active' : '' }}" 
                   href="{{ route('admin.sms.index') }}">
                    <i class="fas fa-paper-plane me-2"></i>Send SMS
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.sms.logs') ? 'active' : '' }}" 
                   href="{{ route('admin.sms.logs') }}">
                    <i class="fas fa-history me-2"></i>SMS Logs
                </a>
            </div>
        </div>
    </li>
    
    <hr class="sidebar-divider bg-light">
    <div class="sidebar-heading text-white-50 text-xs fw-bold text-uppercase px-3">
        Reports
    </div>
    
    <!-- REPORTS MODULE - With Submenu (Fixed) -->
    <li class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
        <a class="nav-link" href="javascript:void(0);" onclick="toggleSubmenu('collapseReports')" 
           aria-expanded="{{ request()->routeIs('admin.reports.*') ? 'true' : 'false' }}">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Reports</span>
            <i class="fas fa-chevron-{{ request()->routeIs('admin.reports.*') ? 'down' : 'right' }} ms-auto small"></i>
        </a>
        <div id="collapseReports" class="collapse {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}" 
                   href="{{ route('admin.reports.index') }}">
                    <i class="fas fa-home me-2"></i>Reports Dashboard
                </a>
                <div class="dropdown-divider"></div>
                <h6 class="collapse-header text-primary">Standard Reports</h6>
                <a class="collapse-item {{ request()->routeIs('admin.reports.member-growth') ? 'active' : '' }}" 
                   href="{{ route('admin.reports.member-growth') }}">
                    <i class="fas fa-chart-line me-2"></i>Member Growth
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.reports.financial') ? 'active' : '' }}" 
                   href="{{ route('admin.reports.financial') }}">
                    <i class="fas fa-money-bill-wave me-2"></i>Financial
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.reports.demographics') ? 'active' : '' }}" 
                   href="{{ route('admin.reports.demographics') }}">
                    <i class="fas fa-users me-2"></i>Demographics
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.reports.contributions') ? 'active' : '' }}" 
                   href="{{ route('admin.reports.contributions') }}">
                    <i class="fas fa-coins me-2"></i>Contributions
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.reports.activities') ? 'active' : '' }}" 
                   href="{{ route('admin.reports.activities') }}">
                    <i class="fas fa-calendar-alt me-2"></i>Activities
                </a>
                <div class="dropdown-divider"></div>
                <h6 class="collapse-header text-primary">Advanced</h6>
                <a class="collapse-item {{ request()->routeIs('admin.reports.analytics') ? 'active' : '' }}" 
                   href="{{ route('admin.reports.analytics') }}">
                    <i class="fas fa-chart-pie me-2"></i>Analytics
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.reports.custom') ? 'active' : '' }}" 
                   href="{{ route('admin.reports.custom') }}">
                    <i class="fas fa-sliders me-2"></i>Custom Report
                </a>
            </div>
        </div>
    </li>
    
    <hr class="sidebar-divider bg-light">
    <div class="sidebar-heading text-white-50 text-xs fw-bold text-uppercase px-3">
        System
    </div>
    
    <!-- USERS MODULE - With Submenu (Protected) (Fixed) -->
    @can('manage-users')
    <li class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <a class="nav-link" href="javascript:void(0);" onclick="toggleSubmenu('collapseUsers')" 
           aria-expanded="{{ request()->routeIs('admin.users.*') ? 'true' : 'false' }}">
            <i class="fas fa-fw fa-user-cog"></i>
            <span>Users</span>
            <i class="fas fa-chevron-{{ request()->routeIs('admin.users.*') ? 'down' : 'right' }} ms-auto small"></i>
        </a>
        <div id="collapseUsers" class="collapse {{ request()->routeIs('admin.users.*') ? 'show' : '' }}">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" 
                   href="{{ route('admin.users.index') }}">
                    <i class="fas fa-list me-2"></i>All Users
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.users.create') ? 'active' : '' }}" 
                   href="{{ route('admin.users.create') }}">
                    <i class="fas fa-plus-circle me-2"></i>Add User
                </a>
            </div>
        </div>
    </li>
    @endcan
    
    <!-- ROLES MODULE - With Submenu (Protected) (Fixed) -->
    @can('manage-roles')
    <li class="nav-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
        <a class="nav-link" href="javascript:void(0);" onclick="toggleSubmenu('collapseRoles')" 
           aria-expanded="{{ request()->routeIs('admin.roles.*') ? 'true' : 'false' }}">
            <i class="fas fa-fw fa-shield-alt"></i>
            <span>Roles & Permissions</span>
            <i class="fas fa-chevron-{{ request()->routeIs('admin.roles.*') ? 'down' : 'right' }} ms-auto small"></i>
        </a>
        <div id="collapseRoles" class="collapse {{ request()->routeIs('admin.roles.*') ? 'show' : '' }}">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->routeIs('admin.roles.index') ? 'active' : '' }}" 
                   href="{{ route('admin.roles.index') }}">
                    <i class="fas fa-list me-2"></i>All Roles
                </a>
                <a class="collapse-item {{ request()->routeIs('admin.roles.create') ? 'active' : '' }}" 
                   href="{{ route('admin.roles.create') }}">
                    <i class="fas fa-plus-circle me-2"></i>Add Role
                </a>
            </div>
        </div>
    </li>
    @endcan
    
    <!-- SETTINGS MODULE - With Submenu (Fixed) -->
    <li class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <a class="nav-link" href="javascript:void(0);" onclick="toggleSubmenu('collapseSettings')" 
           aria-expanded="{{ request()->routeIs('admin.settings.*') ? 'true' : 'false' }}">
            <i class="fas fa-fw fa-cog"></i>
            <span>Settings</span>
            <i class="fas fa-chevron-{{ request()->routeIs('admin.settings.*') ? 'down' : 'right' }} ms-auto small"></i>
        </a>
        <div id="collapseSettings" class="collapse {{ request()->routeIs('admin.settings.*') ? 'show' : '' }}">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('admin.settings.index') }}#organization">
                    <i class="fas fa-building me-2"></i>Organization
                </a>
                <a class="collapse-item" href="{{ route('admin.settings.index') }}#payment">
                    <i class="fas fa-money-bill me-2"></i>Payment
                </a>
                <a class="collapse-item" href="{{ route('admin.settings.index') }}#sms">
                    <i class="fas fa-comment me-2"></i>SMS
                </a>
                <a class="collapse-item" href="{{ route('admin.settings.index') }}#email">
                    <i class="fas fa-envelope me-2"></i>Email
                </a>
                <a class="collapse-item" href="{{ route('admin.settings.index') }}#system">
                    <i class="fas fa-server me-2"></i>System
                </a>
            </div>
        </div>
    </li>
    
    <!-- BACKUPS MODULE (No Submenu) -->
    <li class="nav-item {{ request()->routeIs('admin.backups.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.backups.index') }}">
            <i class="fas fa-fw fa-database"></i>
            <span>Backups</span>
        </a>
    </li>
    
    <!-- ACTIVITY LOGS MODULE (No Submenu) -->
    <li class="nav-item {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.activity-logs.index') }}">
            <i class="fas fa-fw fa-history"></i>
            <span>Activity Logs</span>
        </a>
    </li>
    
    <!-- PROFILE LINK (No Submenu) -->
    <hr class="sidebar-divider bg-light">
    <li class="nav-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.profile.index') }}">
            <i class="fas fa-fw fa-user"></i>
            <span>My Profile</span>
        </a>
    </li>
</ul>

<!-- Add this JavaScript at the bottom of your sidebar or in your layout -->
<script>
function toggleSubmenu(id) {
    var element = document.getElementById(id);
    var icon = event.currentTarget.querySelector('.fa-chevron-right, .fa-chevron-down');
    
    if (element.classList.contains('show')) {
        element.classList.remove('show');
        if (icon) {
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-right');
        }
    } else {
        element.classList.add('show');
        if (icon) {
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-chevron-down');
        }
    }
}

// Keep submenus open based on active routes
document.addEventListener('DOMContentLoaded', function() {
    // Check if any submenu should be open based on current route
    var activeParents = document.querySelectorAll('.nav-item.active');
    activeParents.forEach(function(item) {
        var collapseDiv = item.querySelector('.collapse');
        if (collapseDiv) {
            collapseDiv.classList.add('show');
            var icon = item.querySelector('.fa-chevron-right, .fa-chevron-down');
            if (icon) {
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-chevron-down');
            }
        }
    });
});
</script>

<style>
/* Sidebar styles for Bootstrap 5 */
.sidebar .nav-item .collapse {
    position: relative;
    left: 0;
    z-index: 1;
    top: 0;
    animation: none;
}

.sidebar .nav-item .collapse .collapse-inner {
    border-radius: 0.35rem;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    margin: 0.5rem 0;
    padding: 0.5rem 0;
}

.sidebar .nav-item .collapsing {
    display: block;
    transition: height 0.15s ease;
}

.sidebar .nav-item .collapse-item {
    display: block;
    padding: 0.5rem 1rem;
    color: #3a3b45;
    text-decoration: none;
    font-size: 0.85rem;
    white-space: nowrap;
}

.sidebar .nav-item .collapse-item:hover {
    background-color: #eaecf4;
    color: #224abe;
}

.sidebar .nav-item .collapse-item.active {
    background-color: #4e73df;
    color: white;
}

.sidebar .nav-item .collapse-header {
    padding: 0.5rem 1rem;
    margin-bottom: 0;
    font-size: 0.7rem;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.1rem;
    color: #4e73df;
}

.sidebar .nav-item .nav-link {
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.sidebar .nav-item .nav-link i:last-child {
    transition: transform 0.2s;
}

.dropdown-divider {
    margin: 0.5rem 0;
    border-top: 1px solid #e3e6f0;
}

/* Fix for Bootstrap 5 collapse */
.collapse:not(.show) {
    display: none;
}

.collapse.show {
    display: block;
}
</style>