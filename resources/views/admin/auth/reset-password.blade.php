<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Amka Mama Vision') }} - Reset Password</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        
        .reset-container {
            max-width: 440px;
            width: 100%;
        }
        
        .reset-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 20px 35px -8px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .reset-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
        }
        
        .reset-header::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 0;
            right: 0;
            height: 40px;
            background: white;
            border-radius: 50% 50% 0 0;
        }
        
        .icon-circle {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);
        }
        
        .icon-circle i {
            font-size: 2.5rem;
            color: #667eea;
        }
        
        .reset-header h1 {
            color: white;
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }
        
        .reset-header p {
            color: rgba(255,255,255,0.9);
            font-size: 0.875rem;
            margin-bottom: 0;
            position: relative;
            z-index: 1;
        }
        
        .reset-body {
            padding: 2.5rem 2rem 2rem;
        }
        
        .form-floating {
            margin-bottom: 1rem;
        }
        
        .form-floating > .form-control {
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            padding: 1rem 0.75rem;
            height: auto;
            font-size: 0.95rem;
        }
        
        .form-floating > .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102,126,234,0.1);
        }
        
        .btn-reset {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 0.875rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            width: 100%;
            margin-top: 1.5rem;
            transition: all 0.3s;
        }
        
        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(102,126,234,0.4);
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }
        
        .password-strength {
            margin-top: 0.5rem;
            padding: 0.5rem;
            background: #f8fafc;
            border-radius: 8px;
            font-size: 0.75rem;
        }
        
        .strength-bar {
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            margin-top: 0.5rem;
            overflow: hidden;
        }
        
        .strength-fill {
            height: 100%;
            width: 0;
            transition: all 0.3s;
        }
        
        .footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #64748b;
            font-size: 0.813rem;
        }
        
        .footer a {
            color: #475569;
            text-decoration: none;
            font-weight: 500;
        }
        
        .footer a:hover {
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-card">
            <div class="reset-header">
                <div class="icon-circle">
                    <i class="fas fa-lock"></i>
                </div>
                <h1>Reset Password</h1>
                <p>Enter your new password</p>
            </div>
            
            <div class="reset-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ $errors->first() }}
                    </div>
                @endif
                
                <form method="POST" action="{{ route('admin.password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    
                    <div class="form-floating mb-3">
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               name="email" 
                               value="{{ $email ?? old('email') }}"
                               placeholder="name@example.com"
                               readonly
                               required>
                        <label for="email"><i class="fas fa-envelope me-2"></i>Email Address</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               placeholder="New Password"
                               required>
                        <label for="password"><i class="fas fa-lock me-2"></i>New Password</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="password" 
                               class="form-control" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               placeholder="Confirm Password"
                               required>
                        <label for="password_confirmation"><i class="fas fa-check-circle me-2"></i>Confirm Password</label>
                    </div>
                    
                    <div class="password-strength" id="passwordStrength" style="display: none;">
                        <span class="text-muted">Password strength:</span>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                        <span id="strengthText" class="text-muted mt-1 d-block">Enter password to check strength</span>
                    </div>
                    
                    <button type="submit" class="btn-reset">
                        <i class="fas fa-save me-2"></i>
                        Reset Password
                    </button>
                    
                    <div class="footer">
                        <p class="mb-0">
                            <a href="{{ route('admin.login') }}">
                                <i class="fas fa-arrow-left me-1"></i>
                                Back to Login
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        const passwordInput = document.getElementById('password');
        const strengthDiv = document.getElementById('passwordStrength');
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            
            if (password.length === 0) {
                strengthDiv.style.display = 'none';
                return;
            }
            
            strengthDiv.style.display = 'block';
            
            // Calculate strength
            let strength = 0;
            
            // Length
            if (password.length >= 8) strength += 25;
            else if (password.length >= 6) strength += 15;
            else strength += 5;
            
            // Uppercase
            if (/[A-Z]/.test(password)) strength += 25;
            
            // Lowercase
            if (/[a-z]/.test(password)) strength += 25;
            
            // Numbers
            if (/\d/.test(password)) strength += 25;
            
            // Special characters
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 25;
            
            // Cap at 100
            strength = Math.min(strength, 100);
            
            // Update UI
            strengthFill.style.width = strength + '%';
            
            if (strength < 30) {
                strengthFill.style.background = '#ef4444';
                strengthText.textContent = 'Weak';
            } else if (strength < 60) {
                strengthFill.style.background = '#f59e0b';
                strengthText.textContent = 'Medium';
            } else if (strength < 80) {
                strengthFill.style.background = '#3b82f6';
                strengthText.textContent = 'Strong';
            } else {
                strengthFill.style.background = '#10b981';
                strengthText.textContent = 'Very Strong';
            }
        });
    </script>
</body>
</html>