<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Attendance;
use App\Models\EventCategory;
use App\Models\Member;
use App\Models\EventReminder;
use App\Services\SMS\SMSServiceInterface;
use App\Services\SMS\SMSTemplateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ActivityController extends Controller
{
    protected $smsService;
    protected $smsTemplate;

    public function __construct(SMSServiceInterface $smsService, SMSTemplateService $smsTemplate)
    {
        $this->smsService = $smsService;
        $this->smsTemplate = $smsTemplate;
    }

    /**
     * Display event calendar and activities list.
     */
    public function index(Request $request)
    {
        $view = $request->get('view', 'calendar');
        $date = $request->get('date', now()->format('Y-m-d'));
        
        $categories = EventCategory::all();
        $upcomingEvents = Activity::where('date', '>=', now())
            ->where('status', 'published')
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit(10)
            ->get();
            
        $stats = [
            'total_events' => Activity::count(),
            'upcoming' => Activity::where('date', '>=', now())->where('status', 'published')->count(),
            'completed' => Activity::where('date', '<', now())->where('status', 'completed')->count(),
            'total_participants' => Attendance::count(),
            'avg_attendance' => $this->calculateAverageAttendance(),
        ];
        
        if ($view === 'calendar') {
            $events = $this->getCalendarEvents($request);
            return view('admin.activities.calendar', compact('events', 'categories', 'upcomingEvents', 'stats', 'date'));
        }
        
        $activities = Activity::with(['category', 'organizer'])
            ->when($request->search, function($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%");
            })
            ->when($request->category, function($query, $category) {
                return $query->where('category_id', $category);
            })
            ->when($request->type, function($query, $type) {
                return $query->where('activity_type', $type);
            })
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->date_from, function($query, $date) {
                return $query->whereDate('date', '>=', $date);
            })
            ->when($request->date_to, function($query, $date) {
                return $query->whereDate('date', '<=', $date);
            })
            ->orderBy($request->sort ?? 'date', $request->direction ?? 'desc')
            ->paginate(15)
            ->withQueryString();
            
        return view('admin.activities.index', compact('activities', 'categories', 'upcomingEvents', 'stats'));
    }

    /**
     * Show form for creating new activity.
     */
    public function create()
    {
        $categories = EventCategory::all();
        $activityTypes = [
            'meeting' => 'Meeting',
            'training' => 'Training',
            'workshop' => 'Workshop',
            'event' => 'Event',
            'fundraiser' => 'Fundraiser',
            'social' => 'Social Gathering',
            'other' => 'Other'
        ];
        
        return view('admin.activities.create', compact('categories', 'activityTypes'));
    }

    /**
 * Get event details for modal.
 */
