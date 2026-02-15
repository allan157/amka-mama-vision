<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('frontend.contact');
    }

    public function submitForm(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string',
            'message' => 'required|string'
        ]);

        // Prepare email data
        $emailData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone ?? 'Not provided',
            'subject' => $this->getSubjectText($request->subject),
            'user_message' => $request->message,
            'ip_address' => $request->ip()
        ];

        try {
            // Send email to info@amkamamavision.org
            Mail::send('emails.contact', $emailData, function ($message) use ($request) {
                $message->to('info@amkamamavision.org')
                        ->subject('New Contact Form Submission: ' . $this->getSubjectText($request->subject))
                        ->replyTo($request->email, $request->name);
            });

            // Optional: Send auto-reply to the user
            Mail::send('emails.contact-auto-reply', ['name' => $request->name], function ($message) use ($request) {
                $message->to($request->email, $request->name)
                        ->subject('Thank You for Contacting Amka Mama Vision');
            });

            // Redirect back with success message
            return redirect()->back()->with('success', 'Thank you for your message! We\'ll get back to you within 24-48 hours.');
            
        } catch (\Exception $e) {
            // Log the error
            \Log::error('Contact form error: ' . $e->getMessage());
            
            // Redirect back with error message
            return redirect()->back()->with('error', 'Sorry, there was a problem sending your message. Please try again or call us directly.');
        }
    }

    private function getSubjectText($subjectKey)
    {
        $subjects = [
            'general' => 'General Inquiry',
            'programs' => 'Program Information',
            'partnership' => 'Partnership Opportunities',
            'donate' => 'Donation Support',
            'volunteer' => 'Volunteer Inquiry',
            'other' => 'Other'
        ];

        return $subjects[$subjectKey] ?? 'General Inquiry';
    }
}