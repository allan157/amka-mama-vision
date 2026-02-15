<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Activity;
use App\Models\Contribution;
use App\Models\User;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = $this->getDashboardStats();
        $recentMembers = $this->getRecentMembers();
        $recentPayments = $this->getRecentPayments();
        $upcomingActivities = $this->getUpcomingActivities();
        $recentActivities = $this->getRecentActivities();
        $chartData = $this->getMemberGrowthData();
        $paymentChartData = $this->getPaymentChartData();
        
        return view('admin.dashboard.index', compact(
            'stats',
            'recentMembers',
            'recentPayments',
            'upcomingActivities',
            'recentActivities',
            'chartData',
            'paymentChartData'
        ));
    }

    /**
     * Get dashboard statistics.
     */
    private function getDashboardStats()
    {
        // Check if tables exist before querying
        $membersTableExists = Schema::hasTable('members');
        $paymentsTableExists = Schema::hasTable('payments');
        $activitiesTableExists = Schema::hasTable('activities');
        $usersTableExists = Schema::hasTable('users');
        $contributionsTableExists = Schema::hasTable('contributions');

        $stats = [
            'total_members' => 0,
            'active_members' => 0,
            'pending_members' => 0,
            'suspended_members' => 0,
            'total_payments' => 0,
            'total_revenue' => 0,
            'pending_payments' => 0,
            'collection_rate' => 0,
            'upcoming_activities' => 0,
            'active_users' => 0,
            'new_members_today' => 0,
            'new_members_week' => 0,
            'new_members_month' => 0,
        ];

        if ($membersTableExists) {
            $stats['total_members'] = Member::count();
            $stats['active_members'] = Member::where('status', 'active')->count();
            $stats['pending_members'] = Member::where('status', 'pending')->count();
            $stats['suspended_members'] = Member::where('status', 'suspended')->count();
            
            // Check if column exists before using in order by
            if (Schema::hasColumn('members', 'created_at')) {
                $stats['new_members_today'] = Member::whereDate('created_at', Carbon::today())->count();
                $stats['new_members_week'] = Member::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
                $stats['new_members_month'] = Member::whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count();
            }
        }

        if ($paymentsTableExists) {
            $stats['total_payments'] = Payment::count();
            $stats['pending_payments'] = Payment::where('status', 'pending')->count();
            $stats['total_revenue'] = Payment::where('status', 'completed')->sum('amount');
        }

        // Calculate collection rate separately since it uses contributions table
        if ($stats['active_members'] > 0 && $contributionsTableExists) {
            try {
                $paidMembers = Contribution::whereMonth('payment_date', Carbon::now()->month)
                    ->whereYear('payment_date', Carbon::now()->year)
                    ->where('status', 'paid')
                    ->distinct('member_id')
                    ->count('member_id');
                $stats['collection_rate'] = round(($paidMembers / $stats['active_members']) * 100, 1);
            } catch (\Exception $e) {
                $stats['collection_rate'] = 0;
            }
        }

        if ($activitiesTableExists) {
            // FIXED: Using 'date' column instead of 'start_date'
            if (Schema::hasColumn('activities', 'date')) {
                $stats['upcoming_activities'] = Activity::where('date', '>', Carbon::now())
                    ->where('status', 'published')
                    ->count();
            }
        }

        if ($usersTableExists) {
            if (Schema::hasColumn('users', 'status')) {
                $stats['active_users'] = User::where('status', 'active')->count();
            } elseif (Schema::hasColumn('users', 'is_active')) {
                $stats['active_users'] = User::where('is_active', true)->count();
            } else {
                $stats['active_users'] = User::count();
            }
        }

        return $stats;
    }

    /**
     * Get recent members.
     */
    private function getRecentMembers()
    {
        if (!Schema::hasTable('members')) {
            return collect();
        }

        $query = Member::query();

        // Only load relationships if they exist
        if (Schema::hasColumn('members', 'approved_by')) {
            $query->with('approvedBy');
        }

        // Check which columns exist for ordering
        if (Schema::hasColumn('members', 'created_at')) {
            return $query->latest()->limit(5)->get();
        }
        
        return $query->limit(5)->get();
    }

    /**
     * Get recent payments.
     */
    private function getRecentPayments()
    {
        if (!Schema::hasTable('payments')) {
            return collect();
        }

        $query = Payment::with('member');

        // Only load processedBy if column exists
        if (Schema::hasColumn('payments', 'verified_by')) {
            $query->with('processedBy');
        }

        return $query->latest()->limit(5)->get();
    }

    /**
     * Get upcoming activities.
     * FIXED: Changed from start_date to date column
     */
    private function getUpcomingActivities()
    {
        if (!Schema::hasTable('activities')) {
            return collect();
        }

        $query = Activity::query();

        // Only load relationships if tables exist
        if (Schema::hasTable('event_categories') && Schema::hasColumn('activities', 'category_id')) {
            $query->with('category');
        }

        // Check if speakers column exists and is JSON
        if (Schema::hasColumn('activities', 'speakers')) {
            // Don't eager load speakers as it's a JSON column, not a relationship
        }

        // FIXED: Using 'date' column instead of 'start_date'
        return $query->where('date', '>', Carbon::now())
            ->where('status', 'published')
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->limit(5)
            ->get();
    }

    /**
     * Get recent activities (system logs).
     */
    private function getRecentActivities()
    {
        $activities = collect();

        try {
            // Get recent member approvals/rejections
            if (Schema::hasTable('members')) {
                $memberActivities = $this->getMemberActivities();
                $activities = $activities->merge($memberActivities);
            }

            // Get recent payments
            if (Schema::hasTable('payments')) {
                $paymentActivities = $this->getPaymentActivities();
                $activities = $activities->merge($paymentActivities);
            }

            // Get recent user logins
            if (Schema::hasTable('login_histories')) {
                $loginActivities = $this->getLoginActivities();
                $activities = $activities->merge($loginActivities);
            }

            // Get recent activities (from activities table)
            if (Schema::hasTable('activities')) {
                $activityActivities = $this->getActivityActivities();
                $activities = $activities->merge($activityActivities);
            }

            // Sort by date and take latest 10
            $activities = $activities->sortByDesc(function ($item) {
                return $item['time'] ?? $item['created_at'] ?? Carbon::now();
            })->take(10)->values();

        } catch (\Exception $e) {
            // Log error but don't break dashboard
            logger()->error('Error fetching recent activities: ' . $e->getMessage());
        }

        return $activities;
    }

    /**
     * Get member related activities.
     */
    private function getMemberActivities()
    {
        $activities = collect();

        // New members
        if (Schema::hasColumn('members', 'created_at')) {
            $newMembers = Member::whereDate('created_at', '>=', Carbon::now()->subDays(7))
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            foreach ($newMembers as $member) {
                $activities->push([
                    'id' => 'member_new_' . $member->id,
                    'type' => 'member_registered',
                    'icon' => 'user-plus',
                    'color' => 'success',
                    'title' => 'New Member Registered',
                    'description' => ($member->first_name ?? '') . ' ' . ($member->last_name ?? '') . 
                        ' (' . ($member->membership_number ?? 'N/A') . ')',
                    'time' => $member->created_at,
                    'user' => ($member->first_name ?? '') . ' ' . ($member->last_name ?? ''),
                    'link' => route('admin.members.show', $member->id)
                ]);
            }
        }

        // Approved members - check if column exists
        if (Schema::hasColumn('members', 'approved_at') && Schema::hasColumn('members', 'approved_by')) {
            $approvedMembers = Member::with('approvedBy')
                ->whereNotNull('approved_by')
                ->whereNotNull('approved_at')
                ->orderBy('approved_at', 'desc')
                ->limit(5)
                ->get();

            foreach ($approvedMembers as $member) {
                $activities->push([
                    'id' => 'member_approved_' . $member->id,
                    'type' => 'member_approved',
                    'icon' => 'check-circle',
                    'color' => 'primary',
                    'title' => 'Member Approved',
                    'description' => ($member->first_name ?? '') . ' ' . ($member->last_name ?? '') . ' was approved',
                    'time' => $member->approved_at,
                    'user' => $member->approvedBy->name ?? 'System',
                    'link' => route('admin.members.show', $member->id)
                ]);
            }
        }

        return $activities;
    }

    /**
     * Get payment related activities.
     */
    private function getPaymentActivities()
    {
        $activities = collect();

        $query = Payment::with('member');

        // Only load processedBy if column exists
        if (Schema::hasColumn('payments', 'verified_by')) {
            $query->with('processedBy');
        }

        $recentPayments = $query->whereDate('created_at', '>=', Carbon::now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentPayments as $payment) {
            $activities->push([
                'id' => 'payment_' . $payment->id,
                'type' => 'payment_received',
                'icon' => 'money-bill-wave',
                'color' => 'info',
                'title' => 'Payment ' . ucfirst($payment->status ?? 'received'),
                'description' => ($payment->member->first_name ?? '') . ' ' . ($payment->member->last_name ?? '') . 
                    ' - ' . number_format($payment->amount ?? 0, 2) . 
                    ' (' . ($payment->type ?? $payment->payment_type ?? 'payment') . ')',
                'time' => $payment->created_at,
                'user' => $payment->processedBy->name ?? 'System',
                'link' => route('admin.payments.show', $payment->id)
            ]);
        }

        return $activities;
    }

    /**
     * Get login activities.
     */
    private function getLoginActivities()
    {
        $activities = collect();

        $recentLogins = LoginHistory::with('user')
            ->whereDate('login_at', '>=', Carbon::now()->subDays(7))
            ->orderBy('login_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentLogins as $login) {
            $activities->push([
                'id' => 'login_' . $login->id,
                'type' => 'user_login',
                'icon' => 'sign-in-alt',
                'color' => 'secondary',
                'title' => 'User Login',
                'description' => ($login->user->name ?? 'Unknown') . ' logged in',
                'time' => $login->login_at,
                'user' => $login->user->name ?? 'Unknown',
                'link' => '#',
                'details' => ($login->device_type ?? $login->device ?? 'Unknown') . ' · ' . 
                           ($login->browser ?? 'Unknown')
            ]);
        }

        return $activities;
    }

    /**
     * Get activity related activities (from activities table).
     * FIXED: New method to show created activities
     */
    private function getActivityActivities()
    {
        $activities = collect();

        if (Schema::hasColumn('activities', 'created_at') && Schema::hasColumn('activities', 'title')) {
            $recentActivities = Activity::with('organizedBy')
                ->whereDate('created_at', '>=', Carbon::now()->subDays(7))
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            foreach ($recentActivities as $activity) {
                $activities->push([
                    'id' => 'activity_created_' . $activity->id,
                    'type' => 'activity_created',
                    'icon' => 'calendar-plus',
                    'color' => 'warning',
                    'title' => 'New Activity Created',
                    'description' => $activity->title . ' (' . $activity->date->format('M d, Y') . ')',
                    'time' => $activity->created_at,
                    'user' => $activity->organizedBy->name ?? 'System',
                    'link' => route('admin.activities.show', $activity->id)
                ]);
            }
        }

        return $activities;
    }

    /**
     * Get member growth chart data.
     */
    private function getMemberGrowthData()
    {
        $labels = [];
        $data = [];

        if (!Schema::hasTable('members') || !Schema::hasColumn('members', 'created_at')) {
            return [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'data' => [0, 0, 0, 0, 0, 0]
            ];
        }

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labels[] = $date->format('M Y');
            
            $count = Member::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            
            $data[] = $count;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    /**
     * Get payment chart data.
     */
    private function getPaymentChartData()
    {
        $labels = [];
        $completedData = [];
        $pendingData = [];

        if (!Schema::hasTable('payments')) {
            return [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'completed' => [0, 0, 0, 0, 0, 0],
                'pending' => [0, 0, 0, 0, 0, 0]
            ];
        }

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labels[] = $date->format('M Y');
            
            $completed = Payment::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('status', 'completed')
                ->sum('amount');
            
            $pending = Payment::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('status', 'pending')
                ->sum('amount');
            
            $completedData[] = (float) $completed;
            $pendingData[] = (float) $pending;
        }

        return [
            'labels' => $labels,
            'completed' => $completedData,
            'pending' => $pendingData
        ];
    }

    /**
     * Get member distribution by type.
     */
    public function getMemberDistribution()
    {
        if (!Schema::hasTable('members')) {
            return response()->json([]);
        }

        if (Schema::hasColumn('members', 'membership_type')) {
            $distribution = Member::select('membership_type', DB::raw('count(*) as total'))
                ->groupBy('membership_type')
                ->get();
        } else {
            $distribution = collect();
        }

        return response()->json($distribution);
    }

    /**
     * Get collection rate for AJAX calls.
     */
    public function getCollectionRate()
    {
        $rate = 0;
        
        if (Schema::hasTable('members') && Schema::hasTable('contributions')) {
            $activeMembers = Member::where('status', 'active')->count();
            
            if ($activeMembers > 0) {
                $paidMembers = Contribution::whereMonth('payment_date', Carbon::now()->month)
                    ->whereYear('payment_date', Carbon::now()->year)
                    ->where('status', 'paid')
                    ->distinct('member_id')
                    ->count('member_id');
                
                $rate = $activeMembers > 0 ? round(($paidMembers / $activeMembers) * 100, 1) : 0;
            }
        }
        
        return response()->json(['rate' => $rate]);
    }
    // Add this method to your DashboardController.php

