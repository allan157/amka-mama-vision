<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class RegistrationWizard extends Component
{
    use WithFileUploads;
    
    public $currentStep = 1;
    public $totalSteps = 5;
    
    // Step 1: Personal Information
    public $first_name;
    public $last_name;
    public $middle_name;
    public $national_id;
    public $date_of_birth;
    public $phone_number;
    public $email;
    public $photo;
    public $id_card;
    
    // Step 2: Location & Contact
    public $county;
    public $sub_county;
    public $ward;
    public $village;
    
    // Step 3: Family & Education
    public $marital_status = 'single';
    public $number_of_children = 0;
    public $next_of_kin_name;
    public $next_of_kin_phone;
    public $next_of_kin_relationship;
    public $education_level;
    public $occupation;
    public $special_skills = [];
    
    // Step 4: Additional Information
    public $disability_status = 'none';
    public $membership_type = 'regular';
    public $agree_terms = false;
    
    // Step 5: Payment
    public $mpesa_transaction_code;
    public $registration_fee = 500;
    
    // System
    public $success = false;
    public $membership_number;
    public $preview_photo;
    public $preview_id_card;
    
    protected $rules = [
        // Step 1
        'first_name' => 'required|min:2|max:100',
        'last_name' => 'required|min:2|max:100',
        'national_id' => 'required|digits_between:6,10|unique:members,national_id',
        'date_of_birth' => 'required|date|before:-18 years',
        'phone_number' => 'required|regex:/^[0-9]{10}$/|unique:members,phone_number',
        'email' => 'nullable|email|unique:members,email',
        'photo' => 'nullable|image|max:2048',
        'id_card' => 'nullable|image|max:2048',
        
        // Step 2
        'county' => 'required|min:2|max:100',
        'sub_county' => 'required|min:2|max:100',
        'ward' => 'required|min:2|max:100',
        'village' => 'required|min:2|max:100',
        
        // Step 3
        'marital_status' => 'required|in:single,married,divorced,widowed',
        'number_of_children' => 'required|integer|min:0',
        'next_of_kin_name' => 'required|min:2|max:100',
        'next_of_kin_phone' => 'required|regex:/^[0-9]{10}$/',
        'next_of_kin_relationship' => 'required',
        'education_level' => 'required',
        'occupation' => 'required|min:2|max:100',
        
        // Step 4
        'agree_terms' => 'required|accepted',
        
        // Step 5
        'mpesa_transaction_code' => 'required|regex:/^[A-Z0-9]{8,12}$/|unique:payments,transaction_id',
    ];
    
    protected $messages = [
        'phone_number.regex' => 'Please enter a valid 10-digit phone number',
        'national_id.digits_between' => 'Please enter a valid national ID number',
        'next_of_kin_phone.regex' => 'Please enter a valid 10-digit phone number',
        'mpesa_transaction_code.regex' => 'Please enter a valid MPESA transaction code',
        'agree_terms.accepted' => 'You must agree to the terms and conditions',
    ];
    
    public function updatedPhoto()
    {
        $this->validateOnly('photo');
        $this->preview_photo = $this->photo->temporaryUrl();
    }
    
    public function updatedIdCard()
    {
        $this->validateOnly('id_card');
        $this->preview_id_card = $this->id_card->temporaryUrl();
    }
    
    public function nextStep()
    {
        if ($this->currentStep == 1) {
            $this->validate([
                'first_name' => 'required|min:2|max:100',
                'last_name' => 'required|min:2|max:100',
                'national_id' => 'required|digits_between:6,10|unique:members,national_id',
                'date_of_birth' => 'required|date|before:-18 years',
                'phone_number' => 'required|regex:/^[0-9]{10}$/|unique:members,phone_number',
                'email' => 'nullable|email|unique:members,email',
            ]);
        } elseif ($this->currentStep == 2) {
            $this->validate([
                'county' => 'required|min:2|max:100',
                'sub_county' => 'required|min:2|max:100',
                'ward' => 'required|min:2|max:100',
                'village' => 'required|min:2|max:100',
            ]);
        } elseif ($this->currentStep == 3) {
            $this->validate([
                'marital_status' => 'required|in:single,married,divorced,widowed',
                'number_of_children' => 'required|integer|min:0',
                'next_of_kin_name' => 'required|min:2|max:100',
                'next_of_kin_phone' => 'required|regex:/^[0-9]{10}$/',
                'next_of_kin_relationship' => 'required',
                'education_level' => 'required',
                'occupation' => 'required|min:2|max:100',
            ]);
        } elseif ($this->currentStep == 4) {
            $this->validate([
                'agree_terms' => 'required|accepted',
            ]);
        }
        
        $this->currentStep++;
    }
    
    public function previousStep()
    {
        $this->currentStep--;
    }
    
    public function submit()
    {
        $this->validate([
            'mpesa_transaction_code' => 'required|regex:/^[A-Z0-9]{8,12}$/|unique:payments,transaction_id',
        ]);
        
        // Process file uploads
        $photoPath = null;
        $idCardPath = null;
        
        if ($this->photo) {
            $photoPath = $this->photo->store('members/photos', 'public');
        }
        
        if ($this->id_card) {
            $idCardPath = $this->id_card->store('members/id-cards', 'public');
        }
        
        // Generate membership number
        $this->membership_number = 'AMKA-' . date('Y') . '-' . str_pad(Member::count() + 1, 5, '0', STR_PAD_LEFT);
        
        // Create member
        $member = Member::create([
            'membership_number' => $this->membership_number,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'middle_name' => $this->middle_name,
            'national_id' => $this->national_id,
            'date_of_birth' => $this->date_of_birth,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'photo_path' => $photoPath,
            'id_card_path' => $idCardPath,
            'county' => $this->county,
            'sub_county' => $this->sub_county,
            'ward' => $this->ward,
            'village' => $this->village,
            'marital_status' => $this->marital_status,
            'number_of_children' => $this->number_of_children,
            'next_of_kin_name' => $this->next_of_kin_name,
            'next_of_kin_phone' => $this->next_of_kin_phone,
            'next_of_kin_relationship' => $this->next_of_kin_relationship,
            'education_level' => $this->education_level,
            'occupation' => $this->occupation,
            'special_skills' => implode(', ', $this->special_skills),
            'disability_status' => $this->disability_status,
            'membership_type' => $this->membership_type,
            'registration_date' => now(),
            'registration_fee' => $this->registration_fee,
            'mpesa_transaction_code' => $this->mpesa_transaction_code,
            'status' => 'pending',
        ]);
        
        // Create payment record
        Payment::create([
            'member_id' => $member->id,
            'transaction_id' => $this->mpesa_transaction_code,
            'amount' => $this->registration_fee,
            'phone_number' => $this->phone_number,
            'payment_method' => 'mpesa',
            'type' => 'registration',
            'status' => 'pending',
            'payment_date' => now(),
        ]);
        
        // Dispatch event for admin notification
        // event(new NewRegistration($member));
        
        $this->success = true;
    }
    
    public function render()
    {
        return view('livewire.registration-wizard');
    }
}