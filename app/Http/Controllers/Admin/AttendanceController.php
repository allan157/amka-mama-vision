<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Activity;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AttendanceController extends Controller
{
    use AuthorizesRequests;

    /**
     * Constructor with middleware permissions - COMMENTED OUT until permission system is ready
     */
    // public function __construct()
    // {
    //     $this->middleware('permission:view-attendance')->only(['index', 'show', 'activityAttendance', 'memberHistory', 'export']);
    //     $this->middleware('permission:mark-attendance')->only(['markAttendance', 'bulkMark', 'checkIn', 'checkOut']);
    //     $this->middleware('permission:manage-attendance')->only(['edit', 'update', 'destroy']);
    // }

    /**
     * Display a listing of attendance records.
     */
    public function index(Request $request)
    {
        $query = Attendance::with(['activity', 'member', 'recordedBy']);

        // Filter by activity
        if ($request->filled('activity_id')) {
            $query->where('activity_id', $request->activity_id);
        }

        // Filter by member
        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', Carbon::parse($request->from_date));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', Carbon::parse($request->to_date));
        }

        // Search by member name or activity title
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('member', function($memberQuery) use ($search) {
                    $memberQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('membership_number', 'like', "%{$search}%");
                })->orWhereHas('activity', function($activityQuery) use ($search) {
                    $activityQuery->where('title', 'like', "%{$search}%");
                });
            });
        }

        $attendances = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        
        // Get filter data
        $activities = Activity::where('status', 'published')
            ->orWhere('status', 'completed')
            ->orderBy('date', 'desc')
            ->get(['id', 'title', 'date']);
            
        $members = Member::where('status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'membership_number']);
        
        // Get statistics
        $stats = $this->getDashboardStats();

        return view('admin.attendance.index', compact('attendances', 'activities', 'members', 'stats'));
    }

    /**
     * Show attendance for a specific activity.
     */
    public function activityAttendance(Activity $activity)
    {
        // Load activity with relationships
        $activity->load(['category', 'organizer']);
        
        // Get participants from the activity's participants JSON field
        $participantIds = collect(json_decode($activity->participants ?? '[]', true))->pluck('member_id')->toArray();
        $waitingListIds = collect(json_decode($activity->waiting_list ?? '[]', true))->pluck('member_id')->toArray();
        
        // Get member details for participants
        $participants = Member::whereIn('id', $participantIds)
            ->where('status', 'active')
            ->get()
            ->map(function($member) use ($activity) {
                $participants = json_decode($activity->participants ?? '[]', true);
                $registration = collect($participants)->firstWhere('member_id', $member->id);
                return [
                    'id' => $member->id,
                    'name' => $member->first_name . ' ' . $member->last_name,
                    'membership_number' => $member->membership_number,
                    'phone' => $member->phone_number,
                    'registered_at' => $registration['registered_at'] ?? null,
                    'attendance' => null
                ];
            });
        
        // Get waiting list members
        $waitingList = Member::whereIn('id', $waitingListIds)
            ->where('status', 'active')
            ->get()
            ->map(function($member) use ($activity) {
                $waitingList = json_decode($activity->waiting_list ?? '[]', true);
                $registration = collect($waitingList)->firstWhere('member_id', $member->id);
                return [
                    'id' => $member->id,
                    'name' => $member->first_name . ' ' . $member->last_name,
                    'membership_number' => $member->membership_number,
                    'phone' => $member->phone_number,
                    'registered_at' => $registration['registered_at'] ?? null,
                ];
            });
        
        // Get existing attendance records
        $attendanceRecords = Attendance::where('activity_id', $activity->id)
            ->with('member')
            ->get()
            ->keyBy('member_id');

        // Merge attendance data with participants
        $participants = $participants->map(function($participant) use ($attendanceRecords) {
            if ($attendanceRecords->has($participant['id'])) {
                $attendance = $attendanceRecords->get($participant['id']);
                $participant['attendance'] = [
                    'id' => $attendance->id,
                    'status' => $attendance->status,
                    'checked_in_at' => $attendance->checked_in_at,
                    'checked_out_at' => $attendance->checked_out_at,
                    'remarks' => $attendance->remarks,
                    'badge_class' => $attendance->status_badge_class,
                    'icon' => $attendance->status_icon
                ];
            }
            return $participant;
        });

        // Calculate statistics
        $stats = [
            'total_registered' => $participants->count(),
            'waiting_list_count' => $waitingList->count(),
            'checked_in' => $attendanceRecords->where('status', 'present')->count(),
            'checked_in_percentage' => $participants->count() > 0 
                ? round(($attendanceRecords->where('status', 'present')->count() / $participants->count()) * 100, 1) 
                : 0,
            'absent' => $attendanceRecords->where('status', 'absent')->count(),
            'late' => $attendanceRecords->where('status', 'late')->count(),
            'excused' => $attendanceRecords->where('status', 'excused')->count(),
            'not_marked' => $participants->count() - $attendanceRecords->count(),
        ];

        return view('admin.attendance.activity', compact(
            'activity', 
            'participants', 
            'waitingList', 
            'attendanceRecords',
            'stats'
        ));
    }

    /**
     * Mark attendance for a single member.
     */
    public function markAttendance(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'status' => 'required|in:present,absent,late,excused',
            'remarks' => 'nullable|string|max:255'
        ]);

        try {
            DB::beginTransaction();

            // Check if member is registered for this activity
            $participants = collect(json_decode($activity->participants ?? '[]', true));
            if (!$participants->contains('member_id', $validated['member_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This member is not registered for this activity.'
                ], 422);
            }

            // Create or update attendance
            $attendance = Attendance::updateOrCreate(
                [
                    'activity_id' => $activity->id,
                    'member_id' => $validated['member_id']
                ],
                [
                    'status' => $validated['status'],
                    'checked_in_at' => in_array($validated['status'], ['present', 'late']) ? now() : null,
                    'remarks' => $validated['remarks'],
                    'recorded_by' => auth()->id()
                ]
            );

            // Sync attendance to activity's attendance JSON field
            $this->syncActivityAttendance($activity);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Attendance marked successfully',
                'attendance' => [
                    'id' => $attendance->id,
                    'status' => $attendance->status,
                    'badge_class' => $attendance->status_badge_class,
                    'icon' => $attendance->status_icon,
                    'checked_in_at' => $attendance->formatted_check_in,
                    'remarks' => $attendance->remarks
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to mark attendance: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark attendance: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk mark attendance for multiple members.
     */
    public function bulkMark(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'attendances' => 'required|array',
            'attendances.*.member_id' => 'required|exists:members,id',
            'attendances.*.status' => 'required|in:present,absent,late,excused'
        ]);

        DB::beginTransaction();

        try {
            $marked = 0;
            $participants = collect(json_decode($activity->participants ?? '[]', true));

            foreach ($validated['attendances'] as $att) {
                // Only mark attendance for registered members
                if ($participants->contains('member_id', $att['member_id'])) {
                    Attendance::updateOrCreate(
                        [
                            'activity_id' => $activity->id,
                            'member_id' => $att['member_id']
                        ],
                        [
                            'status' => $att['status'],
                            'checked_in_at' => in_array($att['status'], ['present', 'late']) ? now() : null,
                            'recorded_by' => auth()->id()
                        ]
                    );
                    $marked++;
                }
            }

            // Sync to activity's attendance JSON
            $this->syncActivityAttendance($activity);

            DB::commit();

            return redirect()->back()->with('success', "Attendance marked successfully for {$marked} members.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to bulk mark attendance: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'Failed to mark attendance: ' . $e->getMessage());
        }
    }

    /**
     * Check in a member.
     */
    public function checkIn(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id'
        ]);

        try {
            $attendance = Attendance::updateOrCreate(
                [
                    'activity_id' => $activity->id,
                    'member_id' => $validated['member_id']
                ],
                [
                    'status' => 'present',
                    'checked_in_at' => now(),
                    'recorded_by' => auth()->id()
                ]
            );

            $this->syncActivityAttendance($activity);

            return response()->json([
                'success' => true,
                'message' => 'Member checked in successfully',
                'attendance' => [
                    'id' => $attendance->id,
                    'checked_in_at' => $attendance->formatted_check_in,
                    'status' => $attendance->status
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Check-in failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check out a member.
     */
    public function checkOut(Request $request, Attendance $attendance)
    {
        try {
            $attendance->update([
                'checked_out_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Member checked out successfully',
                'checked_out_at' => $attendance->formatted_check_out,
                'duration' => $attendance->duration
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Check-out failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get member attendance history.
     */
    public function memberHistory(Member $member)
    {
        $attendances = Attendance::where('member_id', $member->id)
            ->with(['activity', 'recordedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $summary = [
            'total_activities' => Attendance::where('member_id', $member->id)->count(),
            'present' => Attendance::where('member_id', $member->id)->where('status', 'present')->count(),
            'absent' => Attendance::where('member_id', $member->id)->where('status', 'absent')->count(),
            'late' => Attendance::where('member_id', $member->id)->where('status', 'late')->count(),
            'excused' => Attendance::where('member_id', $member->id)->where('status', 'excused')->count(),
            'attendance_rate' => $this->calculateMemberAttendanceRate($member->id),
            'last_attendance' => Attendance::where('member_id', $member->id)
                ->where('status', 'present')
                ->with('activity')
                ->latest()
                ->first()
        ];

        return view('admin.attendance.member', compact('member', 'attendances', 'summary'));
    }

    /**
     * Edit attendance record.
     */
    public function edit(Attendance $attendance)
    {
        $attendance->load(['activity', 'member']);
        return view('admin.attendance.edit', compact('attendance'));
    }

    /**
     * Update attendance record.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'status' => 'required|in:present,absent,late,excused',
            'checked_in_at' => 'nullable|date',
            'checked_out_at' => 'nullable|date|after:checked_in_at',
            'remarks' => 'nullable|string|max:255'
        ]);

        DB::beginTransaction();

        try {
            $attendance->update($validated);
            
            // Sync to activity
            $this->syncActivityAttendance($attendance->activity);

            DB::commit();

            return redirect()->route('admin.attendance.activity', $attendance->activity_id)
                ->with('success', 'Attendance record updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update attendance: ' . $e->getMessage());
        }
    }

    /**
     * Delete attendance record.
     */
    public function destroy(Attendance $attendance)
    {
        try {
            $activityId = $attendance->activity_id;
            $attendance->delete();
            
            // Sync to activity
            $this->syncActivityAttendance($attendance->activity);

            return redirect()->route('admin.attendance.activity', $activityId)
                ->with('success', 'Attendance record deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete attendance: ' . $e->getMessage());
        }
    }

    /**
     * Export attendance report.
     */
    public function export(Request $request)
    {
        $query = Attendance::with(['activity', 'member', 'recordedBy']);

        if ($request->filled('activity_id')) {
            $query->where('activity_id', $request->activity_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $attendances = $query->orderBy('created_at', 'desc')->get();
        
        $format = $request->get('format', 'csv');
        
        if ($format === 'pdf') {
            $pdf = PDF::loadView('admin.attendance.exports.pdf', compact('attendances'));
            return $pdf->download('attendance-report-' . now()->format('Y-m-d') . '.pdf');
        }

        // CSV Export
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="attendance-report-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($attendances) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, [
                'Date',
                'Activity',
                'Member Name',
                'Member Number',
                'Status',
                'Check In',
                'Check Out',
                'Duration',
                'Remarks',
                'Recorded By'
            ]);

            // Data
            foreach ($attendances as $attendance) {
                fputcsv($file, [
                    $attendance->created_at->format('Y-m-d'),
                    $attendance->activity->title ?? 'N/A',
                    $attendance->member->full_name ?? 'N/A',
                    $attendance->member->membership_number ?? 'N/A',
                    ucfirst($attendance->status),
                    $attendance->formatted_check_in,
                    $attendance->formatted_check_out,
                    $attendance->duration,
                    $attendance->remarks ?? '',
                    $attendance->recordedBy->name ?? 'System'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get attendance statistics for dashboard.
     */
    public function getStats()
    {
        return response()->json($this->getDashboardStats());
    }

    /**
     * Get today's attendance for quick view.
     */
    public function getTodayAttendance()
    {
        $today = Attendance::with(['activity', 'member'])
            ->whereDate('created_at', Carbon::today())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function($attendance) {
                return [
                    'id' => $attendance->id,
                    'member' => $attendance->member->full_name,
                    'activity' => $attendance->activity->title,
                    'status' => $attendance->status,
                    'badge_class' => $attendance->status_badge_class,
                    'time' => $attendance->formatted_check_in
                ];
            });

        return response()->json($today);
    }

    /**
     * Sync attendance records to activity's JSON field.
     */
    private function syncActivityAttendance(Activity $activity)
    {
        $attendances = Attendance::where('activity_id', $activity->id)
            ->get()
            ->map(function($attendance) {
                return [
                    'member_id' => $attendance->member_id,
                    'status' => $attendance->status,
                    'checked_in_at' => $attendance->checked_in_at,
                    'checked_out_at' => $attendance->checked_out_at,
                    'remarks' => $attendance->remarks
                ];
            })
            ->values()
            ->toArray();

        $activity->attendance = json_encode($attendances);
        $activity->saveQuietly();
    }

    /**
     * Calculate member attendance rate.
     */
    private function calculateMemberAttendanceRate($memberId): float
    {
        $total = Attendance::where('member_id', $memberId)->count();
        
        if ($total === 0) {
            return 0;
        }

        $present = Attendance::where('member_id', $memberId)
            ->whereIn('status', ['present', 'late'])
            ->count();

        return round(($present / $total) * 100, 1);
    }

    /**
     * Calculate weekly average attendance.
     */
    private function getWeeklyAverage(): float
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        
        $activities = Activity::whereBetween('date', [$startOfWeek, $endOfWeek])
            ->where('status', 'published')
            ->count();

        if ($activities === 0) {
            return 0;
        }

        $totalAttendance = Attendance::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->where('status', 'present')
            ->count();

        return round($totalAttendance / $activities, 1);
    }

    /**
     * Calculate overall participation rate.
     */
    private function getParticipationRate(): float
    {
        $activeMembers = Member::where('status', 'active')->count();
        
        if ($activeMembers === 0) {
            return 0;
        }

        $membersWithAttendance = Attendance::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->distinct('member_id')
            ->count('member_id');

        return round(($membersWithAttendance / $activeMembers) * 100, 1);
    }

    /**
     * Get dashboard statistics.
     */
    private function getDashboardStats(): array
    {
        return [
            'today_total' => Attendance::whereDate('created_at', Carbon::today())->count(),
            'today_present' => Attendance::whereDate('created_at', Carbon::today())
                ->where('status', 'present')->count(),
            'today_late' => Attendance::whereDate('created_at', Carbon::today())
                ->where('status', 'late')->count(),
            'today_absent' => Attendance::whereDate('created_at', Carbon::today())
                ->where('status', 'absent')->count(),
            'weekly_average' => $this->getWeeklyAverage(),
            'participation_rate' => $this->getParticipationRate(),
            'monthly_total' => Attendance::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
            'monthly_present' => Attendance::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->where('status', 'present')
                ->count()
        ];
    }
}