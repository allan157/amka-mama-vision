<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ContributionController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\SMSController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ProgrammesController;
use App\Http\Controllers\Frontend\ImpactController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\RegistrationController;

// ============= PUBLIC FRONTEND ROUTES (NO AUTH REQUIRED) =============
// These must be OUTSIDE any admin middleware groups

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Information pages
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/programmes', [ProgrammesController::class, 'index'])->name('programmes');
Route::get('/impact', [ImpactController::class, 'index'])->name('impact');
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact');
Route::post('/contact/submit', [ContactController::class, 'submitForm'])->name('contact.submit');

// MEMBERSHIP REGISTRATION ROUTES (Public)
// Using '/register' path instead of '/membership/register' to match your controllers
Route::prefix('register')->name('registration.')->group(function () {
    Route::get('/', [RegistrationController::class, 'create'])->name('create');
    Route::post('/', [RegistrationController::class, 'store'])->name('store');
    Route::get('/success/{member}', [RegistrationController::class, 'success'])->name('success');
    Route::get('/verify/{member}', [RegistrationController::class, 'verify'])->name('verify');
    Route::post('/verify/{member}', [RegistrationController::class, 'sendVerification'])->name('send-verification');
});

// Alternative: If you prefer the '/membership/register' pattern, use this instead:
// Route::prefix('membership')->name('membership.')->group(function () {
//     Route::get('/register', [RegistrationController::class, 'create'])->name('register');
//     Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
//     Route::get('/success/{member}', [RegistrationController::class, 'success'])->name('success');
//     Route::get('/verify/{token}', [RegistrationController::class, 'verify'])->name('verify');
//     Route::get('/payment/{member}', [RegistrationController::class, 'payment'])->name('payment');
//     Route::post('/payment/{member}', [RegistrationController::class, 'processPayment'])->name('payment.process');
//     Route::get('/payment-confirmation/{member}', [RegistrationController::class, 'paymentConfirmation'])->name('payment.confirmation');
// });

