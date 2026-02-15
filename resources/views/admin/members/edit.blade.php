@extends('admin.layouts.app')

@section('title', 'Edit Member - ' . $member->first_name . ' ' . $member->last_name)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Edit Member</h1>
            <p class="mb-0 text-muted">Update member information</p>
        </div>
        <div>
            <a href="{{ route('admin.members.show', $member->id) }}" class="btn btn-info me-2">
                <i class="fas fa-eye me-1"></i> View Member
            </a>
            <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Members
            </a>
        </div>
    </div>

    <!-- Edit Member Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Member Information - {{ $member->membership_number }}</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.members.update', $member->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- Personal Information -->
                <h5 class="text-primary mb-3">Personal Information</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                               id="first_name" name="first_name" value="{{ old('first_name', $member->first_name) }}" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="middle_name" class="form-label">Middle Name</label>
                        <input type="text" class="form-control @error('middle_name') is-invalid @enderror" 
                               id="middle_name" name="middle_name" value="{{ old('middle_name', $member->middle_name) }}">
                        @error('middle_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                               id="last_name" name="last_name" value="{{ old('last_name', $member->last_name) }}" required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="national_id" class="form-label">National ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('national_id') is-invalid @enderror" 
                               id="national_id" name="national_id" value="{{ old('national_id', $member->national_id) }}" required>
                        @error('national_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                               id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $member->date_of_birth?->format('Y-m-d')) }}" required>
                        @error('date_of_birth')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" 
                               id="phone_number" name="phone_number" value="{{ old('phone_number', $member->phone_number) }}" required>
                        @error('phone_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $member->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="occupation" class="form-label">Occupation <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('occupation') is-invalid @enderror" 
                               id="occupation" name="occupation" value="{{ old('occupation', $member->occupation) }}" required>
                        @error('occupation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="education_level" class="form-label">Education Level</label>
                        <select class="form-select @error('education_level') is-invalid @enderror" 
                                id="education_level" name="education_level">
                            <option value="">Select Education Level</option>
                            <option value="primary" {{ old('education_level', $member->education_level) == 'primary' ? 'selected' : '' }}>Primary</option>
                            <option value="secondary" {{ old('education_level', $member->education_level) == 'secondary' ? 'selected' : '' }}>Secondary</option>
                            <option value="certificate" {{ old('education_level', $member->education_level) == 'certificate' ? 'selected' : '' }}>Certificate</option>
                            <option value="diploma" {{ old('education_level', $member->education_level) == 'diploma' ? 'selected' : '' }}>Diploma</option>
                            <option value="degree" {{ old('education_level', $member->education_level) == 'degree' ? 'selected' : '' }}>Degree</option>
                            <option value="masters" {{ old('education_level', $member->education_level) == 'masters' ? 'selected' : '' }}>Masters</option>
                            <option value="phd" {{ old('education_level', $member->education_level) == 'phd' ? 'selected' : '' }}>PhD</option>
                        </select>
                        @error('education_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Location Information -->
                <h5 class="text-primary mb-3 mt-4">Location Information</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="county" class="form-label">County <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('county') is-invalid @enderror" 
                               id="county" name="county" value="{{ old('county', $member->county) }}" required>
                        @error('county')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="sub_county" class="form-label">Sub County <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('sub_county') is-invalid @enderror" 
                               id="sub_county" name="sub_county" value="{{ old('sub_county', $member->sub_county) }}" required>
                        @error('sub_county')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="ward" class="form-label">Ward <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('ward') is-invalid @enderror" 
                               id="ward" name="ward" value="{{ old('ward', $member->ward) }}" required>
                        @error('ward')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="village" class="form-label">Village/Estate <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('village') is-invalid @enderror" 
                               id="village" name="village" value="{{ old('village', $member->village) }}" required>
                        @error('village')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Family & Next of Kin -->
                <h5 class="text-primary mb-3 mt-4">Family & Next of Kin</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="marital_status" class="form-label">Marital Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('marital_status') is-invalid @enderror" 
                                id="marital_status" name="marital_status" required>
                            <option value="">Select Status</option>
                            <option value="single" {{ old('marital_status', $member->marital_status) == 'single' ? 'selected' : '' }}>Single</option>
                            <option value="married" {{ old('marital_status', $member->marital_status) == 'married' ? 'selected' : '' }}>Married</option>
                            <option value="divorced" {{ old('marital_status', $member->marital_status) == 'divorced' ? 'selected' : '' }}>Divorced</option>
                            <option value="widowed" {{ old('marital_status', $member->marital_status) == 'widowed' ? 'selected' : '' }}>Widowed</option>
                        </select>
                        @error('marital_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="number_of_children" class="form-label">Number of Children</label>
                        <input type="number" class="form-control @error('number_of_children') is-invalid @enderror" 
                               id="number_of_children" name="number_of_children" value="{{ old('number_of_children', $member->number_of_children) }}" min="0">
                        @error('number_of_children')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="next_of_kin_name" class="form-label">Next of Kin Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('next_of_kin_name') is-invalid @enderror" 
                               id="next_of_kin_name" name="next_of_kin_name" value="{{ old('next_of_kin_name', $member->next_of_kin_name) }}" required>
                        @error('next_of_kin_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="next_of_kin_phone" class="form-label">Next of Kin Phone <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control @error('next_of_kin_phone') is-invalid @enderror" 
                               id="next_of_kin_phone" name="next_of_kin_phone" value="{{ old('next_of_kin_phone', $member->next_of_kin_phone) }}" required>
                        @error('next_of_kin_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="next_of_kin_relationship" class="form-label">Relationship <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('next_of_kin_relationship') is-invalid @enderror" 
                               id="next_of_kin_relationship" name="next_of_kin_relationship" value="{{ old('next_of_kin_relationship', $member->next_of_kin_relationship) }}" required>
                        @error('next_of_kin_relationship')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Membership & Status -->
                <h5 class="text-primary mb-3 mt-4">Membership Information</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="membership_type" class="form-label">Membership Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('membership_type') is-invalid @enderror" 
                                id="membership_type" name="membership_type" required>
                            <option value="regular" {{ old('membership_type', $member->membership_type) == 'regular' ? 'selected' : '' }}>Regular</option>
                            <option value="associate" {{ old('membership_type', $member->membership_type) == 'associate' ? 'selected' : '' }}>Associate</option>
                            <option value="honorary" {{ old('membership_type', $member->membership_type) == 'honorary' ? 'selected' : '' }}>Honorary</option>
                        </select>
                        @error('membership_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status">
                            <option value="pending" {{ old('status', $member->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="active" {{ old('status', $member->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="suspended" {{ old('status', $member->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            <option value="inactive" {{ old('status', $member->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="disability_status" class="form-label">Disability Status</label>
                        <select class="form-select @error('disability_status') is-invalid @enderror" 
                                id="disability_status" name="disability_status">
                            <option value="none" {{ old('disability_status', $member->disability_status) == 'none' ? 'selected' : '' }}>None</option>
                            <option value="physical" {{ old('disability_status', $member->disability_status) == 'physical' ? 'selected' : '' }}>Physical</option>
                            <option value="visual" {{ old('disability_status', $member->disability_status) == 'visual' ? 'selected' : '' }}>Visual</option>
                            <option value="hearing" {{ old('disability_status', $member->disability_status) == 'hearing' ? 'selected' : '' }}>Hearing</option>
                            <option value="other" {{ old('disability_status', $member->disability_status) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('disability_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Photo & Documents -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="photo" class="form-label">Profile Photo</label>
                        <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                               id="photo" name="photo" accept="image/*">
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($member->photo_path)
                            <div class="mt-2">
                                <img src="{{ Storage::url($member->photo_path) }}" alt="Current Photo" class="img-thumbnail" style="max-height: 100px;">
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
                                    <label class="form-check-label" for="remove_photo">Remove current photo</label>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="special_skills" class="form-label">Special Skills/Talents</label>
                        <textarea class="form-control @error('special_skills') is-invalid @enderror" 
                                  id="special_skills" name="special_skills" rows="3">{{ old('special_skills', $member->special_skills) }}</textarea>
                        <div class="form-text">Separate multiple skills with commas</div>
                        @error('special_skills')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label">Additional Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3">{{ old('notes', $member->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end">
                    <a href="{{ route('admin.members.index') }}" class="btn btn-secondary me-2">
                        <i class="fas fa-times me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection