<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RegistrationController extends Controller
{
    /**
     * Show the multi-step registration form
     */
    public function create()
    {
        $counties = $this->getKenyanCounties();
        $educationLevels = [
            'none' => 'No Formal Education',
            'primary' => 'Primary School',
            'secondary' => 'Secondary School',
            'certificate' => 'Certificate',
            'diploma' => 'Diploma',
            'degree' => 'Degree',
            'postgraduate' => 'Postgraduate'
        ];

        $occupations = [
            'farmer' => 'Farmer',
            'tailor' => 'Tailor',
            'trader' => 'Trader/Small Business',
            'teacher' => 'Teacher',
            'housewife' => 'Housewife',
            'casual' => 'Casual Labourer',
            'unemployed' => 'Unemployed',
            'other' => 'Other'
        ];

        $skills = [
            'tailoring' => 'Tailoring/Sewing',
            'farming' => 'Farming',
            'business' => 'Business Management',
            'catering' => 'Catering/Food Processing',
            'beauty' => 'Beauty & Hairdressing',
            'craft' => 'Handicrafts',
            'digital' => 'Digital Skills',
            'none' => 'No Formal Skills'
        ];

        $registrationFee = Setting::where('key', 'registration_fee')->value('value') ?? 500;

        return view('frontend.registration.create', compact(
            'counties', 
            'educationLevels', 
            'occupations', 
            'skills',
            'registrationFee'
        ));
    }

    /**
     * Store registration data and create member
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // Personal Information
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'national_id' => 'required|string|unique:members,national_id|max:20',
            'date_of_birth' => 'required|date|before:18 years ago',
            'phone_number' => 'required|string|unique:members,phone_number|max:15',
            'email' => 'nullable|email|unique:members,email|max:255',

            // Location Information
            'county' => 'required|string',
            'sub_county' => 'required|string|max:255',
            'ward' => 'required|string|max:255',
            'village' => 'required|string|max:255',

            // Personal Details
            'occupation' => 'required|string',
            'marital_status' => 'required|in:single,married,divorced,widowed',
            'number_of_children' => 'required|integer|min:0|max:20',
            'education_level' => 'required|string',
            'disability_status' => 'required|string',
            'skills' => 'required|array',
            'is_teen_mother' => 'sometimes|boolean',

            // Next of Kin
            'next_of_kin_name' => 'required|string|max:255',
            'next_of_kin_phone' => 'required|string|max:15',
            'next_of_kin_relationship' => 'required|string|max:255',

            // Emergency Contact
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:15',
            'emergency_contact_relationship' => 'required|string|max:255',

            // Programme Selection
            'programmes' => 'required|array|min:1',
            'programmes.*' => 'in:tailoring,agribusiness,teen_support,advocacy',

            // MPESA Transaction
            'transaction_code' => 'required|string|unique:payments,transaction_id|max:20',
            'phone_payment' => 'required|string|max:15',

            // Terms
            'terms' => 'required|accepted'
        ], [
            'date_of_birth.before' => 'You must be at least 18 years old to register.',
            'transaction_code.unique' => 'This MPESA transaction code has already been used.',
            'terms.accepted' => 'You must accept the terms and conditions.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please correct the errors below.');
        }

        try {
            DB::beginTransaction();

            // Generate membership number
            $membershipNumber = $this->generateMembershipNumber();

            // Create member
            $member = Member::create([
                'membership_number' => $membershipNumber,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'national_id' => $request->national_id,
                'date_of_birth' => $request->date_of_birth,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'county' => $request->county,
                'sub_county' => $request->sub_county,
                'ward' => $request->ward,
                'village' => $request->village,
                'occupation' => $request->occupation,
                'marital_status' => $request->marital_status,
                'number_of_children' => $request->number_of_children,
                'education_level' => $request->education_level,
                'disability_status' => $request->disability_status,
                'skills' => json_encode($request->skills),
               // 'is_teen_mother' => $request->has('is_teen_mother'),
                'next_of_kin_name' => $request->next_of_kin_name,
                'next_of_kin_phone' => $request->next_of_kin_phone,
                'next_of_kin_relationship' => $request->next_of_kin_relationship,
                'emergency_contact_name' => $request->emergency_contact_name,
                'emergency_contact_phone' => $request->emergency_contact_phone,
                'emergency_contact_relationship' => $request->emergency_contact_relationship,
                'programmes' => json_encode($request->programmes),
                'status' => 'pending',
                'registration_date' => now(),
            ]);

            // Create payment record
            $registrationFee = Setting::where('key', 'registration_fee')->value('value') ?? 500;

            Payment::create([
                'member_id' => $member->id,
                'transaction_id' => $request->transaction_code,
                'amount' => $registrationFee,
                'phone_number' => $request->phone_payment,
                'payment_method' => 'mpesa',
                'type' => 'registration',
                'status' => 'pending',
                'payment_date' => now(),
            ]);

            DB::commit();

            return redirect()->route('registration.success', $member)
                ->with('success', 'Registration successful! Your membership number is ' . $membershipNumber);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Registration failed. Please try again. Error: ' . $e->getMessage());
        }
    }

    /**
     * Show registration success page
     */
    public function success(Member $member)
    {
        $payment = Payment::where('member_id', $member->id)->first();
        return view('frontend.registration.success', compact('member', 'payment'));
    }

    /**
     * Show verification page
     */
    public function verify(Member $member)
    {
        return view('frontend.registration.verify', compact('member'));
    }

    /**
     * Send verification code
     */
    public function sendVerification(Request $request, Member $member)
    {
        // Generate and send verification code via SMS/Email
        // This would integrate with an SMS service

        return back()->with('success', 'Verification code sent successfully.');
    }

    /**
     * Generate unique membership number
     */
    private function generateMembershipNumber()
    {
        $year = date('Y');
        $lastMember = Member::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastMember) {
            $lastNumber = intval(substr($lastMember->membership_number, -4));
            $sequence = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $sequence = '0001';
        }

        return 'AMV' . $year . $sequence;
    }

    /**
     * Get Kenyan counties
     */
    private function getKenyanCounties()
    {
        return [
            'Mombasa', 'Kwale', 'Kilifi', 'Tana River', 'Lamu', 'Taita Taveta',
            'Garissa', 'Wajir', 'Mandera', 'Marsabit', 'Isiolo', 'Meru',
            'Tharaka Nithi', 'Embu', 'Kitui', 'Machakos', 'Makueni', 'Nyandarua',
            'Nyeri', 'Kirinyaga', 'Muranga', 'Kiambu', 'Turkana', 'West Pokot',
            'Samburu', 'Trans Nzoia', 'Uasin Gishu', 'Elgeyo Marakwet', 'Nandi',
            'Baringo', 'Laikipia', 'Nakuru', 'Narok', 'Kajiado', 'Kericho',
            'Bomet', 'Kakamega', 'Vihiga', 'Bungoma', 'Busia', 'Siaya',
            'Kisumu', 'Homa Bay', 'Migori', 'Kisii', 'Nyamira', 'Nairobi'
        ];
    }
}