/**
 * Get contribution statistics for dashboard.
 */
private function getContributionStats()
{
    $currentMonth = now()->month;
    $currentYear = now()->year;
    
    // Monthly collection
    $monthlyCollection = Contribution::where('status', 'paid')
        ->where('month', $currentMonth)
        ->where('year', $currentYear)
        ->sum('amount');
    
    // Pending amount
    $pendingAmount = Contribution::whereIn('status', ['pending', 'overdue'])
        ->sum('amount');
    
    // Collection rate
    $totalAmount = Contribution::sum('amount');
    $collectedAmount = Contribution::where('status', 'paid')->sum('amount');
    $collectionRate = $totalAmount > 0 ? round(($collectedAmount / $totalAmount) * 100, 2) : 0;
    
    // Overdue count
    $overdueCount = Contribution::where('status', 'overdue')->count();
    
    // Monthly trend for chart
    $months = [];
    $collected = [];
    $target = [];
    
    for ($i = 5; $i >= 0; $i--) {
        $date = now()->subMonths($i);
        $month = $date->month;
        $year = $date->year;
        
        $months[] = $date->format('M Y');
        $collected[] = Contribution::where('status', 'paid')
            ->where('month', $month)
            ->where('year', $year)
            ->sum('amount');
        $target[] = Contribution::where('month', $month)
            ->where('year', $year)
            ->sum('amount');
    }
    
    return [
        'monthly_collection' => $monthlyCollection,
        'pending_amount' => $pendingAmount,
        'collection_rate' => $collectionRate,
        'overdue_count' => $overdueCount,
        'chart_data' => [
            'labels' => $months,
            'collected' => $collected,
            'target' => $target,
        ],
    ];
}
}