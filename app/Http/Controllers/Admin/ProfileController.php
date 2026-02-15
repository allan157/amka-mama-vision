<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Jenssegers\Agent\Agent;
use Illuminate\Support\Facades\DB; // ADD THIS

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user()->load([
    'roles', 
    'loginHistories' => function ($query) {
        $query->latest()->limit(10);
    }
]);

        $stats = [
            'total_logins' => LoginHistory::where('user_id', $user->id)->count(),
            'last_login' => $user->last_login_at,
            'last_ip' => $user->last_login_ip,
            'account_age' => $user->created_at->diffForHumans(),
            'devices' => $this->getDeviceStats($user->id),
        ];

        return view('admin.profile.index', compact('user', 'stats'));
    }

    /**
     * Update the user's profile information.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone_number' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'timezone' => 'nullable|string|max:50',
            'language' => 'nullable|string|max:10',
        ]);

        $user->update($validated);

        // COMMENT OUT OR REMOVE activity() calls if you don't have the package installed
        // If you want to keep activity logs, install: composer require spatie/laravel-activitylog

        return redirect()->route('admin.profile.index')
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * Update the user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function password(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'confirmed', Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised()],
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('admin.profile.index')
            ->with('success', 'Password changed successfully.');
    }

    /**
     * Update the user's profile photo.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        // Delete old photo if exists
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        // Store new photo
        $path = $request->file('photo')->store('profile-photos', 'public');
        
        $user->update([
            'profile_photo' => $path
        ]);

        return redirect()->route('admin.profile.index')
            ->with('success', 'Profile photo updated successfully.');
    }

    /**
     * Remove the user's profile photo.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removePhoto(Request $request)
    {
        $user = Auth::user();

        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
            $user->update(['profile_photo' => null]);
        }

        return redirect()->route('admin.profile.index')
            ->with('success', 'Profile photo removed successfully.');
    }

    /**
     * Display login history.
     *
     * @return \Illuminate\View\View
     */
    public function loginHistory()
    {
        $user = Auth::user();
        $loginHistories = LoginHistory::where('user_id', $user->id)
            ->latest()
            ->paginate(20);

        return view('admin.profile.login-history', compact('loginHistories'));
    }

    /**
     * Revoke a specific session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function revokeSession(Request $request)
    {
        $request->validate([
            'session_id' => 'required|string'
        ]);

        $user = Auth::user();
        
        // Don't allow revoking current session
        if ($request->session_id === session()->getId()) {
            return back()->with('error', 'Cannot revoke current session.');
        }

        // Delete session from database
        DB::table('sessions')
            ->where('id', $request->session_id)
            ->where('user_id', $user->id)
            ->delete();

        return back()->with('success', 'Session revoked successfully.');
    }

    /**
     * Revoke all other sessions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function revokeAllSessions(Request $request)
    {
        $user = Auth::user();
        
        // Delete all sessions except current
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', session()->getId())
            ->delete();

        return back()->with('success', 'All other sessions revoked successfully.');
    }

    /**
     * Enable two-factor authentication.
     *
     * @return \Illuminate\View\View
     */
    public function twoFactor()
    {
        $user = Auth::user();
        
        // COMMENT OUT 2FA CODE until you install the package
        // To use 2FA, run: composer require pragmarx/google2fa-laravel
        
        return view('admin.profile.two-factor', compact('user'));
    }

    /**
     * Enable two-factor authentication.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function enableTwoFactor(Request $request)
    {
        return redirect()->route('admin.profile.index')
            ->with('info', 'Two-factor authentication is coming soon.');
    }

    /**
     * Disable two-factor authentication.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function disableTwoFactor(Request $request)
    {
        return redirect()->route('admin.profile.index')
            ->with('info', 'Two-factor authentication is coming soon.');
    }

    /**
     * Show recovery codes.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function showRecoveryCodes()
    {
        return response()->json(['codes' => []]);
    }

    /**
     * Regenerate recovery codes.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function regenerateRecoveryCodes()
    {
        return back()->with('info', 'Recovery codes are coming soon.');
    }

    /**
     * Export user data.
     *
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function exportData()
    {
        $user = Auth::user()->load('roles', 'loginHistories');

        $data = [
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone_number,
                'created_at' => $user->created_at->toISOString(),
                'last_login' => $user->last_login_at?->toISOString(),
            ],
            'roles' => $user->roles->pluck('name'),
            'login_history' => $user->loginHistories->map(function ($history) {
                return [
                    'ip' => $history->ip_address,
                    'device' => $history->device_type,
                    'browser' => $history->browser,
                    'platform' => $history->platform,
                    'login_at' => $history->login_at?->toISOString(),
                    'logout_at' => $history->logout_at?->toISOString(),
                ];
            }),
        ];

        $filename = 'profile-export-' . now()->format('Y-m-d') . '.json';

        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT);
        }, $filename);
    }

    /**
     * Get device statistics.
     *
     * @param  int  $userId
     * @return array
     */
    private function getDeviceStats($userId)
    {
        $devices = LoginHistory::where('user_id', $userId)
            ->select('device_type', DB::raw('count(*) as total'))
            ->groupBy('device_type')
            ->pluck('total', 'device_type')
            ->toArray();

        $browsers = LoginHistory::where('user_id', $userId)
            ->select('browser', DB::raw('count(*) as total'))
            ->groupBy('browser')
            ->pluck('total', 'browser')
            ->toArray();

        return [
            'devices' => $devices,
            'browsers' => $browsers,
        ];
    }
}