public function eventDetails($id)
{
    $activity = Activity::with(['category', 'attendances'])
        ->withCount(['attendances as registered_count' => function($query) {
            $query->whereIn('status', ['registered', 'attended']);
        }])
        ->withCount(['attendances as attended_count' => function($query) {
            $query->where('status', 'attended');
        }])
        ->withCount(['attendances as waiting_count' => function($query) {
            $query->where('status', 'waiting');
        }])
        ->findOrFail($id);

    $statusBadge = match($activity->status) {
        'published' => 'success',
        'draft' => 'secondary',
        'cancelled' => 'danger',
        'completed' => 'info',
        default => 'primary'
    };

    return response()->json([
        'id' => $activity->id,
        'title' => $activity->title,
        'description' => $activity->description,
        'activity_type' => ucfirst($activity->activity_type),
        'category_name' => $activity->category->name ?? 'Uncategorized',
        'category_color' => $activity->category->color ?? '#0ea5e9',
        'date' => $activity->date->format('l, F j, Y'),
        'start_time' => $activity->start_time->format('h:i A'),
        'end_time' => $activity->end_time->format('h:i A'),
        'venue' => $activity->venue,
        'address' => $activity->address,
        'max_participants' => $activity->max_participants,
        'registered_count' => $activity->registered_count,
        'attended_count' => $activity->attended_count,
        'waiting_count' => $activity->waiting_count,
        'status' => ucfirst($activity->status),
        'status_badge' => $statusBadge,
    ]);
}

    /**
     * Store new activity.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:event_categories,id',
            'activity_type' => 'required|in:meeting,training,workshop,event,fundraiser,social,other',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'venue' => 'required|string|max:255',
            'address' => 'nullable|string',
            'location_link' => 'nullable|url',
            'max_participants' => 'nullable|integer|min:1',
            'cost' => 'nullable|numeric|min:0',
            'requires_rsvp' => 'boolean',
            'allow_waiting_list' => 'boolean',
            'registration_deadline' => 'nullable|date|before_or_equal:date',
            'registration_cutoff_time' => 'nullable',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'notes' => 'nullable|string',
            'featured_image' => 'nullable|image|max:5120',
            'status' => 'required|in:draft,published,cancelled',
        ]);

        DB::transaction(function () use ($validated, $request) {
            // Handle featured image
            if ($request->hasFile('featured_image')) {
                $validated['featured_image'] = $request->file('featured_image')
                    ->store('activities/featured', 'public');
            }

            // Set default values
            $validated['organized_by'] = auth()->id();
            $validated['participants'] = json_encode([]);
            $validated['waiting_list'] = json_encode([]);
            $validated['attendance'] = json_encode([]);
            
            // Parse speakers and sponsors if provided
            if ($request->has('speakers')) {
                $validated['speakers'] = json_encode(array_filter($request->speakers));
            }
            if ($request->has('sponsors')) {
                $validated['sponsors'] = json_encode(array_filter($request->sponsors));
            }

            $activity = Activity::create($validated);
            
            // Create automatic reminders if published
            if ($activity->status === 'published') {
                $this->scheduleReminders($activity);
            }
        });

        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity created successfully.');
    }

    /**
     * Show activity details.
     */
    public function show($id)
    {
        $activity = Activity::with(['category', 'organizer', 'attendances.member'])
            ->withCount(['attendances as registered_count' => function($query) {
                $query->where('status', 'registered');
            }])
            ->withCount(['attendances as attended_count' => function($query) {
                $query->where('status', 'attended');
            }])
            ->withCount(['attendances as waiting_count' => function($query) {
                $query->where('status', 'waiting');
            }])
            ->findOrFail($id);
            
        $registeredMembers = Attendance::with('member')
            ->where('activity_id', $activity->id)
            ->where('status', 'registered')
            ->get();
            
        $attendedMembers = Attendance::with('member')
            ->where('activity_id', $activity->id)
            ->where('status', 'attended')
            ->get();
            
        $waitingMembers = Attendance::with('member')
            ->where('activity_id', $activity->id)
            ->where('status', 'waiting')
            ->get();
            
        $attendanceRate = $activity->max_participants 
            ? round(($activity->registered_count / $activity->max_participants) * 100, 1)
            : 0;
            
        $reminders = EventReminder::where('activity_id', $activity->id)->get();
        
        $feedback = Attendance::where('activity_id', $activity->id)
            ->whereNotNull('feedback')
            ->whereNotNull('rating')
            ->get()
            ->map(function($attendance) {
                return [
                    'member' => $attendance->member,
                    'rating' => $attendance->rating,
                    'feedback' => json_decode($attendance->feedback, true),
                    'created_at' => $attendance->created_at,
                ];
            });
            
        $averageRating = Attendance::where('activity_id', $activity->id)
            ->whereNotNull('rating')
            ->avg('rating');
            
        return view('admin.activities.show', compact(
            'activity', 
            'registeredMembers', 
            'attendedMembers', 
            'waitingMembers',
            'attendanceRate',
            'reminders',
            'feedback',
            'averageRating'
        ));
    }

    /**
     * Show form for editing activity.
     */
    public function edit($id)
    {
        $activity = Activity::findOrFail($id);
        $categories = EventCategory::all();
        $activityTypes = [
            'meeting' => 'Meeting',
            'training' => 'Training',
            'workshop' => 'Workshop',
            'event' => 'Event',
            'fundraiser' => 'Fundraiser',
            'social' => 'Social Gathering',
            'other' => 'Other'
        ];
        
        return view('admin.activities.edit', compact('activity', 'categories', 'activityTypes'));
    }

    /**
     * Update activity.
     */
    public function update(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:event_categories,id',
            'activity_type' => 'required|in:meeting,training,workshop,event,fundraiser,social,other',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'venue' => 'required|string|max:255',
            'address' => 'nullable|string',
            'location_link' => 'nullable|url',
            'max_participants' => 'nullable|integer|min:1',
            'cost' => 'nullable|numeric|min:0',
            'requires_rsvp' => 'boolean',
            'allow_waiting_list' => 'boolean',
            'registration_deadline' => 'nullable|date|before_or_equal:date',
            'registration_cutoff_time' => 'nullable',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'notes' => 'nullable|string',
            'featured_image' => 'nullable|image|max:5120',
            'status' => 'required|in:draft,published,cancelled',
        ]);

        DB::transaction(function () use ($validated, $request, $activity) {
            // Handle featured image
            if ($request->hasFile('featured_image')) {
                // Delete old image
                if ($activity->featured_image) {
                    Storage::disk('public')->delete($activity->featured_image);
                }
                $validated['featured_image'] = $request->file('featured_image')
                    ->store('activities/featured', 'public');
            }

            // Parse speakers and sponsors if provided
            if ($request->has('speakers')) {
                $validated['speakers'] = json_encode(array_filter($request->speakers));
            }
            if ($request->has('sponsors')) {
                $validated['sponsors'] = json_encode(array_filter($request->sponsors));
            }

            $activity->update($validated);
            
            // Reschedule reminders if date changed and activity is published
            if ($activity->status === 'published' && $activity->wasChanged('date')) {
                EventReminder::where('activity_id', $activity->id)->delete();
                $this->scheduleReminders($activity);
            }
        });

        return redirect()->route('admin.activities.show', $activity->id)
            ->with('success', 'Activity updated successfully.');
    }

    /**
     * Delete activity.
     */
    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        
        DB::transaction(function () use ($activity) {
            // Delete featured image
            if ($activity->featured_image) {
                Storage::disk('public')->delete($activity->featured_image);
            }
            
            // Delete reminders
            EventReminder::where('activity_id', $activity->id)->delete();
            
            // Delete attendance records
            Attendance::where('activity_id', $activity->id)->delete();
            
            $activity->delete();
        });

        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity deleted successfully.');
    }

    /**
     * Register member for event.
     */
    public function registerMember(Request $request, $activityId)
    {
        $activity = Activity::findOrFail($activityId);
        
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'notes' => 'nullable|string',
        ]);

        $member = Member::findOrFail($request->member_id);

        // Check if already registered
        $existing = Attendance::where('activity_id', $activityId)
            ->where('member_id', $request->member_id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Member already registered for this event.');
        }

        // Check capacity
        $registeredCount = Attendance::where('activity_id', $activityId)
            ->whereIn('status', ['registered', 'attended'])
            ->count();

        $status = 'registered';
        if ($activity->max_participants && $registeredCount >= $activity->max_participants) {
            if ($activity->allow_waiting_list) {
                $status = 'waiting';
            } else {
                return redirect()->back()->with('error', 'Event is at full capacity.');
            }
        }

        DB::transaction(function () use ($activity, $member, $status, $request) {
            $attendance = Attendance::create([
                'activity_id' => $activity->id,
                'member_id' => $member->id,
                'status' => $status,
                'registered_at' => now(),
                'notes' => $request->notes,
            ]);

            // Update participants list
            $participants = json_decode($activity->participants ?? '[]', true);
            $participants[] = $member->id;
            $activity->update(['participants' => json_encode(array_unique($participants))]);

            // Send confirmation SMS
            $this->sendRegistrationConfirmation($member, $activity, $status);
        });

        $message = $status === 'waiting' 
            ? 'Member added to waiting list successfully.'
            : 'Member registered successfully.';

        return redirect()->back()->with('success', $message);
    }

    /**
     * Mark member attendance.
     */
    public function markAttendance(Request $request, $activityId)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'method' => 'required|in:qr_code,manual,rfid',
        ]);

        $attendance = Attendance::where('activity_id', $activityId)
            ->where('member_id', $request->member_id)
            ->first();

        if (!$attendance) {
            // Create new attendance record if not registered
            $attendance = Attendance::create([
                'activity_id' => $activityId,
                'member_id' => $request->member_id,
                'status' => 'attended',
                'registered_at' => now(),
                'checked_in_at' => now(),
                'check_in_method' => $request->method,
            ]);
        } else {
            $attendance->update([
                'status' => 'attended',
                'checked_in_at' => now(),
                'check_in_method' => $request->method,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Attendance marked successfully.',
            'attendance' => $attendance->load('member')
        ]);
    }

    /**
     * Bulk mark attendance.
     */
    public function bulkAttendance(Request $request, $activityId)
    {
        $request->validate([
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:members,id',
        ]);

        $count = 0;
        foreach ($request->member_ids as $memberId) {
            $attendance = Attendance::updateOrCreate(
                [
                    'activity_id' => $activityId,
                    'member_id' => $memberId,
                ],
                [
                    'status' => 'attended',
                    'checked_in_at' => now(),
                    'check_in_method' => 'manual',
                    'registered_at' => now(),
                ]
            );
            $count++;
        }

        return redirect()->back()->with('success', "Attendance marked for {$count} members.");
    }

    /**
     * Export attendance list.
     */
    public function exportAttendance($activityId)
    {
        $activity = Activity::findOrFail($activityId);
        $attendances = Attendance::with('member')
            ->where('activity_id', $activityId)
            ->orderBy('status')
            ->orderBy('registered_at')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="attendance-' . $activity->id . '-' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($activity, $attendances) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'Event: ' . $activity->title,
                'Date: ' . $activity->date->format('d/m/Y'),
                'Venue: ' . $activity->venue
            ]);
            
            fputcsv($file, []); // Empty row
            
            fputcsv($file, [
                'Member Name',
                'Membership No',
                'Phone',
                'Status',
                'Registered At',
                'Checked In At',
                'Check-in Method',
                'Notes'
            ]);

            // Data
            foreach ($attendances as $attendance) {
                fputcsv($file, [
                    $attendance->member->first_name . ' ' . $attendance->member->last_name,
                    $attendance->member->membership_number,
                    $attendance->member->phone_number,
                    ucfirst($attendance->status),
                    $attendance->registered_at->format('d/m/Y H:i'),
                    $attendance->checked_in_at ? $attendance->checked_in_at->format('d/m/Y H:i') : 'N/A',
                    $attendance->check_in_method ?? 'N/A',
                    $attendance->notes ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Submit event feedback.
     */
    public function submitFeedback(Request $request, $activityId, $attendanceId)
    {
        $attendance = Attendance::where('activity_id', $activityId)
            ->where('id', $attendanceId)
            ->firstOrFail();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'required|string',
            'suggestions' => 'nullable|string',
        ]);

        $feedback = [
            'rating' => $request->rating,
            'feedback' => $request->feedback,
            'suggestions' => $request->suggestions,
            'submitted_at' => now()->toDateTimeString(),
        ];

        $attendance->update([
            'rating' => $request->rating,
            'feedback' => json_encode($feedback),
        ]);

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }

    /**
     * Send event reminders.
     */
    public function sendReminders($activityId)
    {
        $activity = Activity::with('attendances.member')
            ->where('status', 'published')
            ->where('date', '>=', now())
            ->findOrFail($activityId);

        $recipients = Attendance::where('activity_id', $activityId)
            ->whereIn('status', ['registered', 'attended'])
            ->with('member')
            ->get();

        $sent = 0;
        foreach ($recipients as $attendance) {
            $member = $attendance->member;
            $message = $this->smsTemplate->meetingReminderMessage($member, $activity);
            
            $result = $this->smsService->send($member->phone_number, $message);
            
            if ($result['success']) {
                $sent++;
                
                // Log reminder
                EventReminder::create([
                    'activity_id' => $activity->id,
                    'type' => 'sms',
                    'schedule' => 'custom',
                    'message' => $message,
                    'is_sent' => true,
                    'scheduled_at' => now(),
                    'sent_at' => now(),
                    'recipients' => json_encode([$member->id]),
                ]);
            }
        }

        return redirect()->back()->with('success', "Reminders sent to {$sent} participants.");
    }

    /**
     * Cancel event.
     */
    public function cancel($id)
    {
        $activity = Activity::findOrFail($id);
        
        DB::transaction(function () use ($activity) {
            $activity->update(['status' => 'cancelled']);
            
            // Notify registered members
            $this->sendCancellationNotifications($activity);
        });

        return redirect()->route('admin.activities.show', $activity->id)
            ->with('success', 'Event has been cancelled and members notified.');
    }

    /**
     * Complete event.
     */
    public function complete($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->update(['status' => 'completed']);

        return redirect()->route('admin.activities.show', $activity->id)
            ->with('success', 'Event marked as completed.');
    }

    /**
     * Duplicate event.
     */
    public function duplicate($id)
    {
        $original = Activity::findOrFail($id);
        
        $newActivity = $original->replicate();
        $newActivity->title = $original->title . ' (Copy)';
        $newActivity->status = 'draft';
        $newActivity->date = now()->addWeek();
        $newActivity->participants = json_encode([]);
        $newActivity->waiting_list = json_encode([]);
        $newActivity->attendance = json_encode([]);
        $newActivity->save();

        return redirect()->route('admin.activities.edit', $newActivity->id)
            ->with('success', 'Event duplicated successfully. Please update the details.');
    }

    /**
     * Get calendar events.
     */
    private function getCalendarEvents(Request $request)
    {
        $start = $request->get('start', now()->startOfMonth()->format('Y-m-d'));
        $end = $request->get('end', now()->endOfMonth()->format('Y-m-d'));

        $activities = Activity::with(['category', 'attendances'])
            ->whereBetween('date', [$start, $end])
            ->where('status', 'published')
            ->get();

        $events = [];
        foreach ($activities as $activity) {
            $registeredCount = $activity->attendances()
                ->whereIn('status', ['registered', 'attended'])
                ->count();

            $events[] = [
                'id' => $activity->id,
                'title' => $activity->title,
                'start' => $activity->date->format('Y-m-d') . 'T' . $activity->start_time->format('H:i:s'),
                'end' => $activity->date->format('Y-m-d') . 'T' . $activity->end_time->format('H:i:s'),
                'color' => $activity->category->color ?? '#0ea5e9',
                'textColor' => '#ffffff',
                'url' => route('admin.activities.show', $activity->id),
                'extendedProps' => [
                    'venue' => $activity->venue,
                    'type' => $activity->activity_type,
                    'registered' => $registeredCount,
                    'capacity' => $activity->max_participants,
                    'status' => $activity->status,
                ]
            ];
        }

        return $events;
    }

    /**
     * Schedule automatic reminders.
     */
    private function scheduleReminders($activity)
    {
        $reminderTimes = [
            ['schedule' => '1_day_before', 'minutes' => 24 * 60],
            ['schedule' => '2_hours_before', 'minutes' => 120],
            ['schedule' => '30_min_before', 'minutes' => 30],
        ];

        foreach ($reminderTimes as $reminder) {
            $scheduledAt = Carbon::parse($activity->date->format('Y-m-d') . ' ' . $activity->start_time->format('H:i:s'))
                ->subMinutes($reminder['minutes']);

            if ($scheduledAt->isFuture()) {
                EventReminder::create([
                    'activity_id' => $activity->id,
                    'type' => 'sms',
                    'schedule' => $reminder['schedule'],
                    'message' => $this->generateReminderMessage($activity, $reminder['schedule']),
                    'scheduled_at' => $scheduledAt,
                    'is_sent' => false,
                ]);
            }
        }
    }

    /**
     * Generate reminder message.
     */
    private function generateReminderMessage($activity, $schedule)
    {
        $timeText = match($schedule) {
            '1_day_before' => 'tomorrow',
            '2_hours_before' => 'in 2 hours',
            '30_min_before' => 'in 30 minutes',
            default => 'soon',
        };

        return "REMINDER: {$activity->title} is {$timeText} at {$activity->venue}. Time: {$activity->start_time->format('h:i A')}. We look forward to seeing you! - Amka Mama Vision";
    }

    /**
     * Send registration confirmation.
     */
    private function sendRegistrationConfirmation($member, $activity, $status)
    {
        if ($status === 'waiting') {
            $message = "Dear {$member->first_name}, you have been added to the waiting list for {$activity->title}. We'll notify you if a spot becomes available. - Amka Mama Vision";
        } else {
            $message = "Dear {$member->first_name}, you are registered for {$activity->title} on {$activity->date->format('l, d/m/Y')} at {$activity->start_time->format('h:i A')}, {$activity->venue}. Thank you!";
        }

        return $this->smsService->send($member->phone_number, $message);
    }

    /**
     * Send cancellation notifications.
     */
    private function sendCancellationNotifications($activity)
    {
        $attendances = Attendance::where('activity_id', $activity->id)
            ->with('member')
            ->get();

        foreach ($attendances as $attendance) {
            $member = $attendance->member;
            $message = "Dear {$member->first_name}, unfortunately {$activity->title} scheduled for {$activity->date->format('d/m/Y')} has been CANCELLED. We apologize for any inconvenience. - Amka Mama Vision";
            
            $this->smsService->send($member->phone_number, $message);
        }
    }

    /**
     * Calculate average attendance.
     */
    private function calculateAverageAttendance()
    {
        $activities = Activity::where('status', 'completed')->get();
        if ($activities->isEmpty()) return 0;

        $total = 0;
        foreach ($activities as $activity) {
            $total += $activity->attendances()->where('status', 'attended')->count();
        }

        return round($total / $activities->count(), 1);
    }
}