@extends('frontend.layouts.app')

@section('meta_title', 'Join Amka Mama Vision | Membership Registration')
@section('meta_description', 'Register to become a member of Amka Mama Vision and access vocational training, agribusiness programmes, and support services for women in Kenya.')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5" data-aos="fade-up">
                <h1 class="display-5 fw-bold gradient-text">Join Amka Mama Vision</h1>
                <p class="lead text-muted">Become a member today and access life-changing opportunities</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Progress Steps -->
            <div class="registration-progress mb-5">
                <div class="row justify-content-between">
                    <div class="col progress-step active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-label">Personal Info</div>
                    </div>
                    <div class="col progress-step" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-label">Location</div>
                    </div>
                    <div class="col progress-step" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-label">Personal Details</div>
                    </div>
                    <div class="col progress-step" data-step="4">
                        <div class="step-number">4</div>
                        <div class="step-label">Next of Kin</div>
                    </div>
                    <div class="col progress-step" data-step="5">
                        <div class="step-number">5</div>
                        <div class="step-label">Programmes</div>
                    </div>
                    <div class="col progress-step" data-step="6">
                        <div class="step-number">6</div>
                        <div class="step-label">Payment</div>
                    </div>
                </div>
            </div>

            <!-- Registration Form -->
            <form action="{{ route('registration.store') }}" method="POST" id="registrationForm" class="bg-white p-4 p-lg-5 rounded-4 shadow-lg" data-aos="fade-up">
                @csrf

                <!-- Step 1: Personal Information -->
                <div class="form-step" data-step="1">
                    <h3 class="h4 mb-4">Personal Information</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" required>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">National ID Number <span class="text-danger">*</span></label>
                            <input type="text" name="national_id" class="form-control @error('national_id') is-invalid @enderror" value="{{ old('national_id') }}" required>
                            @error('national_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth') }}" required>
                            <small class="text-muted">Must be 18 years or older</small>
                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number') }}" placeholder="07XXXXXXXX" required>
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address (Optional)</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Step 2: Location Information -->
                <div class="form-step d-none" data-step="2">
                    <h3 class="h4 mb-4">Location Information</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">County <span class="text-danger">*</span></label>
                            <select name="county" class="form-select @error('county') is-invalid @enderror" required>
                                <option value="">Select County</option>
                                @foreach($counties as $county)
                                    <option value="{{ $county }}" {{ old('county') == $county ? 'selected' : '' }}>{{ $county }}</option>
                                @endforeach
                            </select>
                            @error('county')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sub-County <span class="text-danger">*</span></label>
                            <input type="text" name="sub_county" class="form-control @error('sub_county') is-invalid @enderror" value="{{ old('sub_county') }}" required>
                            @error('sub_county')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ward <span class="text-danger">*</span></label>
                            <input type="text" name="ward" class="form-control @error('ward') is-invalid @enderror" value="{{ old('ward') }}" required>
                            @error('ward')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Village/Neighbourhood <span class="text-danger">*</span></label>
                            <input type="text" name="village" class="form-control @error('village') is-invalid @enderror" value="{{ old('village') }}" required>
                            @error('village')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Step 3: Personal Details -->
                <div class="form-step d-none" data-step="3">
                    <h3 class="h4 mb-4">Personal Details</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Occupation <span class="text-danger">*</span></label>
                            <select name="occupation" class="form-select @error('occupation') is-invalid @enderror" required>
                                <option value="">Select Occupation</option>
                                @foreach($occupations as $value => $label)
                                    <option value="{{ $value }}" {{ old('occupation') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('occupation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Marital Status <span class="text-danger">*</span></label>
                            <select name="marital_status" class="form-select @error('marital_status') is-invalid @enderror" required>
                                <option value="">Select Status</option>
                                <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>Single</option>
                                <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>Married</option>
                                <option value="divorced" {{ old('marital_status') == 'divorced' ? 'selected' : '' }}>Divorced</option>
                                <option value="widowed" {{ old('marital_status') == 'widowed' ? 'selected' : '' }}>Widowed</option>
                            </select>
                            @error('marital_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Number of Children <span class="text-danger">*</span></label>
                            <input type="number" name="number_of_children" class="form-control @error('number_of_children') is-invalid @enderror" value="{{ old('number_of_children', 0) }}" min="0" max="20" required>
                            @error('number_of_children')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Education Level <span class="text-danger">*</span></label>
                            <select name="education_level" class="form-select @error('education_level') is-invalid @enderror" required>
                                <option value="">Select Level</option>
                                @foreach($educationLevels as $value => $label)
                                    <option value="{{ $value }}" {{ old('education_level') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('education_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Disability Status <span class="text-danger">*</span></label>
                            <select name="disability_status" class="form-select @error('disability_status') is-invalid @enderror" required>
                                <option value="">Select Status</option>
                                <option value="none" {{ old('disability_status') == 'none' ? 'selected' : '' }}>No Disability</option>
                                <option value="physical" {{ old('disability_status') == 'physical' ? 'selected' : '' }}>Physical Disability</option>
                                <option value="visual" {{ old('disability_status') == 'visual' ? 'selected' : '' }}>Visual Impairment</option>
                                <option value="hearing" {{ old('disability_status') == 'hearing' ? 'selected' : '' }}>Hearing Impairment</option>
                                <option value="other" {{ old('disability_status') == 'other' ? 'selected' : '' }}>Other Disability</option>
                            </select>
                            @error('disability_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Skills/Areas of Interest <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                @foreach($skills as $value => $label)
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="skills[]" value="{{ $value }}" id="skill_{{ $value }}" {{ in_array($value, old('skills', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="skill_{{ $value }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('skills')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- 
<div class="col-12">
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="is_teen_mother" id="is_teen_mother" value="1" {{ old('is_teen_mother') ? 'checked' : '' }}>
        <label class="form-check-label" for="is_teen_mother">
            I am a teenage mother (15-22 years)
        </label>
    </div>
</div>
-->
                    </div>
                </div>

                <!-- Step 4: Next of Kin & Emergency Contact -->
                <div class="form-step d-none" data-step="4">
                    <h3 class="h4 mb-4">Next of Kin</h3>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="next_of_kin_name" class="form-control @error('next_of_kin_name') is-invalid @enderror" value="{{ old('next_of_kin_name') }}" required>
                            @error('next_of_kin_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" name="next_of_kin_phone" class="form-control @error('next_of_kin_phone') is-invalid @enderror" value="{{ old('next_of_kin_phone') }}" required>
                            @error('next_of_kin_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Relationship <span class="text-danger">*</span></label>
                            <input type="text" name="next_of_kin_relationship" class="form-control @error('next_of_kin_relationship') is-invalid @enderror" value="{{ old('next_of_kin_relationship') }}" placeholder="e.g., Sister, Mother, Husband" required>
                            @error('next_of_kin_relationship')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h3 class="h4 mb-4">Emergency Contact</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="emergency_contact_name" class="form-control @error('emergency_contact_name') is-invalid @enderror" value="{{ old('emergency_contact_name') }}" required>
                            @error('emergency_contact_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" name="emergency_contact_phone" class="form-control @error('emergency_contact_phone') is-invalid @enderror" value="{{ old('emergency_contact_phone') }}" required>
                            @error('emergency_contact_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Relationship <span class="text-danger">*</span></label>
                            <input type="text" name="emergency_contact_relationship" class="form-control @error('emergency_contact_relationship') is-invalid @enderror" value="{{ old('emergency_contact_relationship') }}" required>
                            @error('emergency_contact_relationship')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Step 5: Programme Selection -->
                <div class="form-step d-none" data-step="5">
                    <h3 class="h4 mb-4">Select Your Programmes</h3>
                    <p class="text-muted mb-4">Choose the programmes you're interested in (you can select multiple)</p>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card-hover border p-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="programmes[]" value="tailoring" id="prog_tailoring" {{ in_array('tailoring', old('programmes', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="prog_tailoring">
                                        <h5 class="mb-2">Vocational Tailoring</h5>
                                        <p class="small text-muted mb-0">Learn garment production, pattern making, and fashion entrepreneurship</p>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card-hover border p-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="programmes[]" value="agribusiness" id="prog_agribusiness" {{ in_array('agribusiness', old('programmes', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="prog_agribusiness">
                                        <h5 class="mb-2">Agribusiness</h5>
                                        <p class="small text-muted mb-0">Modern farming, climate-smart agriculture, and market access</p>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card-hover border p-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="programmes[]" value="teen_support" id="prog_teen" {{ in_array('teen_support', old('programmes', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="prog_teen">
                                        <h5 class="mb-2">Teenage Mothers Support</h5>
                                        <p class="small text-muted mb-0">Holistic care, counselling, and reintegration services</p>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card-hover border p-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="programmes[]" value="advocacy" id="prog_advocacy" {{ in_array('advocacy', old('programmes', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="prog_advocacy">
                                        <h5 class="mb-2">Rights Advocacy</h5>
                                        <p class="small text-muted mb-0">Legal awareness, policy engagement, and women's rights</p>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    @error('programmes')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Step 6: MPESA Payment - CRITICAL SECTION -->
                <div class="form-step d-none" data-step="6">
                    <h3 class="h4 mb-4">Complete Your Registration</h3>

                    <!-- MPESA Payment Instructions - PROMINENT DISPLAY -->
                    <div class="mpesa-instructions">
                        <h5 class="mb-3"><i class="fas fa-mobile-alt me-2 text-primary"></i>MPESA Payment Instructions</h5>
                        <p class="mb-3">To complete your registration, please pay the registration fee of <strong>KES {{ number_format($registrationFee) }}</strong> via MPESA:</p>

                        <div class="mpesa-paybill">
                            <div class="mb-2">Lipa Na MPESA</div>
                            <div class="paybill-number">12345</div>
                            <div class="mt-2">Paybill Number</div>
                        </div>

                        <div class="row g-3 mt-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                        <span class="fw-bold text-primary">1</span>
                                    </div>
                                    <div>Go to MPESA on your phone</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                        <span class="fw-bold text-primary">2</span>
                                    </div>
                                    <div>Select <strong>Lipa Na MPESA</strong></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                        <span class="fw-bold text-primary">3</span>
                                    </div>
                                    <div>Select <strong>Paybill</strong></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                        <span class="fw-bold text-primary">4</span>
                                    </div>
                                    <div>Enter Business No: <strong>12345</strong></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                        <span class="fw-bold text-primary">5</span>
                                    </div>
                                    <div>Account No: <strong class="text-primary" id="membershipNumberDisplay">AMV2025XXXX</strong></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                        <span class="fw-bold text-primary">6</span>
                                    </div>
                                    <div>Enter Amount: <strong>KES {{ number_format($registrationFee) }}</strong></div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                        <span class="fw-bold text-primary">7</span>
                                    </div>
                                    <div>Enter your MPESA PIN and complete payment</div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <i class="fas fa-info-circle me-2"></i>
                            You will receive an MPESA confirmation message with a transaction code. Enter that code below.
                        </div>
                    </div>

                    <!-- Transaction Code Input -->
                    <div class="row g-3 mt-3">
                        <div class="col-md-8">
                            <label class="form-label">MPESA Transaction Code <span class="text-danger">*</span></label>
                            <input type="text" name="transaction_code" class="form-control form-control-lg @error('transaction_code') is-invalid @enderror" 
                                   value="{{ old('transaction_code') }}" placeholder="e.g., OI34R7T8U9" required>
                            <small class="text-muted">Enter the code from your MPESA confirmation message</small>
                            @error('transaction_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Phone Number Used <span class="text-danger">*</span></label>
                            <input type="tel" name="phone_payment" class="form-control form-control-lg @error('phone_payment') is-invalid @enderror" 
                                   value="{{ old('phone_payment') }}" placeholder="07XXXXXXXX" required>
                            @error('phone_payment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="mt-4">
                        <div class="form-check">
                            <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                            <label class="form-check-label" for="terms">
                                I confirm that the information provided is accurate and I agree to the <a href="#" class="text-primary">terms and conditions</a>.
                                <span class="text-danger">*</span>
                            </label>
                            @error('terms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="d-flex justify-content-between mt-5">
                    <button type="button" class="btn btn-outline-secondary px-4" id="prevBtn" onclick="changeStep(-1)" disabled>
                        <i class="fas fa-arrow-left me-2"></i>Previous
                    </button>
                    <button type="button" class="btn btn-gradient px-4" id="nextBtn" onclick="changeStep(1)">
                        Next<i class="fas fa-arrow-right ms-2"></i>
                    </button>
                    <button type="submit" class="btn btn-success px-5 d-none" id="submitBtn">
                        <i class="fas fa-check me-2"></i>Complete Registration
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentStep = 1;
    const totalSteps = 6;

    // Initialize form
    document.addEventListener('DOMContentLoaded', function() {
        updateStepVisibility();
        updateNavigation();
        
        // Generate preview membership number
        const membershipPreview = document.getElementById('membershipNumberDisplay');
        if (membershipPreview) {
            const year = new Date().getFullYear();
            membershipPreview.textContent = 'AMV' + year + 'XXXX';
        }
    });

    function changeStep(direction) {
        const newStep = currentStep + direction;
        
        if (newStep >= 1 && newStep <= totalSteps) {
            // Validate current step before moving forward
            if (direction > 0 && !validateStep(currentStep)) {
                return;
            }
            
            currentStep = newStep;
            updateStepVisibility();
            updateNavigation();
        }
    }

    function updateStepVisibility() {
        // Hide all steps
        document.querySelectorAll('.form-step').forEach(step => {
            step.classList.add('d-none');
        });

        // Show current step
        document.querySelector(`.form-step[data-step="${currentStep}"]`).classList.remove('d-none');

        // Update progress indicators
        document.querySelectorAll('.progress-step').forEach(step => {
            const stepNum = parseInt(step.dataset.step);
            step.classList.remove('active', 'completed');
            
            if (stepNum === currentStep) {
                step.classList.add('active');
            } else if (stepNum < currentStep) {
                step.classList.add('completed');
            }
        });
    }

    function updateNavigation() {
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        prevBtn.disabled = currentStep === 1;

        if (currentStep === totalSteps) {
            nextBtn.classList.add('d-none');
            submitBtn.classList.remove('d-none');
        } else {
            nextBtn.classList.remove('d-none');
            submitBtn.classList.add('d-none');
        }
    }

    function validateStep(step) {
        const currentStepElement = document.querySelector(`.form-step[data-step="${step}"]`);
        const requiredFields = currentStepElement.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
                
                // Create or update error message
                let errorDiv = field.nextElementSibling;
                if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
                    errorDiv = document.createElement('div');
                    errorDiv.classList.add('invalid-feedback');
                    field.parentNode.insertBefore(errorDiv, field.nextSibling);
                }
                errorDiv.textContent = 'This field is required';
            } else {
                field.classList.remove('is-invalid');
            }
        });

        // Special validation for step 5 (programmes)
        if (step === 5) {
            const programmes = document.querySelectorAll('input[name="programmes[]"]:checked');
            if (programmes.length === 0) {
                alert('Please select at least one programme');
                isValid = false;
            }
        }

        if (!isValid) {
            alert('Please fill in all required fields before proceeding.');
        }

        return isValid;
    }

    // Live validation for MPESA code format
    document.querySelector('input[name="transaction_code"]')?.addEventListener('input', function(e) {
        const code = e.target.value.toUpperCase();
        e.target.value = code;
        
        // Basic format validation (alphanumeric, 10-12 chars)
        if (code.length > 0) {
            const isValid = /^[A-Z0-9]{10,12}$/.test(code);
            if (!isValid && code.length >= 10) {
                e.target.classList.add('is-invalid');
                let errorDiv = e.target.nextElementSibling;
                if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
                    errorDiv = document.createElement('div');
                    errorDiv.classList.add('invalid-feedback');
                    e.target.parentNode.insertBefore(errorDiv, e.target.nextSibling);
                }
                errorDiv.textContent = 'Invalid MPESA code format';
            } else {
                e.target.classList.remove('is-invalid');
            }
        }
    });

    // Age validation
    document.querySelector('input[name="date_of_birth"]')?.addEventListener('change', function(e) {
        const dob = new Date(e.target.value);
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const m = today.getMonth() - dob.getMonth();
        
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
            age--;
        }
        
        if (age < 18) {
            e.target.classList.add('is-invalid');
            let errorDiv = e.target.nextElementSibling;
            if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
                errorDiv = document.createElement('div');
                errorDiv.classList.add('invalid-feedback');
                e.target.parentNode.insertBefore(errorDiv, e.target.nextSibling);
            }
            errorDiv.textContent = 'You must be at least 18 years old';
        }
    });

    // Phone number formatting
    document.querySelectorAll('input[type="tel"]').forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('0')) {
                value = '0' + value.substring(1, 10);
            } else if (value.startsWith('254')) {
                value = '0' + value.substring(3, 12);
            }
            e.target.value = value.substring(0, 10);
        });
    });
</script>
@endpush
@endsection