<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Contribution;
use App\Models\Activity;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportsController extends Controller
{
    /**
     * Display reports dashboard.
     */
    public function index()
    {
        // Calculate collection rate
        $totalContributions = Contribution::sum('amount');
        $paidContributions = Contribution::where('status', 'paid')->sum('amount');
        $collectionRate = $totalContributions > 0 ? round(($paidContributions / $totalContributions) * 100, 1) : 0;

        return view('admin.reports.index', compact('collectionRate'));
    }

    /**
     * Member Growth Report
     */
    public function memberGrowth(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $year = $request->get('year', now()->year);
        $export = $request->get('export');

        // Get member statistics
        $summary = [
            'total' => Member::count(),
            'active' => Member::where('status', 'active')->count(),
            'pending' => Member::where('status', 'pending')->count(),
            'suspended' => Member::where('status', 'suspended')->count(),
            'inactive' => Member::where('status', 'inactive')->count(),
            'new_this_year' => Member::whereYear('created_at', $year)->count(),
        ];

        // Prepare chart data
        $labels = [];
        $values = [];
        $cumulative = [];
        $runningTotal = 0;

        if ($period == 'monthly') {
            for ($i = 1; $i <= 12; $i++) {
                $labels[] = Carbon::create()->month($i)->format('M');
                $monthCount = Member::whereYear('created_at', $year)
                    ->whereMonth('created_at', $i)
                    ->count();
                $values[] = $monthCount;
                $runningTotal += $monthCount;
                $cumulative[] = $runningTotal;
            }
        } elseif ($period == 'quarterly') {
            for ($q = 1; $q <= 4; $q++) {
                $labels[] = "Q{$q}";
                $startMonth = ($q - 1) * 3 + 1;
                $endMonth = $startMonth + 2;
                $quarterCount = Member::whereYear('created_at', $year)
                    ->whereMonth('created_at', '>=', $startMonth)
                    ->whereMonth('created_at', '<=', $endMonth)
                    ->count();
                $values[] = $quarterCount;
                $runningTotal += $quarterCount;
                $cumulative[] = $runningTotal;
            }
        } elseif ($period == 'weekly') {
            $weeks = Carbon::parse("{$year}-01-01")->weeksInYear();
            for ($w = 1; $w <= $weeks; $w++) {
                $labels[] = "Week {$w}";
                $start = Carbon::parse("{$year}-W{$w}-1")->startOfWeek();
                $end = Carbon::parse("{$year}-W{$w}-7")->endOfWeek();
                $weekCount = Member::whereBetween('created_at', [$start, $end])->count();
                $values[] = $weekCount;
                $runningTotal += $weekCount;
                $cumulative[] = $runningTotal;
            }
        }

        $data = [
            'labels' => $labels,
            'values' => $values,
            'cumulative' => $cumulative,
            'total' => array_sum($values),
            'growth_rate' => $summary['total'] > 0 ? round(($summary['new_this_year'] / $summary['total']) * 100, 1) : 0,
        ];

        // Handle PDF export
        if ($export == 'pdf') {
            $pdf = Pdf::loadView('admin.reports.exports.member-growth-pdf', compact('summary', 'data', 'period', 'year'));
            return $pdf->download("member-growth-report-{$year}.pdf");
        }

        return view('admin.reports.member-growth', compact('summary', 'data', 'period', 'year'));
    }

    /**
     * Financial Report
     */
    public function financial(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $year = $request->get('year', now()->year);
        $type = $request->get('type', 'all');
        $export = $request->get('export');

        // Base query
        $query = Payment::where('status', 'completed');

        if ($type != 'all') {
            $query->where('type', $type);
        }

        // Summary statistics
        $summary = [
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'year_revenue' => (clone $query)->whereYear('created_at', $year)->sum('amount'),
            'month_revenue' => (clone $query)->whereYear('created_at', $year)
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->sum('amount'),
            'registration_fees' => Payment::where('type', 'registration')->where('status', 'completed')->sum('amount'),
            'monthly_contributions' => Payment::where('type', 'monthly')->where('status', 'completed')->sum('amount'),
            'special_contributions' => Payment::whereIn('type', ['special', 'contribution'])->where('status', 'completed')->sum('amount'),
            'average_payment' => Payment::where('status', 'completed')->avg('amount') ?? 0,
        ];

        // Chart data
        $labels = [];
        $values = [];

        if ($period == 'monthly') {
            for ($i = 1; $i <= 12; $i++) {
                $labels[] = Carbon::create()->month($i)->format('M');
                $amount = (clone $query)->whereYear('created_at', $year)
                    ->whereMonth('created_at', $i)
                    ->sum('amount');
                $values[] = $amount;
            }
        } elseif ($period == 'quarterly') {
            for ($q = 1; $q <= 4; $q++) {
                $labels[] = "Q{$q}";
                $startMonth = ($q - 1) * 3 + 1;
                $endMonth = $startMonth + 2;
                $amount = (clone $query)->whereYear('created_at', $year)
                    ->whereMonth('created_at', '>=', $startMonth)
                    ->whereMonth('created_at', '<=', $endMonth)
                    ->sum('amount');
                $values[] = $amount;
            }
        } elseif ($period == 'weekly') {
            $weeks = Carbon::parse("{$year}-01-01")->weeksInYear();
            for ($w = 1; $w <= $weeks; $w++) {
                $labels[] = "Week {$w}";
                $start = Carbon::parse("{$year}-W{$w}-1")->startOfWeek();
                $end = Carbon::parse("{$year}-W{$w}-7")->endOfWeek();
                $amount = (clone $query)->whereBetween('created_at', [$start, $end])->sum('amount');
                $values[] = $amount;
            }
        }

        $data = [
            'labels' => $labels,
            'values' => $values,
            'total' => array_sum($values),
            'max' => max($values) ?: 0,
            'average' => count($values) > 0 ? array_sum($values) / count($values) : 0,
        ];

        // Handle PDF export
        if ($export == 'pdf') {
            $pdf = Pdf::loadView('admin.reports.exports.financial-pdf', compact('summary', 'data', 'period', 'year', 'type'));
            return $pdf->download("financial-report-{$year}.pdf");
        }

        return view('admin.reports.financial', compact('summary', 'data', 'period', 'year', 'type'));
    }

    /**
     * Demographics Report
     */
    public function demographics(Request $request)
    {
        $export = $request->get('export');

        // Summary statistics
        $summary = [
            'total_members' => Member::count(),
            'active_members' => Member::where('status', 'active')->count(),
            'avg_age' => round(Member::selectRaw('AVG(TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE())) as avg_age')->first()->avg_age ?? 0, 1),
        ];

        // County distribution
        $countyDistribution = Member::select('county', DB::raw('count(*) as total'))
            ->whereNotNull('county')
            ->groupBy('county')
            ->orderBy('total', 'desc')
            ->get();

        // Age distribution
        $ageRanges = [
            ['min' => 18, 'max' => 25, 'range' => '18-25'],
            ['min' => 26, 'max' => 35, 'range' => '26-35'],
            ['min' => 36, 'max' => 45, 'range' => '36-45'],
            ['min' => 46, 'max' => 55, 'range' => '46-55'],
            ['min' => 56, 'max' => 65, 'range' => '56-65'],
            ['min' => 66, 'max' => 100, 'range' => '66+'],
        ];

        $ageDistribution = [];
        $total = $summary['total_members'];

        foreach ($ageRanges as $range) {
            $count = Member::whereRaw("TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN {$range['min']} AND {$range['max']}")->count();
            $ageDistribution[] = [
                'range' => $range['range'],
                'count' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 1) : 0,
            ];
        }

        // Marital status
        $maritalStatus = Member::select('marital_status', DB::raw('count(*) as total'))
            ->whereNotNull('marital_status')
            ->groupBy('marital_status')
            ->orderBy('total', 'desc')
            ->get();

        // Education level
        $educationLevel = Member::select('education_level', DB::raw('count(*) as total'))
            ->whereNotNull('education_level')
            ->groupBy('education_level')
            ->orderBy('total', 'desc')
            ->get();

        // Occupation
        $occupation = Member::select('occupation', DB::raw('count(*) as total'))
            ->whereNotNull('occupation')
            ->groupBy('occupation')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        // Membership type
        $membershipType = Member::select('membership_type', DB::raw('count(*) as total'))
            ->groupBy('membership_type')
            ->orderBy('total', 'desc')
            ->get();

        // Disability status
        $disabilityStatus = Member::select('disability_status', DB::raw('count(*) as total'))
            ->groupBy('disability_status')
            ->orderBy('total', 'desc')
            ->get();

        $data = [
            'county_distribution' => $countyDistribution,
            'age_distribution' => $ageDistribution,
            'marital_status' => $maritalStatus,
            'education_level' => $educationLevel,
            'occupation' => $occupation,
            'membership_type' => $membershipType,
            'disability_status' => $disabilityStatus,
        ];

        // Handle PDF export
        if ($export == 'pdf') {
            $pdf = Pdf::loadView('admin.reports.exports.demographics-pdf', compact('summary', 'data'));
            return $pdf->download('demographics-report.pdf');
        }

        if ($export == 'csv') {
            return $this->exportDemographicsCsv($data, $summary);
        }

        return view('admin.reports.demographics', compact('summary', 'data'));
    }

    /**
     * Contributions Report
     */
    public function contributions(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        $export = $request->get('export');

        // Get contributions for selected period
        $contributions = Contribution::with('member')
            ->whereYear('payment_date', $year)
            ->whereMonth('payment_date', $month)
            ->where('status', 'paid')
            ->orderBy('payment_date', 'desc')
            ->get();

        // Summary statistics
        $summary = [
            'month_total' => $contributions->sum('amount'),
            'year_total' => Contribution::whereYear('payment_date', $year)
                ->where('status', 'paid')
                ->sum('amount'),
            'pending_total' => Contribution::where('status', 'pending')->sum('amount'),
            'collection_rate' => $this->calculateCollectionRate($year, $month),
        ];

        // Contribution by type
        $byType = [];
        foreach ($contributions->groupBy('contribution_type') as $type => $items) {
            $byType[$type] = [
                'count' => $items->count(),
                'amount' => $items->sum('amount'),
            ];
        }

        $data = [
            'contributions' => $contributions,
            'summary' => [
                'by_type' => $byType,
                'average_amount' => $contributions->avg('amount') ?? 0,
                'total_amount' => $contributions->sum('amount'),
            ],
        ];

        // Handle PDF export
        if ($export == 'pdf') {
            $pdf = Pdf::loadView('admin.reports.exports.contributions-pdf', compact('summary', 'data', 'year', 'month'));
            return $pdf->download("contributions-report-{$year}-{$month}.pdf");
        }

        return view('admin.reports.contributions', compact('summary', 'data', 'year', 'month'));
    }

    /**
     * Activities Report
     */
    public function activities(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $year = $request->get('year', now()->year);
        $export = $request->get('export');

        // Summary statistics
        $summary = [
            'total_activities' => Activity::whereYear('date', $year)->count(),
            'upcoming_activities' => Activity::where('date', '>=', now())->count(),
            'past_activities' => Activity::where('date', '<', now())->count(),
            'average_participation' => $this->calculateAverageAttendance($year),
        ];

        // Chart data
        $labels = [];
        $values = [];

        if ($period == 'monthly') {
            for ($i = 1; $i <= 12; $i++) {
                $labels[] = Carbon::create()->month($i)->format('M');
                $count = Activity::whereYear('date', $year)
                    ->whereMonth('date', $i)
                    ->count();
                $values[] = $count;
            }
        } elseif ($period == 'quarterly') {
            for ($q = 1; $q <= 4; $q++) {
                $labels[] = "Q{$q}";
                $startMonth = ($q - 1) * 3 + 1;
                $endMonth = $startMonth + 2;
                $count = Activity::whereYear('date', $year)
                    ->whereMonth('date', '>=', $startMonth)
                    ->whereMonth('date', '<=', $endMonth)
                    ->count();
                $values[] = $count;
            }
        }

        $data = [
            'labels' => $labels,
            'values' => $values,
            'total' => array_sum($values),
        ];

        // Handle PDF export
        if ($export == 'pdf') {
            $pdf = Pdf::loadView('admin.reports.exports.activities-pdf', compact('summary', 'data', 'period', 'year'));
            return $pdf->download("activities-report-{$year}.pdf");
        }

        return view('admin.reports.activities', compact('summary', 'data', 'period', 'year'));
    }

    /**
     * Analytics Dashboard
     */
    public function analytics()
    {
        // Get member trends
        $memberTrends = $this->getMemberTrends();

        // Get payment trends
        $paymentTrends = $this->getPaymentTrends();

        // Get recent activities
        $recentActivities = Activity::with('category')
            ->latest('date')
            ->limit(5)
            ->get();

        // Get top counties
        $topCounties = Member::select('county', DB::raw('count(*) as total'))
            ->whereNotNull('county')
            ->groupBy('county')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        // Get upcoming birthdays
        $upcomingBirthdays = $this->getUpcomingBirthdays();

        // Calculate collection rate
        $totalContributions = Contribution::sum('amount');
        $paidContributions = Contribution::where('status', 'paid')->sum('amount');
        $collectionRate = $totalContributions > 0 ? round(($paidContributions / $totalContributions) * 100, 1) : 0;

        // Calculate member retention
        $memberRetention = $this->calculateMemberRetention();

        $data = [
            'member_trends' => $memberTrends,
            'payment_trends' => $paymentTrends,
            'recent_activities' => $recentActivities,
            'top_counties' => $topCounties,
            'upcoming_birthdays' => $upcomingBirthdays,
            'collection_rate' => $collectionRate,
            'member_retention' => $memberRetention,
            'pending_approvals' => Member::where('status', 'pending')->count(),
        ];

        return view('admin.reports.analytics', compact('data'));
    }

    /**
     * Custom Report Builder
     */
    public function custom()
    {
        return view('admin.reports.custom');
    }

    /**
     * Generate Custom Report
     */
    public function generateCustom(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'report_type' => 'required|in:members,payments,contributions,activities',
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
            'fields' => 'required|array|min:1',
            'export_format' => 'required|in:pdf,excel,csv',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Build query based on report type
        $query = $this->buildReportQuery($request);

        // Get results
        $results = $query->get();

        // Generate export based on format
        switch ($request->export_format) {
            case 'pdf':
                $pdf = Pdf::loadView('admin.reports.exports.custom-pdf', [
                    'results' => $results,
                    'type' => $request->report_type,
                    'fields' => $request->fields,
                    'date_from' => $request->date_from,
                    'date_to' => $request->date_to,
                ]);
                return $pdf->download('custom-report-' . now()->format('Y-m-d') . '.pdf');

            case 'csv':
                return $this->exportCustomCsv($results, $request->fields, $request->report_type);

            default:
                return redirect()->back()->with('error', 'Export format not supported');
        }
    }

    /**
     * Get collection rate for API
     */
    public function getCollectionRate()
    {
        $total = Contribution::sum('amount');
        $paid = Contribution::where('status', 'paid')->sum('amount');
        $rate = $total > 0 ? round(($paid / $total) * 100, 1) : 0;

        return response()->json(['rate' => $rate]);
    }

    /**
     * Calculate collection rate
     */
    private function calculateCollectionRate($year, $month)
    {
        $total = Contribution::whereYear('due_date', $year)
            ->whereMonth('due_date', $month)
            ->sum('amount');

        if ($total == 0) {
            return 0;
        }

        $paid = Contribution::whereYear('payment_date', $year)
            ->whereMonth('payment_date', $month)
            ->where('status', 'paid')
            ->sum('amount');

        return round(($paid / $total) * 100, 1);
    }

    /**
     * Calculate average attendance
     */
    private function calculateAverageAttendance($year)
    {
        $activities = Activity::whereYear('date', $year)->get();
        
        if ($activities->isEmpty()) {
            return 0;
        }

        $totalParticipants = 0;
        foreach ($activities as $activity) {
            $participants = json_decode($activity->participants ?? '[]', true);
            $totalParticipants += count($participants);
        }

        return round($totalParticipants / $activities->count(), 1);
    }

    /**
     * Get member trends
     */
    private function getMemberTrends()
    {
        $labels = [];
        $values = [];
        $cumulative = [];
        $runningTotal = Member::whereYear('created_at', '<', now()->year)->count();

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = Carbon::create()->month($i)->format('M');
            $monthCount = Member::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $i)
                ->count();
            $values[] = $monthCount;
            $runningTotal += $monthCount;
            $cumulative[] = $runningTotal;
        }

        $total = array_sum($values);
        $previousTotal = Member::whereYear('created_at', now()->subYear()->year)->count();
        $growthRate = $previousTotal > 0 ? round((($runningTotal - $previousTotal) / $previousTotal) * 100, 1) : 0;

        return [
            'labels' => $labels,
            'values' => $values,
            'cumulative' => $cumulative,
            'total' => $total,
            'growth_rate' => $growthRate,
        ];
    }

    /**
     * Get payment trends
     */
    private function getPaymentTrends()
    {
        $labels = [];
        $values = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = Carbon::create()->month($i)->format('M');
            $amount = Payment::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $i)
                ->where('status', 'completed')
                ->sum('amount');
            $values[] = $amount;
        }

        $total = array_sum($values);
        $average = count($values) > 0 ? $total / count($values) : 0;
        $previousTotal = Payment::whereYear('created_at', now()->subYear()->year)
            ->where('status', 'completed')
            ->sum('amount');
        $growthRate = $previousTotal > 0 ? round((($total - $previousTotal) / $previousTotal) * 100, 1) : 0;

        return [
            'labels' => $labels,
            'values' => $values,
            'total' => $total,
            'average' => $average,
            'growth_rate' => $growthRate,
        ];
    }

    /**
     * Get upcoming birthdays
     */
    private function getUpcomingBirthdays($days = 30)
    {
        $today = Carbon::today();
        $endDate = Carbon::today()->addDays($days);

        return Member::where('status', 'active')
            ->whereRaw("DATE_ADD(date_of_birth, INTERVAL YEAR(CURDATE()) - YEAR(date_of_birth) + IF(DAYOFYEAR(CURDATE()) > DAYOFYEAR(date_of_birth), 1, 0) YEAR) BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL {$days} DAY)")
            ->orderByRaw("DAYOFYEAR(date_of_birth)")
            ->limit(10)
            ->get()
            ->map(function ($member) use ($today) {
                $birthday = Carbon::parse($member->date_of_birth)->setYear($today->year);
                if ($birthday->isPast()) {
                    $birthday->addYear();
                }
                $member->days_until = $today->diffInDays($birthday);
                return $member;
            })
            ->sortBy('days_until');
    }

    /**
     * Calculate member retention
     */
    private function calculateMemberRetention()
    {
        $startOfYear = Carbon::now()->startOfYear();
        $membersAtStart = Member::where('created_at', '<', $startOfYear)->count();
        
        if ($membersAtStart == 0) {
            return 100;
        }

        $activeNow = Member::where('status', 'active')
            ->where('created_at', '<', $startOfYear)
            ->count();

        return round(($activeNow / $membersAtStart) * 100, 1);
    }

    /**
     * Build report query
     */
    private function buildReportQuery(Request $request)
    {
        $query = null;

        switch ($request->report_type) {
            case 'members':
                $query = Member::with(['payments', 'contributions'])
                    ->whereBetween('created_at', [$request->date_from, $request->date_to]);
                
                // Apply custom filters
                if ($request->has('filters')) {
                    foreach ($request->filters as $filter) {
                        if (!empty($filter['field']) && !empty($filter['value'])) {
                            $query->where($filter['field'], $filter['operator'] ?? '=', $filter['value']);
                        }
                    }
                }
                break;

            case 'payments':
                $query = Payment::with('member')
                    ->whereBetween('created_at', [$request->date_from, $request->date_to])
                    ->where('status', 'completed');
                break;

            case 'contributions':
                $query = Contribution::with('member')
                    ->whereBetween('payment_date', [$request->date_from, $request->date_to])
                    ->where('status', 'paid');
                break;

            case 'activities':
                $query = Activity::with(['category', 'attendances'])
                    ->whereBetween('date', [$request->date_from, $request->date_to]);
                break;
        }

        // Apply sorting
        if ($request->has('sort_by')) {
            $query->orderBy($request->sort_by, $request->sort_direction ?? 'desc');
        } else {
            $query->latest();
        }

        return $query;
    }

    /**
     * Export custom report as CSV
     */
    private function exportCustomCsv($results, $fields, $type)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="custom-report-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($results, $fields, $type) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, $fields);

            // Data
            foreach ($results as $result) {
                $row = [];
                foreach ($fields as $field) {
                    $value = $this->extractFieldValue($result, $field, $type);
                    $row[] = $value;
                }
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Extract field value based on field name
     */
    private function extractFieldValue($model, $field, $type)
    {
        // Handle nested relationships
        if (str_contains($field, '.')) {
            $parts = explode('.', $field);
            $value = $model;
            foreach ($parts as $part) {
                $value = $value->{$part} ?? null;
                if ($value === null) break;
            }
            return $value ?? 'N/A';
        }

        // Handle special fields
        switch ($field) {
            case 'full_name':
                return $model->first_name . ' ' . $model->last_name;
            
            case 'amount_formatted':
                return 'KES ' . number_format($model->amount, 2);
            
            case 'status_badge':
                return ucfirst($model->status);
            
            default:
                return $model->{$field} ?? 'N/A';
        }
    }

    /**
     * Export demographics as CSV
     */
    private function exportDemographicsCsv($data, $summary)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="demographics-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($data, $summary) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Summary
            fputcsv($file, ['Demographics Summary']);
            fputcsv($file, ['Total Members', $summary['total_members']]);
            fputcsv($file, ['Active Members', $summary['active_members']]);
            fputcsv($file, ['Average Age', $summary['avg_age']]);
            fputcsv($file, []);
            
            // County Distribution
            fputcsv($file, ['County Distribution']);
            fputcsv($file, ['County', 'Number of Members']);
            foreach ($data['county_distribution'] as $county) {
                fputcsv($file, [$county->county, $county->total]);
            }
            fputcsv($file, []);
            
            // Age Distribution
            fputcsv($file, ['Age Distribution']);
            fputcsv($file, ['Age Group', 'Count', 'Percentage']);
            foreach ($data['age_distribution'] as $age) {
                fputcsv($file, [$age['range'], $age['count'], $age['percentage'] . '%']);
            }
            fputcsv($file, []);
            
            // Marital Status
            fputcsv($file, ['Marital Status']);
            fputcsv($file, ['Status', 'Count']);
            foreach ($data['marital_status'] as $status) {
                fputcsv($file, [ucfirst($status->marital_status), $status->total]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}