// ============= ROOT LOGOUT ROUTE =============
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============= ADMIN AUTH ROUTES =============
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Guest routes (not logged in)
    Route::middleware(['guest'])->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
        Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
        Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
        Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
        Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    });
    
    // Admin logout route (POST only)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ============= PROTECTED ADMIN ROUTES (Require Authentication) =============
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // ============= PROFILE MODULE =============
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'password'])->name('password');
        Route::post('/photo', [ProfileController::class, 'updatePhoto'])->name('photo');
        Route::delete('/photo', [ProfileController::class, 'removePhoto'])->name('photo-remove');
        Route::get('/login-history', [ProfileController::class, 'loginHistory'])->name('login-history');
        Route::delete('/sessions', [ProfileController::class, 'revokeSession'])->name('sessions.revoke');
        Route::delete('/sessions/all', [ProfileController::class, 'revokeAllSessions'])->name('sessions.revoke-all');
        Route::get('/export', [ProfileController::class, 'exportData'])->name('export');
        
        // Two Factor Authentication
        Route::get('/two-factor', [ProfileController::class, 'twoFactor'])->name('two-factor');
        Route::post('/two-factor/enable', [ProfileController::class, 'enableTwoFactor'])->name('two-factor.enable');
        Route::delete('/two-factor/disable', [ProfileController::class, 'disableTwoFactor'])->name('two-factor.disable');
        Route::get('/recovery-codes', [ProfileController::class, 'showRecoveryCodes'])->name('recovery-codes');
        Route::post('/recovery-codes/regenerate', [ProfileController::class, 'regenerateRecoveryCodes'])->name('recovery-codes.regenerate');
    });
    
    // ============= MEMBERS MODULE =============
    Route::resource('members', MemberController::class);
    Route::post('members/{member}/approve', [MemberController::class, 'verifyPayment'])->name('members.approve');
    Route::post('members/{member}/reject', [MemberController::class, 'reject'])->name('members.reject');
    Route::post('members/{member}/suspend', [MemberController::class, 'suspend'])->name('members.suspend');
    Route::post('members/{member}/activate', [MemberController::class, 'activate'])->name('members.activate');
    Route::get('members/export/{format}', [MemberController::class, 'export'])->name('members.export');
    Route::get('members/search', [MemberController::class, 'search'])->name('members.search');
    Route::post('members/bulk', [MemberController::class, 'bulkAction'])->name('members.bulk');
    Route::get('members/{member}/id-card', [MemberController::class, 'generateIdCard'])->name('members.id-card');
    Route::post('members/{member}/contributions', [MemberController::class, 'addContribution'])->name('members.contributions');
    Route::post('members/{member}/payments', [PaymentController::class, 'store'])->name('members.payments');
    Route::post('members/{member}/message', [SMSController::class, 'send'])->name('members.message');
    
    // ============= PAYMENTS MODULE =============
    Route::resource('payments', PaymentController::class)->only(['index', 'show']);
    Route::post('payments/record', [PaymentController::class, 'storeManual'])->name('payments.manual');
    Route::post('payments/{payment}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
    Route::post('payments/{payment}/fail', [PaymentController::class, 'fail'])->name('payments.fail');
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'generateReceipt'])->name('payments.receipt');
    Route::get('payments/export', [PaymentController::class, 'export'])->name('payments.export');
    
    // ============= CONTRIBUTIONS MODULE =============
    Route::resource('contributions', ContributionController::class);
    
    Route::prefix('contributions')->name('contributions.')->group(function () {
        Route::get('bulk/create', [ContributionController::class, 'bulkCreate'])->name('bulk.create');
        Route::post('bulk/store', [ContributionController::class, 'bulkStore'])->name('bulk.store');
        Route::post('{contribution}/mark-paid', [ContributionController::class, 'markAsPaid'])->name('mark-paid');
        Route::post('{contribution}/mark-waived', [ContributionController::class, 'markAsWaived'])->name('mark-waived');
        Route::get('export/csv', [ContributionController::class, 'exportCsv'])->name('export.csv');
        Route::get('export/pdf', [ContributionController::class, 'exportPdf'])->name('export.pdf');
        Route::get('member/{member}/contributions', [ContributionController::class, 'memberContributions'])->name('member.contributions');
        Route::get('statistics', [ContributionController::class, 'getStatistics'])->name('statistics');
    });
    
    // ============= ACTIVITIES MODULE =============
    Route::resource('activities', ActivityController::class);
    Route::get('activities/{id}/details', [ActivityController::class, 'eventDetails'])->name('activities.details');
    Route::post('activities/{activity}/publish', [ActivityController::class, 'publish'])->name('activities.publish');
    Route::post('activities/{activity}/cancel', [ActivityController::class, 'cancel'])->name('activities.cancel');
    Route::post('activities/{activity}/attendance', [ActivityController::class, 'markAttendance'])->name('activities.attendance');
    
    // ============= ATTENDANCE MODULE =============
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/activity/{activity}', [AttendanceController::class, 'activityAttendance'])->name('activity');
        Route::post('/activity/{activity}/mark', [AttendanceController::class, 'markAttendance'])->name('mark');
        Route::post('/activity/{activity}/bulk', [AttendanceController::class, 'bulkMark'])->name('bulk');
        Route::post('/activity/{activity}/check-in', [AttendanceController::class, 'checkIn'])->name('check-in');
        Route::put('/{attendance}/check-out', [AttendanceController::class, 'checkOut'])->name('check-out');
        Route::get('/member/{member}', [AttendanceController::class, 'memberHistory'])->name('member');
        Route::get('/export', [AttendanceController::class, 'export'])->name('export');
        Route::get('/stats', [AttendanceController::class, 'getStats'])->name('stats');
        Route::get('/today', [AttendanceController::class, 'getTodayAttendance'])->name('today');
        Route::get('/{attendance}/edit', [AttendanceController::class, 'edit'])->name('edit');
        Route::put('/{attendance}', [AttendanceController::class, 'update'])->name('update');
        Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])->name('destroy');
    });
    
    // ============= SMS MODULE =============
    Route::get('/sms', [SMSController::class, 'index'])->name('sms.index');
    Route::post('/sms/send', [SMSController::class, 'send'])->name('sms.send');
    Route::get('/sms/logs', [SMSController::class, 'logs'])->name('sms.logs');
    
    // ============= REPORTS MODULE =============
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('/member-growth', [ReportsController::class, 'memberGrowth'])->name('member-growth');
        Route::get('/financial', [ReportsController::class, 'financial'])->name('financial');
        Route::get('/demographics', [ReportsController::class, 'demographics'])->name('demographics');
        Route::get('/contributions', [ReportsController::class, 'contributions'])->name('contributions');
        Route::get('/activities', [ReportsController::class, 'activities'])->name('activities');
        Route::get('/analytics', [ReportsController::class, 'analytics'])->name('analytics');
        Route::get('/custom', [ReportsController::class, 'custom'])->name('custom');
        Route::post('/custom/generate', [ReportsController::class, 'generateCustom'])->name('custom.generate');
        Route::get('/collection-rate', [ReportsController::class, 'getCollectionRate'])->name('collection-rate');
    });
    
    // ============= SETTINGS MODULE =============
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/organization', [SettingController::class, 'updateOrganization'])->name('settings.organization');
    Route::post('/settings/payment', [SettingController::class, 'updatePayment'])->name('settings.payment');
    Route::post('/settings/sms', [SettingController::class, 'updateSMS'])->name('settings.sms');
    Route::post('/settings/email', [SettingController::class, 'updateEmail'])->name('settings.email');
    Route::post('/settings/system', [SettingController::class, 'updateSystem'])->name('settings.system');
    
    // ============= BACKUPS MODULE =============
    Route::get('/backups', function() {
        return view('admin.placeholder', [
            'title' => 'Backup Management',
            'message' => 'Backup module is coming soon.'
        ]);
    })->name('backups.index');
    
    // ============= ACTIVITY LOGS MODULE =============
    Route::get('/activity-logs', function() {
        return view('admin.placeholder', [
            'title' => 'Activity Logs',
            'message' => 'Activity logs module is coming soon.'
        ]);
    })->name('activity-logs.index');
    
}); // <-- THIS CLOSES THE PROTECTED ADMIN ROUTES GROUP