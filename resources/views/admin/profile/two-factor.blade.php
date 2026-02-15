@extends('admin.layouts.app')

@section('title', 'Two-Factor Authentication')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Two-Factor Authentication</h1>
        <a href="{{ route('admin.profile.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Profile
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        {{ ($user->two_factor_enabled ?? false) ? 'Configure' : 'Enable' }} Two-Factor Authentication
                    </h6>
                </div>
                <div class="card-body">
                    @if($user->two_factor_enabled ?? false)
                        <!-- Disable 2FA -->
                        <div class="alert alert-success">
                            <i class="fas fa-shield-alt me-2"></i>
                            Two-factor authentication is currently <strong>ENABLED</strong> on your account.
                        </div>
                        
                        <div class="text-center py-4">
                            <i class="fas fa-qrcode fa-4x text-primary mb-3"></i>
                            <h5>Recovery Codes</h5>
                            <p class="text-muted mb-4">
                                Recovery codes can be used to access your account if you lose access to your authenticator app.
                                <br>Keep these codes in a safe place.
                            </p>
                            
                            <div id="recoveryCodes" class="bg-light p-4 rounded mb-4" style="display: none;">
                                <!-- Codes will be loaded via AJAX -->
                            </div>
                            
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-info" onclick="showRecoveryCodes()">
                                    <i class="fas fa-eye me-1"></i> Show Recovery Codes
                                </button>
                                <button type="button" class="btn btn-warning" onclick="regenerateRecoveryCodes()">
                                    <i class="fas fa-redo-alt me-1"></i> Regenerate Codes
                                </button>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <form method="POST" action="{{ route('admin.profile.two-factor.disable') }}">
                            @csrf
                            @method('DELETE')
                            <div class="text-center">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to disable two-factor authentication?')">
                                    <i class="fas fa-unlock-alt me-1"></i> Disable Two-Factor Authentication
                                </button>
                            </div>
                        </form>
                        
                    @else
                        <!-- Enable 2FA -->
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Two-factor authentication adds an extra layer of security to your account. Once enabled, you'll need to enter a code from your authenticator app in addition to your password.
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 text-center border-end">
                                <h5 class="mb-3">1. Scan QR Code</h5>
                                <div class="qr-code-container bg-light p-4 rounded mb-3">
                                    {!! $qrCode !!}
                                </div>
                                <p class="small text-muted">
                                    Scan this QR code with your authenticator app<br>
                                    (Google Authenticator, Authy, etc.)
                                </p>
                            </div>
                            
                            <div class="col-md-6">
                                <h5 class="mb-3">2. Enter Verification Code</h5>
                                <form method="POST" action="{{ route('admin.profile.two-factor.enable') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="code" class="form-label">6-digit Code</label>
                                        <input type="text" class="form-control form-control-lg text-center @error('code') is-invalid @enderror" 
                                               id="code" name="code" maxlength="6" placeholder="000000" required>
                                        @error('code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">
                                            Enter the 6-digit code from your authenticator app
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="d-block mb-2">Manual Setup Code</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control bg-light" 
                                                   value="{{ $user->two_factor_secret }}" readonly>
                                            <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard('{{ $user->two_factor_secret }}')">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                        <div class="form-text">
                                            Can't scan the QR code? Use this secret key instead.
                                        </div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-check-circle me-1"></i> Verify & Enable
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showRecoveryCodes() {
        const codesDiv = document.getElementById('recoveryCodes');
        
        if (codesDiv.style.display === 'none') {
            // Load codes via AJAX
            fetch('{{ route("admin.profile.recovery-codes") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.codes && data.codes.length > 0) {
                        let html = '<h6 class="mb-3">Your Recovery Codes:</h6><div class="row">';
                        data.codes.forEach((code, index) => {
                            html += `<div class="col-md-6 mb-2">
                                        <code class="bg-white p-2 d-block rounded border">${code}</code>
                                     </div>`;
                        });
                        html += '</div>';
                        codesDiv.innerHTML = html;
                        codesDiv.style.display = 'block';
                    }
                });
        } else {
            codesDiv.style.display = 'none';
        }
    }
    
    function regenerateRecoveryCodes() {
        if (confirm('Are you sure you want to regenerate recovery codes? Old codes will no longer work.')) {
            fetch('{{ route("admin.profile.recovery-codes.regenerate") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).then(() => {
                window.location.reload();
            });
        }
    }
    
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Secret key copied to clipboard!');
        });
    }
</script>
@endpush
@endsection