<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\PasswordReset;
use Jenssegers\Agent\Agent;

class AuthController extends Controller
{
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/admin/dashboard';

    /**
     * Create a new controller instance.
     * Middleware is handled in routes, not here
     */
    public function __construct()
    {
        // No middleware calls here - handled in routes/web.php
    }

    /**
     * ============================================
     * LOGIN METHODS
     * ============================================
     */

    /**
     * Show the admin login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        $settings = app('settings');
        return view('admin.auth.login', compact('settings'));
    }

    /**
     * Handle an admin login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validate login request
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->only('email'));
        }

        // Check login attempts (throttling)
        $key = Str::lower($request->email) . '|' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ])->onlyInput('email');
        }

        // Attempt authentication
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            // Clear login attempts on successful login
            RateLimiter::clear($key);
            
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Check if user account is active
            if (isset($user->status) && $user->status !== 'active') {
                Auth::logout();
                return redirect()->route('admin.login')
                    ->withErrors(['email' => 'Your account is not active. Please contact administrator.'])
                    ->onlyInput('email');
            }

            if (isset($user->is_active) && !$user->is_active) {
                Auth::logout();
                return redirect()->route('admin.login')
                    ->withErrors(['email' => 'Your account is inactive. Please contact administrator.'])
                    ->onlyInput('email');
            }

            // Log login history
            $this->logLoginHistory($user, $request);

            // Update last login timestamp
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            // Redirect to intended page or dashboard
            $redirectTo = session()->pull('url.intended', route('admin.dashboard'));
            
            return redirect($redirectTo)
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        // Increment login attempts on failure
        RateLimiter::hit($key, 60);

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
    }

    /**
     * Log the admin user out.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        
        // Update logout time in login history
        if ($user) {
            LoginHistory::where('user_id', $user->id)
                ->whereNull('logout_at')
                ->latest()
                ->first()
                ?->update(['logout_at' => now()]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'You have been successfully logged out.');
    }

    /**
     * ============================================
     * PASSWORD RESET METHODS
     * ============================================
     */

    /**
     * Show the forgot password form.
     *
     * @return \Illuminate\View\View
     */
    public function showForgotForm()
    {
        return view('admin.auth.passwords.email');
    }

    /**
     * Send a reset link to the given email.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetLink(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        // Send password reset link
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * Show the password reset form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string|null  $token
     * @return \Illuminate\View\View
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('admin.auth.passwords.reset')->with([
            'token' => $token,
            'email' => $request->email
        ]);
    }

    /**
     * Reset the user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        // Reset the password
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('admin.login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    /**
     * ============================================
     * REGISTRATION METHODS
     * ============================================
     */

    /**
     * Show the registration form (if enabled).
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showRegistrationForm()
    {
        $settings = app('settings');
        
        if (!($settings['enable_registration'] ?? true)) {
            return redirect()->route('admin.login')
                ->with('error', 'New registration is currently disabled.');
        }

        return view('admin.auth.register');
    }

    /**
     * Handle a registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        $settings = app('settings');
        
        // Check if registration is enabled
        if (!($settings['enable_registration'] ?? true)) {
            return redirect()->route('admin.login')
                ->with('error', 'New registration is currently disabled.');
        }

        // Validate registration request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone_number' => 'nullable|string|max:20|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        // Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'status' => $settings['auto_approve_members'] ?? false ? 'active' : 'pending',
            'is_active' => $settings['auto_approve_members'] ?? false,
            'email_verified_at' => $settings['auto_approve_members'] ?? false ? now() : null,
        ]);

        // Assign default role (Staff or Viewer based on settings)
        $defaultRole = Role::where('name', 'Staff')->first() ?? Role::where('name', 'Viewer')->first();
        if ($defaultRole) {
            $user->roles()->attach($defaultRole->id);
        }

        // Fire registered event
        event(new Registered($user));

        // Auto-login if auto-approve is enabled
        if ($settings['auto_approve_members'] ?? false) {
            Auth::login($user);
            
            // Log login history
            $this->logLoginHistory($user, $request);
            
            // Update last login
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip()
            ]);
            
            return redirect()->route('admin.dashboard')
                ->with('success', 'Registration successful! Welcome aboard!');
        }

        // Manual approval required
        return redirect()->route('admin.login')
            ->with('success', 'Registration successful! Your account is pending approval. You will receive an email once approved.');
    }

    /**
     * ============================================
     * EMAIL VERIFICATION METHODS
     * ============================================
     */

    /**
     * Show email verification notice.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function verificationNotice()
    {
        if (Auth::user()->hasVerifiedEmail()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return view('admin.auth.verify-email');
    }

    /**
     * Resend verification email.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resendVerification(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'A new verification link has been sent to your email address.');
    }

    /**
     * Verify email address.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verifyEmail(Request $request)
    {
        $user = User::find($request->route('id'));

        if (!$user) {
            return redirect()->route('admin.login')
                ->with('error', 'Invalid verification link.');
        }

        if (!hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
            return redirect()->route('admin.login')
                ->with('error', 'Invalid verification link.');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Email already verified.');
        }

        $user->markEmailAsVerified();

        event(new \Illuminate\Auth\Events\Verified($user));

        return redirect()->route('admin.dashboard')
            ->with('success', 'Email verified successfully!');
    }

    /**
     * ============================================
     * HELPER METHODS
     * ============================================
     */

    /**
     * Log login history with device details.
     *
     * @param  \App\Models\User  $user
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function logLoginHistory($user, Request $request)
    {
        try {
            $agent = new Agent();
            $agent->setUserAgent($request->userAgent());

            LoginHistory::create([
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'device_type' => $this->getDeviceType($agent),
                'device' => $this->getDeviceType($agent),
                'browser' => $agent->browser(),
                'browser_version' => $agent->version($agent->browser()),
                'platform' => $agent->platform(),
                'platform_version' => $agent->version($agent->platform()),
                'location' => $this->getLocationFromIp($request->ip()),
                'is_successful' => true,
                'login_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Log error but don't break login flow
            logger()->error('Failed to log login history: ' . $e->getMessage());
        }
    }

    /**
     * Get device type from user agent.
     *
     * @param  \Jenssegers\Agent\Agent  $agent
     * @return string
     */
    protected function getDeviceType($agent): string
    {
        if ($agent->isMobile()) {
            return 'Mobile';
        } elseif ($agent->isTablet()) {
            return 'Tablet';
        } elseif ($agent->isDesktop()) {
            return 'Desktop';
        } elseif ($agent->isRobot()) {
            return 'Robot';
        }
        
        return 'Unknown';
    }

    /**
     * Get location from IP address (simplified).
     *
     * @param  string  $ip
     * @return string|null
     */
    protected function getLocationFromIp($ip): ?string
    {
        // Skip for local IPs
        if (in_array($ip, ['127.0.0.1', '::1', 'localhost'])) {
            return 'Local';
        }

        // You can integrate with a geolocation service here
        // For now, return null
        return null;
    }

    /**
     * Get the post-login redirect path.
     *
     * @return string
     */
    public function redirectPath(): string
    {
        return $this->redirectTo;
    }

    /**
     * Check if user is authenticated and redirect accordingly.
     *
     * @return \Illuminate\Http\RedirectResponse|null
     */
    public function checkAuth()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        
        return redirect()->route('admin.login');
    }
}