@extends('admin.layouts.app')

@section('title', 'My Profile')

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, #224abe 100%);
        border-radius: 0.5rem 0.5rem 0 0;
        padding: 2rem;
        color: white;
        position: relative;
    }
    
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(0, 0, 0, 0.1);
        object-fit: cover;
    }
    
    .profile-avatar-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid white;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: 600;
        color: white;
        margin: 0 auto;
    }
    
    .upload-overlay {
        position: absolute;
        bottom: 0;
        right: 50%;
        transform: translateX(50%);
        background: rgba(0, 0, 0, 0.5);
        color: white;
        padding: 0.5rem;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .upload-overlay:hover {
        background: rgba(0, 0, 0, 0.7);
    }
    
    .info-card {
        background: white;
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.05);
    }
    
    .info-card-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e3e6f0;
    }
    
    .info-label {
        font-size: 0.75rem;
        color: #858796;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }
    
    .info-value {
        font-size: 0.95rem;
        font-weight: 500;
        color: var(--dark-color);
    }
    
    .session-card {
        border-left: 4px solid var(--primary-color);
        transition: all 0.3s;
    }
    
    .session-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
    }
    
    .current-session {
        border-left-color: var(--success-color);
        background: rgba(28, 200, 138, 0.05);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">My Profile</h1>
        <div>
            <a href="{{ route('admin.profile.login-history') }}" class="btn btn-sm btn-info shadow-sm me-2">
                <i class="fas fa-history fa-sm text-white-50"></i> Login History
            </a>
            <a href="{{ route('admin.profile.export') }}" class="btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Export Data
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> Please fix the errors below.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Profile Photo & Summary -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="profile-header text-center">
                    <div class="position-relative d-inline-block">
                        @if($user->profile_photo)
                            <img src="{{ Storage::url($user->profile_photo) }}" 
                                 alt="{{ $user->name }}" 
                                 class="profile-avatar">
                        @else
                            <div class="profile-avatar-placeholder">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                        
                        <!-- Upload Photo Button -->
                        <button type="button" class="upload-overlay" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">
                            <i class="fas fa-camera"></i>
                        </button>
                    </div>
                    
                    <h4 class="mt-3 mb-1 text-white">{{ $user->name }}</h4>
                    <p class="mb-0 text-white-50">{{ $user->email }}</p>
                    
                    @if($user->roles->count() > 0)
                        <div class="mt-2">
                            @foreach($user->roles as $role)
                                <span class="badge bg-light text-dark me-1">{{ $role->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
                
                <div class="card-body">
                    <!-- Account Statistics -->
                    <div class="info-card-title">Account Statistics</div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="info-label">Member Since</div>
                            <div class="info-value">{{ $user->created_at->format('M d, Y') }}</div>
                        </div>
                        <div class="col-6">
                            <div class="info-label">Account Age</div>
                            <div class="info-value">{{ $stats['account_age'] }}</div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="info-label">Total Logins</div>
                            <div class="info-value">{{ $stats['total_logins'] }}</div>
                        </div>
                        <div class="col-6">
                            <div class="info-label">Last Login</div>
                            <div class="info-value">{{ $stats['last_login'] ? $stats['last_login']->diffForHumans() : 'Never' }}</div>
                        </div>
                    </div>
                    
                    @if($stats['last_ip'])
                        <div class="mb-3">
                            <div class="info-label">Last IP Address</div>
                            <div class="info-value">{{ $stats['last_ip'] }}</div>
                        </div>
                    @endif
                    
                    <!-- Two Factor Authentication -->
                    <div class="info-card-title mt-4">Security</div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="info-value">Two-Factor Authentication</div>
                            <div class="info-label">
                                @if($user->two_factor_enabled ?? false)
                                    <span class="text-success">Enabled</span>
                                @else
                                    <span class="text-muted">Disabled</span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('admin.profile.two-factor') }}" class="btn btn-sm btn-{{ $user->two_factor_enabled ?? false ? 'warning' : 'primary' }}">
                            {{ $user->two_factor_enabled ?? false ? 'Configure' : 'Enable' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Information & Settings -->
        <div class="col-xl-8 col-lg-7">
            <!-- Edit Profile Form -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Profile Information</h6>
                    <button type="button" class="btn btn-sm btn-primary" onclick="document.getElementById('profileForm').submit();">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                </div>
                <div class="card-body">
                    <form id="profileForm" method="POST" action="{{ route('admin.profile.update') }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone_number" class="form-label">Phone Number</label>
                                <input type="text" class="form-control @error('phone_number') is-invalid @enderror" 
                                       id="phone_number" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}">
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="language" class="form-label">Language</label>
                                <select class="form-select @error('language') is-invalid @enderror" 
                                        id="language" name="language">
                                    <option value="en" {{ old('language', $user->language ?? 'en') == 'en' ? 'selected' : '' }}>English</option>
                                    <option value="sw" {{ old('language', $user->language ?? '') == 'sw' ? 'selected' : '' }}>Swahili</option>
                                </select>
                                @error('language')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="timezone" class="form-label">Timezone</label>
                                <select class="form-select @error('timezone') is-invalid @enderror" 
                                        id="timezone" name="timezone">
                                    <option value="Africa/Nairobi" {{ old('timezone', $user->timezone ?? 'Africa/Nairobi') == 'Africa/Nairobi' ? 'selected' : '' }}>Nairobi (EAT)</option>
                                    <option value="Africa/Lagos" {{ old('timezone', $user->timezone ?? '') == 'Africa/Lagos' ? 'selected' : '' }}>Lagos (WAT)</option>
                                    <option value="Africa/Cairo" {{ old('timezone', $user->timezone ?? '') == 'Africa/Cairo' ? 'selected' : '' }}>Cairo (EET)</option>
                                </select>
                                @error('timezone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" class="form-control @error('country') is-invalid @enderror" 
                                       id="country" name="country" value="{{ old('country', $user->country ?? 'Kenya') }}">
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="2">{{ old('address', $user->address ?? '') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea class="form-control @error('bio') is-invalid @enderror" 
                                          id="bio" name="bio" rows="3" placeholder="Tell us a little about yourself...">{{ old('bio', $user->bio ?? '') }}</textarea>
                                @error('bio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Change Password</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.profile.password') }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password" name="current_password" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                                       id="new_password" name="new_password" required>
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Minimum 8 characters, mix of letters, numbers & symbols</div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" 
                                       id="new_password_confirmation" name="new_password_confirmation" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-key me-1"></i> Change Password
                        </button>
                    </form>
                </div>
            </div>

            <!-- Active Sessions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Active Sessions</h6>
                    <form method="POST" action="{{ route('admin.profile.sessions.revoke-all') }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('This will log you out from all other devices. Continue?')">
                            <i class="fas fa-sign-out-alt me-1"></i> Sign Out All Devices
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    @php
                        $currentSessionId = session()->getId();
                        $sessions = DB::table('sessions')
                            ->where('user_id', $user->id)
                            ->orderBy('last_activity', 'desc')
                            ->get();
                    @endphp

                    @if($sessions->isEmpty())
                        <p class="text-muted mb-0">No active sessions found.</p>
                    @else
                        @foreach($sessions as $session)
                            @php
                                $agent = new Jenssegers\Agent\Agent();
                                $agent->setUserAgent($session->user_agent);
                                $isCurrent = $session->id === $currentSessionId;
                            @endphp
                            
                            <div class="session-card p-3 mb-2 {{ $isCurrent ? 'current-session' : '' }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            @if($agent->isMobile())
                                                <i class="fas fa-mobile-alt fa-2x text-gray-400"></i>
                                            @elseif($agent->isTablet())
                                                <i class="fas fa-tablet-alt fa-2x text-gray-400"></i>
                                            @else
                                                <i class="fas fa-desktop fa-2x text-gray-400"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold">
                                                {{ $agent->browser() }} on {{ $agent->platform() }}
                                                @if($isCurrent)
                                                    <span class="badge bg-success ms-2">Current Session</span>
                                                @endif
                                            </div>
                                            <div class="small text-muted">
                                                IP: {{ $session->ip_address }} • 
                                                Last active: {{ Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if(!$isCurrent)
                                        <form method="POST" action="{{ route('admin.profile.sessions.revoke') }}">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="session_id" value="{{ $session->id }}">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Revoke this session?')">
                                                <i class="fas fa-times"></i> Revoke
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Photo Modal -->
<div class="modal fade" id="uploadPhotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Profile Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.profile.photo') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="text-center mb-4">
                        @if($user->profile_photo)
                            <img src="{{ Storage::url($user->profile_photo) }}" 
                                 alt="{{ $user->name }}" 
                                 class="rounded-circle mb-3" 
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="avatar-circle bg-primary mx-auto mb-3" style="width: 150px; height: 150px; font-size: 60px;">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label for="photo" class="form-label">Choose Image</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                        <div class="form-text">Maximum file size: 2MB. Supported formats: JPEG, PNG, JPG, GIF</div>
                    </div>
                </div>
                <div class="modal-footer">
                    @if($user->profile_photo)
                        <button type="button" class="btn btn-danger" onclick="document.getElementById('removePhotoForm').submit();">
                            <i class="fas fa-trash me-1"></i> Remove
                        </button>
                    @endif
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-1"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Remove Photo Form -->
@if($user->profile_photo)
    <form id="removePhotoForm" method="POST" action="{{ route('admin.profile.photo-remove') }}" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endif

@endsection

@push('scripts')
<script>
    // Preview image before upload
    document.getElementById('photo')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.querySelector('#uploadPhotoModal img');
                if (preview) {
                    preview.src = e.target.result;
                }
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush