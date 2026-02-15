<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Activity;
use App\Models\Contribution;
use App\Services\SMSService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class MemberController extends Controller
{
    /**
     * Display a listing of members.
     */
    public function index(Request $request)
    {
        $query = Member::query();

        // Search filter
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('membership_number', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('national_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Membership type filter
        if ($request->has('membership_type') && !empty($request->membership_type)) {
            $query->where('membership_type', $request->membership_type);
        }

        // County filter
        if ($request->has('county') && !empty($request->county)) {
            $query->where('county', $request->county);
        }

        // Date range filter
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Sorting
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $members = $query->with('payments')->paginate(15)->withQueryString();

        // Get statistics for filters
        $counties = Member::distinct('county')->pluck('county');
        $statusCounts = [
            'pending' => Member::where('status', 'pending')->count(),
            'active' => Member::where('status', 'active')->count(),
            'suspended' => Member::where('status', 'suspended')->count(),
            'inactive' => Member::where('status', 'inactive')->count(),
        ];

        return view('admin.members.index', compact('members', 'counties', 'statusCounts'));
    }

    /**
     * Show member details.
     */
    public function show($id)
    {
        $member = Member::with(['payments' => function($query) {
            $query->latest();
        }, 'contributions' => function($query) {
            $query->latest();
        }])->findOrFail($id);

        // Get member statistics
        $stats = [
            'total_payments' => $member->payments->sum('amount'),
            'payment_count' => $member->payments->count(),
            'last_payment' => $member->payments()->latest()->first(),
            'total_contributions' => $member->contributions->sum('amount'),
            'contributions_count' => $member->contributions->count(),
            'outstanding_balance' => $this->calculateOutstandingBalance($member),
            'attendance_rate' => $this->calculateAttendanceRate($member),
            'member_since_days' => $member->created_at->diffInDays(now()),
        ];

        // Payment history
        $payments = $member->payments()->latest()->paginate(10);

        // Activity participation
        $activities = Activity::whereJsonContains('participants', (string) $member->id)
            ->orWhereJsonContains('participants', $member->id)
            ->latest()
            ->paginate(10);

        return view('admin.members.show', compact('member', 'stats', 'payments', 'activities'));
    }

    /**
     * Show form for editing member.
     */
    public function edit($id)
    {
        $member = Member::findOrFail($id);
        return view('admin.members.edit', compact('member'));
    }

    /**
     * Update member information.
     */
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'phone_number' => 'required|string|regex:/^[0-9]{10}$/|unique:members,phone_number,' . $id,
            'email' => 'nullable|email|unique:members,email,' . $id,
            'county' => 'required|string|max:255',
            'sub_county' => 'required|string|max:255',
            'ward' => 'required|string|max:255',
            'village' => 'required|string|max:255',
            'marital_status' => 'required|in:single,married,divorced,widowed',
            'number_of_children' => 'required|integer|min:0',
            'next_of_kin_name' => 'required|string|max:255',
            'next_of_kin_phone' => 'required|string|regex:/^[0-9]{10}$/',
            'next_of_kin_relationship' => 'required|string|max:255',
            'occupation' => 'required|string|max:255',
            'education_level' => 'required|string',
            'disability_status' => 'required|string',
            'membership_type' => 'required|in:regular,associate,honorary',
            'status' => 'required|in:pending,active,suspended,inactive',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($member->photo_path) {
                Storage::disk('public')->delete($member->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('members/photos', 'public');
        }

        $member->update($validated);

        return redirect()->route('admin.members.show', $member->id)
            ->with('success', 'Member information updated successfully.');
    }

    /**
     * Verify member payment and approve.
     */
    public function verifyPayment(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        $payment = $member->payments()->where('type', 'registration')->latest()->first();

        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($member, $payment, $request) {
            // Update member status
            $member->update([
                'status' => 'active',
                'approval_date' => now(),
                'approved_by' => auth()->id(),
                'notes' => $request->notes ? $member->notes . "\n" . $request->notes : $member->notes,
            ]);

            // Update payment status
            if ($payment) {
                $payment->update([
                    'status' => 'completed',
                    'verified_at' => now(),
                    'verified_by' => auth()->id(),
                    'verification_notes' => $request->notes,
                ]);
            }

            // Send SMS notification
            $this->sendApprovalSMS($member);
        });

        return redirect()->back()->with('success', 'Member approved successfully. SMS notification sent.');
    }

    /**
     * Reject member registration.
     */
    public function reject(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'reason' => 'required|string|max:255',
            'additional_reason' => 'nullable|string|max:500',
        ]);

        $fullReason = $request->reason;
        if ($request->additional_reason) {
            $fullReason .= ": " . $request->additional_reason;
        }

        DB::transaction(function () use ($member, $fullReason) {
            $member->update([
                'status' => 'rejected',
                'rejection_reason' => $fullReason,
                'approved_by' => auth()->id(),
            ]);

            // Send rejection SMS
            $this->sendRejectionSMS($member, $fullReason);
        });

        return redirect()->back()->with('success', 'Member registration rejected. SMS notification sent.');
    }

    /**
     * Suspend member.
     */
    public function suspend(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $member->update([
            'status' => 'suspended',
            'notes' => $member->notes . "\n[SUSPENDED: " . now() . "] " . $request->reason,
        ]);

        // Send suspension SMS
        $this->sendSuspensionSMS($member, $request->reason);

        return redirect()->back()->with('success', 'Member suspended successfully.');
    }

    /**
     * Activate member.
     */
    public function activate($id)
    {
        $member = Member::findOrFail($id);
        
        $member->update([
            'status' => 'active',
            'notes' => $member->notes . "\n[REACTIVATED: " . now() . "]",
        ]);

        // Send activation SMS
        $this->sendActivationSMS($member);

        return redirect()->back()->with('success', 'Member activated successfully.');
    }

    /**
     * Export members list.
     */
    public function export(Request $request)
    {
        $query = Member::query();

        // Apply filters
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        if ($request->has('county') && !empty($request->county)) {
            $query->where('county', $request->county);
        }

        $members = $query->get();

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('admin.members.export-pdf', compact('members'));
            return $pdf->download('members-list-' . now()->format('Y-m-d') . '.pdf');
        }

        // CSV Export
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="members-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($members) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'Membership No',
                'Full Name',
                'National ID',
                'Phone',
                'Email',
                'County',
                'Status',
                'Registration Date',
                'Total Payments'
            ]);

            // Data
            foreach ($members as $member) {
                fputcsv($file, [
                    $member->membership_number,
                    $member->first_name . ' ' . $member->last_name,
                    $member->national_id,
                    $member->phone_number,
                    $member->email,
                    $member->county,
                    ucfirst($member->status),
                    $member->created_at->format('d/m/Y'),
                    number_format($member->payments->sum('amount'), 2),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Generate member ID card.
     */
    public function generateIdCard($id)
    {
        $member = Member::findOrFail($id);
        
        $pdf = Pdf::loadView('admin.members.id-card', compact('member'));
        return $pdf->download('id-card-' . $member->membership_number . '.pdf');
    }

    /**
     * Bulk operations on members.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,suspend,activate,delete,export',
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:members,id',
        ]);

        $members = Member::whereIn('id', $request->member_ids);

        switch ($request->action) {
            case 'approve':
                $members->update(['status' => 'active', 'approval_date' => now(), 'approved_by' => auth()->id()]);
                foreach ($members->get() as $member) {
                    $this->sendApprovalSMS($member);
                }
                $message = count($request->member_ids) . ' members approved successfully.';
                break;
                
            case 'reject':
                $members->update(['status' => 'rejected', 'rejection_reason' => 'Bulk rejection']);
                foreach ($members->get() as $member) {
                    $this->sendRejectionSMS($member, 'Bulk rejection');
                }
                $message = count($request->member_ids) . ' members rejected successfully.';
                break;
                
            case 'suspend':
                $members->update(['status' => 'suspended']);
                $message = count($request->member_ids) . ' members suspended successfully.';
                break;
                
            case 'activate':
                $members->update(['status' => 'active']);
                $message = count($request->member_ids) . ' members activated successfully.';
                break;
                
            case 'delete':
                foreach ($members->get() as $member) {
                    if ($member->photo_path) {
                        Storage::disk('public')->delete($member->photo_path);
                    }
                    if ($member->id_card_path) {
                        Storage::disk('public')->delete($member->id_card_path);
                    }
                    $member->delete();
                }
                $message = count($request->member_ids) . ' members deleted successfully.';
                break;
                
            case 'export':
                // Redirect to export with selected IDs
                return redirect()->route('admin.members.export', ['member_ids' => $request->member_ids]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Add contribution for member.
     */
    public function addContribution(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'contribution_type' => 'required|string',
            'month' => 'required|date_format:Y-m',
            'notes' => 'nullable|string',
        ]);

        $contribution = Contribution::create([
            'member_id' => $member->id,
            'amount' => $request->amount,
            'contribution_type' => $request->contribution_type,
            'month' => $request->month . '-01',
            'year' => date('Y', strtotime($request->month)),
            'due_date' => now()->addDays(30),
            'status' => 'paid',
            'payment_date' => now(),
            'recorded_by' => auth()->id(),
            'notes' => $request->notes,
        ]);

        // Record payment
        Payment::create([
            'member_id' => $member->id,
            'transaction_id' => 'CONTRIB-' . strtoupper(uniqid()),
            'amount' => $request->amount,
            'phone_number' => $member->phone_number,
            'payment_method' => 'cash',
            'type' => $request->contribution_type,
            'status' => 'completed',
            'description' => $request->contribution_type . ' contribution for ' . $request->month,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'payment_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Contribution added successfully.');
    }

    /**
     * Calculate outstanding balance.
     */
    private function calculateOutstandingBalance($member)
    {
        $totalDue = Contribution::where('member_id', $member->id)
            ->where('status', 'pending')
            ->sum('amount');
            
        return $totalDue;
    }

    /**
     * Calculate attendance rate.
     */
    private function calculateAttendanceRate($member)
    {
        $totalActivities = Activity::count();
        if ($totalActivities == 0) return 0;
        
        $attended = Activity::whereJsonContains('participants', (string) $member->id)->count();
        $attended += Activity::whereJsonContains('participants', $member->id)->count();
        
        return round(($attended / $totalActivities) * 100);
    }

    /**
     * Send SMS notifications.
     */
    private function sendApprovalSMS($member)
    {
        $message = "Dear {$member->first_name}, your Amka Mama Vision membership (No: {$member->membership_number}) has been APPROVED. Welcome to the family! Visit our office for your membership card. Contact 07XX-XXX-XXX for more info.";
        
        try {
            // Integrate with your SMS service
            // SMSService::send($member->phone_number, $message);
        } catch (\Exception $e) {
            \Log::error('SMS sending failed: ' . $e->getMessage());
        }
    }

    /**
 * Search members for check-in.
 */
public function search(Request $request)
{
    $query = $request->get('q');
    
    $members = Member::where('status', 'active')
        ->where(function($q) use ($query) {
            $q->where('first_name', 'like', "%{$query}%")
              ->orWhere('last_name', 'like', "%{$query}%")
              ->orWhere('membership_number', 'like', "%{$query}%")
              ->orWhere('phone_number', 'like', "%{$query}%")
              ->orWhere('national_id', 'like', "%{$query}%");
        })
        ->limit(10)
        ->get()
        ->map(function($member) {
            return [
                'id' => $member->id,
                'name' => $member->first_name . ' ' . $member->last_name,
                'membership_number' => $member->membership_number,
                'phone' => $member->phone_number,
                'initials' => substr($member->first_name, 0, 1) . substr($member->last_name, 0, 1)
            ];
        });
    
    return response()->json($members);
}

    private function sendRejectionSMS($member, $reason)
    {
        $message = "Dear {$member->first_name}, your Amka Mama Vision membership application has been REJECTED. Reason: {$reason}. Please contact 07XX-XXX-XXX for clarification.";
        
        try {
            // SMSService::send($member->phone_number, $message);
        } catch (\Exception $e) {
            \Log::error('SMS sending failed: ' . $e->getMessage());
        }
    }

    private function sendSuspensionSMS($member, $reason)
    {
        $message = "Dear {$member->first_name}, your Amka Mama Vision membership (No: {$member->membership_number}) has been SUSPENDED. Reason: {$reason}. Please contact the admin for more information.";
        
        try {
            // SMSService::send($member->phone_number, $message);
        } catch (\Exception $e) {
            \Log::error('SMS sending failed: ' . $e->getMessage());
        }
    }

    private function sendActivationSMS($member)
    {
        $message = "Dear {$member->first_name}, your Amka Mama Vision membership (No: {$member->membership_number}) has been REACTIVATED. Welcome back! Contact 07XX-XXX-XXX for any assistance.";
        
        try {
            // SMSService::send($member->phone_number, $message);
        } catch (\Exception $e) {
            \Log::error('SMS sending failed: ' . $e->getMessage());
        }
    }
}