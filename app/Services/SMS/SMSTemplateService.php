<?php

namespace App\Services\SMS;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Activity;

class SMSTemplateService
{
    /**
     * Welcome message for new members
     */
    public function welcomeMessage(Member $member): string
    {
        return "Dear {$member->first_name}, welcome to Amka Mama Vision! Your membership application has been received and is pending approval. We'll notify you once verified. Thank you for joining us!";
    }

    /**
     * Membership approval message
     */
    public function approvalMessage(Member $member): string
    {
        return "CONGRATULATIONS {$member->first_name}! Your Amka Mama Vision membership has been APPROVED. Your membership number is {$member->membership_number}. Welcome to the family! For inquiries, call 07XX-XXX-XXX.";
    }

    /**
     * Membership rejection message
     */
    public function rejectionMessage(Member $member, string $reason): string
    {
        return "Dear {$member->first_name}, your Amka Mama Vision membership application has been REJECTED. Reason: {$reason}. Please contact us on 07XX-XXX-XXX for clarification.";
    }

    /**
     * Payment verification message
     */
    public function paymentVerifiedMessage(Member $member, Payment $payment): string
    {
        $type = ucfirst($payment->type);
        return "Dear {$member->first_name}, your {$type} payment of KES " . number_format($payment->amount) . " has been VERIFIED. Receipt No: {$payment->receipt_number}. Thank you for your contribution!";
    }

    /**
     * Payment failed message
     */
    public function paymentFailedMessage(Member $member, Payment $payment, string $reason): string
    {
        return "Dear {$member->first_name}, your payment of KES " . number_format($payment->amount) . " (Ref: {$payment->transaction_id}) could not be verified. Reason: {$reason}. Please contact us on 07XX-XXX-XXX.";
    }

    /**
     * Meeting reminder message
     */
    public function meetingReminderMessage(Member $member, Activity $activity): string
    {
        $date = $activity->date->format('l, d/m/Y');
        $time = $activity->start_time->format('h:i A');
        $venue = $activity->venue;
        
        return "REMINDER: {$activity->title} on {$date} at {$time}, {$venue}. Your attendance is important! - Amka Mama Vision";
    }

    /**
     * Contribution reminder message
     */
    public function contributionReminderMessage(Member $member, float $amount, string $month): string
    {
        return "Dear {$member->first_name}, this is a reminder for your {$month} contribution of KES " . number_format($amount) . ". Please make payment via MPESA Paybill 12345, Account AMKA-MAMA. Thank you!";
    }

    /**
     * Birthday wish message
     */
    public function birthdayWishMessage(Member $member): string
    {
        return "🎉 Happy Birthday {$member->first_name}! Amka Mama Vision celebrates you today. May your year be filled with joy and success! 🎂🎈";
    }

    /**
     * Suspension notification
     */
    public function suspensionMessage(Member $member, string $reason): string
    {
        return "Dear {$member->first_name}, your Amka Mama Vision membership has been SUSPENDED. Reason: {$reason}. Please contact the admin for more information.";
    }

    /**
     * Reactivation notification
     */
    public function reactivationMessage(Member $member): string
    {
        return "Dear {$member->first_name}, your Amka Mama Vision membership has been REACTIVATED. Welcome back! Please ensure all dues are up to date. Contact 07XX-XXX-XXX for assistance.";
    }

    /**
     * Event announcement
     */
    public function eventAnnouncementMessage(string $eventName, string $date, string $time, string $venue): string
    {
        return "ANNOUNCEMENT: {$eventName} on {$date} at {$time}, {$venue}. All members are encouraged to attend! - Amka Mama Vision";
    }

    /**
     * Bulk SMS to all members
     */
    public function bulkMessageToAll(string $message): array
    {
        $members = Member::where('status', 'active')->get();
        $recipients = [];

        foreach ($members as $member) {
            $recipients[] = [
                'phone' => $member->phone_number,
                'message' => "Dear {$member->first_name}, {$message}"
            ];
        }

        return $recipients;
    }

    /**
     * SMS to specific group (by county, status, etc.)
     */
    public function bulkMessageToGroup(string $group, string $value, string $message): array
    {
        $query = Member::where('status', 'active');
        
        switch ($group) {
            case 'county':
                $query->where('county', $value);
                break;
            case 'membership_type':
                $query->where('membership_type', $value);
                break;
            case 'marital_status':
                $query->where('marital_status', $value);
                break;
        }

        $members = $query->get();
        $recipients = [];

        foreach ($members as $member) {
            $recipients[] = [
                'phone' => $member->phone_number,
                'message' => "Dear {$member->first_name}, {$message}"
            ];
        }

        return $recipients;
    }
}