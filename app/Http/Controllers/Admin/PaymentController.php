<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments.
     */
    public function index(Request $request)
    {
        $query = Payment::with('member');

        // Search filter
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhereHas('member', function($memberQuery) use ($search) {
                      $memberQuery->where('first_name', 'like', "%{$search}%")
                                  ->orWhere('last_name', 'like', "%{$search}%")
                                  ->orWhere('membership_number', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Type filter
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        // Date range filter
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }
        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        // Sorting
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $payments = $query->paginate(15)->withQueryString();

        // Get statistics
        $stats = [
            'total_payments' => Payment::sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'completed_payments' => Payment::where('status', 'completed')->count(),
            'failed_payments' => Payment::where('status', 'failed')->count(),
            'total_today' => Payment::whereDate('created_at', today())->sum('amount'),
            'pending_amount' => Payment::where('status', 'pending')->sum('amount'),
        ];

        return view('admin.payments.index', compact('payments', 'stats'));
    }

    /**
     * Show payment details.
     */
    public function show($id)
    {
        $payment = Payment::with('member')->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Verify payment manually.
     */
    public function verify(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $member = Member::find($payment->member_id);

        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($payment, $member, $request) {
            // Update payment status
            $payment->update([
                'status' => 'completed',
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'verification_notes' => $request->notes,
            ]);

            // If this is a registration payment, update member status
            if ($payment->type === 'registration' && $member && $member->status === 'pending') {
                $member->update([
                    'status' => 'active',
                    'approval_date' => now(),
                    'approved_by' => auth()->id(),
                ]);

                // Update member's transaction code if not set
                if (!$member->mpesa_transaction_code) {
                    $member->update([
                        'mpesa_transaction_code' => $payment->transaction_id
                    ]);
                }
            }
        });

        return redirect()->back()->with('success', 'Payment verified successfully.');
    }

    /**
     * Mark payment as failed.
     */
    public function fail(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $payment->update([
            'status' => 'failed',
            'verification_notes' => $request->reason,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Payment marked as failed.');
    }

    /**
     * Record manual payment (cash/cheque).
     */
    public function storeManual(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,cheque,bank_transfer,other',
            'type' => 'required|in:registration,monthly,special,loan,contribution',
            'payment_date' => 'required|date',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $member = Member::findOrFail($request->member_id);

        $payment = Payment::create([
            'member_id' => $request->member_id,
            'transaction_id' => $this->generateTransactionId($request->payment_method),
            'amount' => $request->amount,
            'phone_number' => $member->phone_number,
            'payment_method' => $request->payment_method,
            'type' => $request->type,
            'status' => 'completed',
            'description' => $request->notes,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'payment_date' => $request->payment_date,
            'receipt_number' => 'RCT-' . date('Y') . '-' . str_pad(Payment::count() + 1, 6, '0', STR_PAD_LEFT),
        ]);

        // If registration payment, approve member automatically
        if ($request->type === 'registration' && $member->status === 'pending') {
            $member->update([
                'status' => 'active',
                'approval_date' => now(),
                'approved_by' => auth()->id(),
            ]);
        }

        return redirect()->route('admin.payments.show', $payment->id)
            ->with('success', 'Manual payment recorded successfully.');
    }

    /**
     * Generate receipt for payment.
     */
    public function generateReceipt($id)
    {
        $payment = Payment::with('member')->findOrFail($id);
        
        // Generate PDF receipt
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.payments.receipt', compact('payment'));
        
        return $pdf->download('receipt-' . $payment->transaction_id . '.pdf');
    }

    /**
     * Export payments list.
     */
    public function export(Request $request)
    {
        $query = Payment::with('member');

        // Apply filters
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }
        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        $payments = $query->get();

        // CSV Export
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="payments-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'Transaction ID',
                'Member Name',
                'Membership No',
                'Phone',
                'Amount',
                'Type',
                'Method',
                'Status',
                'Payment Date',
                'Verified By',
                'Receipt No'
            ]);

            // Data
            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->transaction_id,
                    $payment->member ? $payment->member->first_name . ' ' . $payment->member->last_name : 'N/A',
                    $payment->member ? $payment->member->membership_number : 'N/A',
                    $payment->phone_number,
                    $payment->amount,
                    ucfirst($payment->type),
                    ucfirst(str_replace('_', ' ', $payment->payment_method)),
                    ucfirst($payment->status),
                    $payment->payment_date->format('d/m/Y H:i'),
                    $payment->verified_by ?? 'Pending',
                    $payment->receipt_number ?? 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Generate unique transaction ID.
     */
    private function generateTransactionId($method)
    {
        $prefix = match($method) {
            'cash' => 'CSH',
            'cheque' => 'CHQ',
            'bank_transfer' => 'BNK',
            'other' => 'OTH',
            default => 'PAY'
        };

        return $prefix . '-' . date('Ymd') . '-' . str_pad(Payment::count() + 1, 6, '0', STR_PAD_LEFT);
    }
}