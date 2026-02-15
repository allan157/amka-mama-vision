<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SMS\SMSServiceInterface;
use App\Services\SMS\SMSTemplateService;
use App\Models\Member;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SMSController extends Controller
{
    protected $smsService;
    protected $templateService;

    public function __construct(SMSServiceInterface $smsService, SMSTemplateService $templateService)
    {
        $this->smsService = $smsService;
        $this->templateService = $templateService;
    }

    /**
     * Show SMS dashboard
     */
    public function index()
    {
        $stats = [
            'balance' => $this->smsService->getBalance(),
            'active_members' => Member::where('status', 'active')->count(),
            'members_with_phone' => Member::whereNotNull('phone_number')->count(),
            'recent_sms' => $this->getRecentSMS(),
        ];

        $counties = Member::distinct('county')->pluck('county');
        $membershipTypes = ['regular', 'associate', 'honorary'];

        return view('admin.sms.index', compact('stats', 'counties', 'membershipTypes'));
    }

    /**
     * Send single SMS
     */
    public function sendSingle(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|regex:/^[0-9]{10}$/',
            'message' => 'required|string|max:160',
        ]);

        $result = $this->smsService->send($request->phone_number, $request->message);

        if ($result['success']) {
            // Log the SMS
            DB::table('sms_logs')->insert([
                'phone_number' => $request->phone_number,
                'message' => $request->message,
                'status' => 'sent',
                'message_id' => $result['message_id'] ?? null,
                'sent_by' => auth()->id(),
                'sent_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'SMS sent successfully (DEMO MODE). Check storage/logs/sms-*.log');
        }

        return redirect()->back()->with('error', 'Failed to send SMS.');
    }

    /**
     * Send bulk SMS
     */
    public function sendBulk(Request $request)
    {
        $request->validate([
            'recipients' => 'required|in:all,county,membership_type,custom',
            'message' => 'required|string|max:160',
            'county' => 'required_if:recipients,county|string',
            'membership_type' => 'required_if:recipients,membership_type|string',
            'phone_numbers' => 'required_if:recipients,custom|string',
        ]);

        $phoneNumbers = [];
        $memberCount = 0;

        switch ($request->recipients) {
            case 'all':
                $members = Member::where('status', 'active')->get();
                $phoneNumbers = $members->pluck('phone_number')->toArray();
                $memberCount = count($phoneNumbers);
                break;
                
            case 'county':
                $members = Member::where('status', 'active')
                    ->where('county', $request->county)
                    ->get();
                $phoneNumbers = $members->pluck('phone_number')->toArray();
                $memberCount = count($phoneNumbers);
                break;
                
            case 'membership_type':
                $members = Member::where('status', 'active')
                    ->where('membership_type', $request->membership_type)
                    ->get();
                $phoneNumbers = $members->pluck('phone_number')->toArray();
                $memberCount = count($phoneNumbers);
                break;
                
            case 'custom':
                $phoneNumbers = array_map('trim', explode(',', $request->phone_numbers));
                $memberCount = count($phoneNumbers);
                break;
        }

        if (empty($phoneNumbers)) {
            return redirect()->back()->with('error', 'No recipients found.');
        }

        $result = $this->smsService->sendBulk($phoneNumbers, $request->message);

        // Log bulk SMS
        foreach ($phoneNumbers as $phoneNumber) {
            DB::table('sms_logs')->insert([
                'phone_number' => $phoneNumber,
                'message' => $request->message,
                'status' => 'sent',
                'message_id' => $result['message_id'] ?? null,
                'sent_by' => auth()->id(),
                'sent_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 
            "Bulk SMS sent to {$memberCount} recipients (DEMO MODE). Check storage/logs/sms-*.log"
        );
    }

    /**
     * Send personalized messages
     */
    public function sendPersonalized(Request $request)
    {
        $request->validate([
            'messages' => 'required|json',
        ]);

        $recipients = json_decode($request->messages, true);
        $result = $this->smsService->sendPersonalized($recipients);

        return redirect()->back()->with('success', 
            "Personalized messages sent to " . count($recipients) . " recipients (DEMO MODE)."
        );
    }

    /**
     * Send birthday wishes to members born this month
     */
    public function sendBirthdayWishes()
    {
        $members = Member::where('status', 'active')
            ->whereMonth('date_of_birth', now()->month)
            ->whereDay('date_of_birth', now()->day)
            ->get();

        $sent = 0;
        foreach ($members as $member) {
            $message = $this->templateService->birthdayWishMessage($member);
            $result = $this->smsService->send($member->phone_number, $message);
            
            if ($result['success']) {
                $sent++;
                
                // Log birthday SMS
                DB::table('sms_logs')->insert([
                    'phone_number' => $member->phone_number,
                    'message' => $message,
                    'status' => 'sent',
                    'message_id' => $result['message_id'] ?? null,
                    'sent_by' => auth()->id(),
                    'sent_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->back()->with('success', 
            "Birthday wishes sent to {$sent} members (DEMO MODE)."
        );
    }

    /**
     * Send meeting reminders
     */
    public function sendMeetingReminder(Request $request, $activityId)
    {
        $activity = Activity::findOrFail($activityId);
        
        // Get participants
        $participantIds = json_decode($activity->participants ?? '[]', true);
        $members = Member::whereIn('id', $participantIds)
            ->where('status', 'active')
            ->get();

        $sent = 0;
        foreach ($members as $member) {
            $message = $this->templateService->meetingReminderMessage($member, $activity);
            $result = $this->smsService->send($member->phone_number, $message);
            
            if ($result['success']) {
                $sent++;
            }
        }

        return redirect()->back()->with('success', 
            "Meeting reminders sent to {$sent} participants (DEMO MODE)."
        );
    }

    /**
     * Check SMS balance
     */
    public function checkBalance()
    {
        $balance = $this->smsService->getBalance();

        return response()->json([
            'success' => true,
            'balance' => $balance,
            'currency' => 'KES',
            'demo_mode' => config('services.sms.demo_mode', true),
        ]);
    }

    /**
     * View SMS logs
     */
    public function logs()
    {
        $logs = DB::table('sms_logs')
            ->orderBy('sent_at', 'desc')
            ->paginate(20);

        return view('admin.sms.logs', compact('logs'));
    }

    /**
     * Get recent SMS from log file
     */
    protected function getRecentSMS()
    {
        $logFile = storage_path('logs/sms-' . date('Y-m-d') . '.log');
        
        if (!file_exists($logFile)) {
            return [];
        }

        $lines = file($logFile);
        $recent = array_slice($lines, -10);
        
        $messages = [];
        foreach ($recent as $line) {
            if (preg_match('/\[(.*?)\] DEMO MODE - To: (.*?) - Message: (.*)/', $line, $matches)) {
                $messages[] = [
                    'timestamp' => $matches[1],
                    'phone' => $matches[2],
                    'message' => $matches[3],
                ];
            }
        }

        return array_reverse($messages);
    }

    /**
     * Test SMS service
     */
    public function test(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|regex:/^[0-9]{10}$/',
        ]);

        $testMessage = "This is a test message from Amka Mama Vision SMS system. Time: " . now()->format('H:i:s');
        $result = $this->smsService->send($request->phone_number, $testMessage);

        if ($result['success']) {
            return redirect()->back()->with('success', 
                "Test SMS sent successfully! Check storage/logs/sms-" . date('Y-m-d') . ".log to view."
            );
        }

        return redirect()->back()->with('error', 'Failed to send test SMS.');
    }
}