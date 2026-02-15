<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contribution;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ContributionController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of contributions.
     */
    public function index(Request $request)
    {
        // $this->authorize('viewAny', Contribution::class);

        $query = Contribution::with(['member', 'recorder'])
            ->latest();

        // Apply filters
        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('contribution_type')) {
            $query->where('contribution_type', $request->contribution_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Update overdue statuses
        Contribution::pending()
            ->where('due_date', '<', now())
            ->update(['status' => 'overdue']);

        $contributions = $query->paginate(15)->withQueryString();

        // Get filter data - FIXED: changed member_number to membership_number
        $members = Member::orderBy('first_name')->get(['id', 'first_name', 'last_name', 'membership_number']);
        $months = Contribution::getMonths();
        $years = range(now()->year - 5, now()->year + 1);
        $statuses = Contribution::getStatuses();
        $types = Contribution::getTypes();

        // Calculate statistics
        $stats = [
            'total_amount' => Contribution::sum('amount'),
            'collected_amount' => Contribution::where('status', 'paid')->sum('amount'),
            'pending_amount' => Contribution::whereIn('status', ['pending', 'overdue'])->sum('amount'),
            'waived_amount' => Contribution::where('status', 'waived')->sum('amount'),
            'collection_rate' => $this->calculateCollectionRate(),
            'total_count' => Contribution::count(),
            'paid_count' => Contribution::where('status', 'paid')->count(),
            'overdue_count' => Contribution::where('status', 'overdue')->count(),
        ];

        return view('admin.contributions.index', compact(
            'contributions', 
            'members', 
            'months', 
            'years', 
            'statuses',
            'types',
            'stats'
        ));
    }

    /**
     * Show the form for creating a new contribution.
     */
    public function create()
    {
        // $this->authorize('create', Contribution::class);

        // FIXED: changed member_number to membership_number
        $members = Member::orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'membership_number', 'status']);
        
        $types = Contribution::getTypes();
        $months = Contribution::getMonths();
        $years = range(now()->year, now()->year + 1);

        return view('admin.contributions.create', compact('members', 'types', 'months', 'years'));
    }

    /**
     * Store a newly created contribution.
     */
    public function store(Request $request)
    {
        // $this->authorize('create', Contribution::class);

        $validator = Validator::make($request->all(), [
            'member_id' => 'required|exists:members,id',
            'contribution_type' => 'required|in:' . implode(',', array_keys(Contribution::getTypes())),
            'amount' => 'required|numeric|min:0',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:' . (now()->year + 2),
            'due_date' => 'required|date',
            'payment_date' => 'nullable|date',
            'status' => 'required|in:pending,paid,overdue,waived',
            'transaction_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $contribution = Contribution::create([
                'member_id' => $request->member_id,
                'contribution_type' => $request->contribution_type,
                'amount' => $request->amount,
                'month' => $request->month,
                'year' => $request->year,
                'due_date' => $request->due_date,
                'payment_date' => $request->payment_date,
                'status' => $request->status,
                'transaction_reference' => $request->transaction_reference,
                'notes' => $request->notes,
                'recorded_by' => auth()->id(),
            ]);

            DB::commit();

            return redirect()->route('admin.contributions.show', $contribution)
                ->with('success', 'Contribution created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Failed to create contribution. ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified contribution.
     */
    public function show(Contribution $contribution)
    {
        // $this->authorize('view', $contribution);

        $contribution->load(['member', 'recorder']);

        return view('admin.contributions.show', compact('contribution'));
    }

    /**
     * Show the form for editing the specified contribution.
     */
    public function edit(Contribution $contribution)
    {
        // $this->authorize('update', $contribution);

        // FIXED: changed member_number to membership_number
        $members = Member::orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'membership_number']);
        
        $types = Contribution::getTypes();
        $months = Contribution::getMonths();
        $years = range(2020, now()->year + 1);
        $statuses = Contribution::getStatuses();

        return view('admin.contributions.edit', compact('contribution', 'members', 'types', 'months', 'years', 'statuses'));
    }

    /**
     * Update the specified contribution.
     */
    public function update(Request $request, Contribution $contribution)
    {
        // $this->authorize('update', $contribution);

        $validator = Validator::make($request->all(), [
            'member_id' => 'required|exists:members,id',
            'contribution_type' => 'required|in:' . implode(',', array_keys(Contribution::getTypes())),
            'amount' => 'required|numeric|min:0',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:' . (now()->year + 2),
            'due_date' => 'required|date',
            'payment_date' => 'nullable|date',
            'status' => 'required|in:pending,paid,overdue,waived',
            'transaction_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $contribution->update([
                'member_id' => $request->member_id,
                'contribution_type' => $request->contribution_type,
                'amount' => $request->amount,
                'month' => $request->month,
                'year' => $request->year,
                'due_date' => $request->due_date,
                'payment_date' => $request->payment_date,
                'status' => $request->status,
                'transaction_reference' => $request->transaction_reference,
                'notes' => $request->notes,
            ]);

            DB::commit();

            return redirect()->route('admin.contributions.show', $contribution)
                ->with('success', 'Contribution updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Failed to update contribution. ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified contribution.
     */
    public function destroy(Contribution $contribution)
    {
        // $this->authorize('delete', $contribution);

        try {
            $contribution->delete();

            return redirect()->route('admin.contributions.index')
                ->with('success', 'Contribution deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete contribution. ' . $e->getMessage());
        }
    }

    /**
     * Mark contribution as paid.
     */
    public function markAsPaid(Request $request, Contribution $contribution)
    {
        // $this->authorize('update', $contribution);

        $validator = Validator::make($request->all(), [
            'transaction_reference' => 'nullable|string|max:255',
            'payment_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $contribution->markAsPaid(
                $request->transaction_reference,
                $request->payment_date
            );

            return redirect()->back()
                ->with('success', 'Contribution marked as paid successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to mark contribution as paid. ' . $e->getMessage());
        }
    }

    /**
     * Mark contribution as waived.
     */
    public function markAsWaived(Request $request, Contribution $contribution)
    {
        // $this->authorize('update', $contribution);

        $validator = Validator::make($request->all(), [
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $contribution->markAsWaived($request->notes);

            return redirect()->back()
                ->with('success', 'Contribution marked as waived successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to mark contribution as waived. ' . $e->getMessage());
        }
    }

    /**
     * Show bulk create form.
     */
    public function bulkCreate()
    {
        // $this->authorize('create', Contribution::class);

        $counties = Member::where('status', 'active')
            ->distinct()
            ->orderBy('county')
            ->pluck('county')
            ->filter()
            ->values();

        $types = Contribution::getTypes();
        $months = Contribution::getMonths();
        $years = range(now()->year, now()->year + 1);

        $memberCount = Member::where('status', 'active')->count();

        return view('admin.contributions.bulk-create', compact('counties', 'types', 'months', 'years', 'memberCount'));
    }

    /**
     * Process bulk create.
     */
    public function bulkStore(Request $request)
    {
        // $this->authorize('create', Contribution::class);

        $validator = Validator::make($request->all(), [
            'selection_criteria' => 'required|in:all,county,individual',
            'county' => 'required_if:selection_criteria,county|nullable|string',
            'member_ids' => 'required_if:selection_criteria,individual|nullable|array',
            'member_ids.*' => 'exists:members,id',
            'contribution_type' => 'required|in:' . implode(',', array_keys(Contribution::getTypes())),
            'amount' => 'required|numeric|min:0',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:' . (now()->year + 2),
            'due_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Get members based on criteria
            $members = collect();

            if ($request->selection_criteria === 'all') {
                $members = Member::where('status', 'active')->get();
            } elseif ($request->selection_criteria === 'county') {
                $members = Member::where('status', 'active')
                    ->where('county', $request->county)
                    ->get();
            } elseif ($request->selection_criteria === 'individual') {
                $members = Member::whereIn('id', $request->member_ids)->get();
            }

            if ($members->isEmpty()) {
                return redirect()->back()
                    ->with('error', 'No members selected for contribution creation.')
                    ->withInput();
            }

            $created = 0;
            $skipped = 0;

            foreach ($members as $member) {
                // Check if contribution already exists for this period
                $exists = Contribution::where('member_id', $member->id)
                    ->where('month', $request->month)
                    ->where('year', $request->year)
                    ->exists();

                if (!$exists) {
                    Contribution::create([
                        'member_id' => $member->id,
                        'contribution_type' => $request->contribution_type,
                        'amount' => $request->amount,
                        'month' => $request->month,
                        'year' => $request->year,
                        'due_date' => $request->due_date,
                        'status' => 'pending',
                        'notes' => $request->notes,
                        'recorded_by' => auth()->id(),
                    ]);

                    $created++;
                } else {
                    $skipped++;
                }
            }

            DB::commit();

            return redirect()->route('admin.contributions.index')
                ->with('success', "Bulk contribution created successfully. {$created} created, {$skipped} skipped.");

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Failed to create bulk contributions. ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Preview bulk contributions before creation.
     */
    public function bulkPreview(Request $request)
    {
        try {
            // Get members based on criteria
            $members = collect();

            if ($request->selection_criteria === 'all') {
                $members = Member::where('status', 'active')
                    // FIXED: changed member_number to membership_number
                    ->get(['id', 'membership_number', 'first_name', 'last_name']);
            } elseif ($request->selection_criteria === 'county') {
                $members = Member::where('status', 'active')
                    ->where('county', $request->county)
                    // FIXED: changed member_number to membership_number
                    ->get(['id', 'membership_number', 'first_name', 'last_name']);
            } elseif ($request->selection_criteria === 'individual') {
                $members = Member::whereIn('id', $request->member_ids ?? [])
                    // FIXED: changed member_number to membership_number
                    ->get(['id', 'membership_number', 'first_name', 'last_name']);
            }

            $previewData = [
                'members' => $members->map(function($member) {
                    return [
                        'id' => $member->id,
                        // FIXED: changed member_number to membership_number
                        'member_number' => $member->membership_number,
                        'name' => $member->first_name . ' ' . $member->last_name,
                    ];
                }),
                'month_name' => Contribution::getMonths()[$request->month] ?? $request->month,
                'year' => $request->year,
                'amount' => $request->amount,
                'due_date' => $request->due_date,
                'total_amount' => $members->count() * $request->amount,
                'count' => $members->count(),
            ];

            return response()->json($previewData);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Export contributions as CSV.
     */
    public function exportCsv(Request $request)
    {
        // $this->authorize('viewAny', Contribution::class);

        $query = Contribution::with('member');

        // Apply same filters as index
        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $contributions = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="contributions_' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($contributions) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Add headers
            fputcsv($file, [
                'Member Number',
                'Member Name',
                'Contribution Type',
                'Amount',
                'Month',
                'Year',
                'Due Date',
                'Payment Date',
                'Status',
                'Transaction Reference',
                'Notes',
                'Recorded By',
                'Created At'
            ]);

            // Add data
            foreach ($contributions as $contribution) {
                fputcsv($file, [
                    // FIXED: changed member_number to membership_number
                    $contribution->member->membership_number ?? 'N/A',
                    $contribution->member->full_name ?? 'N/A',
                    Contribution::getTypes()[$contribution->contribution_type] ?? $contribution->contribution_type,
                    $contribution->amount,
                    $contribution->month_name,
                    $contribution->year,
                    $contribution->due_date->format('Y-m-d'),
                    $contribution->payment_date?->format('Y-m-d'),
                    ucfirst($contribution->status),
                    $contribution->transaction_reference,
                    $contribution->notes,
                    $contribution->recorder->name ?? 'N/A',
                    $contribution->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Export contributions as PDF.
     */
    public function exportPdf(Request $request)
    {
        // $this->authorize('viewAny', Contribution::class);

        $query = Contribution::with(['member', 'recorder']);

        // Apply filters
        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $contributions = $query->get();

        // Calculate totals
        $totals = [
            'total' => $contributions->sum('amount'),
            'paid' => $contributions->where('status', 'paid')->sum('amount'),
            'pending' => $contributions->whereIn('status', ['pending', 'overdue'])->sum('amount'),
            'waived' => $contributions->where('status', 'waived')->sum('amount'),
        ];

        $pdf = Pdf::loadView('admin.contributions.pdf.export', compact('contributions', 'totals'));

        return $pdf->download('contributions_report_' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Get member contributions for API.
     */
    public function memberContributions(Member $member)
    {
        $contributions = $member->contributions()
            ->latest()
            ->paginate(15);

        return response()->json($contributions);
    }

    /**
     * Calculate collection rate.
     */
    private function calculateCollectionRate(): float
    {
        $total = Contribution::sum('amount');
        
        if ($total <= 0) {
            return 0;
        }

        $collected = Contribution::where('status', 'paid')->sum('amount');
        
        return round(($collected / $total) * 100, 2);
    }

    /**
     * Get statistics for dashboard.
     */
    public function getStatistics()
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        $stats = [
            'monthly_collection' => Contribution::where('status', 'paid')
                ->where('month', $currentMonth)
                ->where('year', $currentYear)
                ->sum('amount'),
            'pending_amount' => Contribution::whereIn('status', ['pending', 'overdue'])
                ->sum('amount'),
            'collection_rate' => $this->calculateCollectionRate(),
            'overdue_count' => Contribution::where('status', 'overdue')->count(),
            'monthly_trend' => $this->getMonthlyTrend(),
            'type_breakdown' => $this->getTypeBreakdown(),
            'top_contributors' => $this->getTopContributors(),
        ];

        return response()->json($stats);
    }

    /**
     * Get monthly trend data.
     */
    private function getMonthlyTrend()
    {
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
            'labels' => $months,
            'collected' => $collected,
            'target' => $target,
        ];
    }

    /**
     * Get contribution type breakdown.
     */
    private function getTypeBreakdown()
    {
        $types = Contribution::getTypes();
        $data = [];

        foreach ($types as $key => $name) {
            $total = Contribution::where('contribution_type', $key)->sum('amount');
            $collected = Contribution::where('contribution_type', $key)
                ->where('status', 'paid')
                ->sum('amount');
            
            if ($total > 0) {
                $data[] = [
                    'type' => $name,
                    'total' => $total,
                    'collected' => $collected,
                    'rate' => $total > 0 ? round(($collected / $total) * 100, 2) : 0,
                ];
            }
        }

        return $data;
    }

    /**
     * Get top contributors.
     */
    private function getTopContributors($limit = 5)
    {
        return Member::withSum(['contributions as total_paid' => function($query) {
                $query->where('status', 'paid');
            }], 'amount')
            ->whereHas('contributions', function ($query) {
                $query->where('status', 'paid');
            })
            ->orderByDesc('total_paid')
            ->limit($limit)
            // FIXED: changed member_number to membership_number
            ->get(['id', 'first_name', 'last_name', 'membership_number'])
            ->map(function($member) {
                return [
                    'id' => $member->id,
                    'name' => $member->first_name . ' ' . $member->last_name,
                    // FIXED: changed member_number to membership_number
                    'member_number' => $member->membership_number,
                    'total_paid' => $member->total_paid ?? 0,
                ];
            });
    }
}