@extends('admin.layouts.app')

@section('title', 'Create Event')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus-circle me-2"></i>Create New Event
        </h1>
        <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back to List
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Event Information</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.activities.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Basic Information -->
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="title" class="form-label">Event Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="activity_type" class="form-label">Activity Type <span class="text-danger">*</span></label>
                        <select name="activity_type" id="activity_type" class="form-select @error('activity_type') is-invalid @enderror" required>
                            <option value="">Select Type</option>
                            @foreach($activityTypes as $value => $label)
                                <option value="{{ $value }}" {{ old('activity_type') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('activity_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Date & Time -->
                <h5 class="mt-4 mb-3">Date & Time</h5>
                <hr>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="date" class="form-label">Event Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" 
                               value="{{ old('date', now()->format('Y-m-d')) }}" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                        <input type="time" name="start_time" id="start_time" class="form-control @error('start_time') is-invalid @enderror" 
                               value="{{ old('start_time', '09:00') }}" required>
                        @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="end_time" class="form-label">End Time <span class="text-danger">*</span></label>
                        <input type="time" name="end_time" id="end_time" class="form-control @error('end_time') is-invalid @enderror" 
                               value="{{ old('end_time', '17:00') }}" required>
                        @error('end_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Location -->
                <h5 class="mt-4 mb-3">Location</h5>
                <hr>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="venue" class="form-label">Venue <span class="text-danger">*</span></label>
                        <input type="text" name="venue" id="venue" class="form-control @error('venue') is-invalid @enderror" 
                               value="{{ old('venue') }}" required>
                        @error('venue')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="address" class="form-label">Full Address</label>
                        <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" 
                               value="{{ old('address') }}">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="location_link" class="form-label">Google Maps Link</label>
                        <input type="url" name="location_link" id="location_link" class="form-control @error('location_link') is-invalid @enderror" 
                               value="{{ old('location_link') }}" placeholder="https://maps.google.com/...">
                        @error('location_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Capacity & Registration -->
                <h5 class="mt-4 mb-3">Capacity & Registration</h5>
                <hr>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="max_participants" class="form-label">Maximum Participants</label>
                        <input type="number" name="max_participants" id="max_participants" class="form-control @error('max_participants') is-invalid @enderror" 
                               value="{{ old('max_participants') }}" min="1">
                        <small class="text-muted">Leave empty for unlimited</small>
                        @error('max_participants')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="cost" class="form-label">Registration Fee (KES)</label>
                        <input type="number" name="cost" id="cost" class="form-control @error('cost') is-invalid @enderror" 
                               value="{{ old('cost', 0) }}" min="0" step="0.01">
                        @error('cost')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="registration_deadline" class="form-label">Registration Deadline</label>
                        <input type="date" name="registration_deadline" id="registration_deadline" class="form-control @error('registration_deadline') is-invalid @enderror" 
                               value="{{ old('registration_deadline') }}">
                        @error('registration_deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="registration_cutoff_time" class="form-label">Cutoff Time</label>
                        <input type="time" name="registration_cutoff_time" id="registration_cutoff_time" class="form-control @error('registration_cutoff_time') is-invalid @enderror" 
                               value="{{ old('registration_cutoff_time') }}">
                        @error('registration_cutoff_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="requires_rsvp" id="requires_rsvp" class="form-check-input" value="1" {{ old('requires_rsvp', true) ? 'checked' : '' }}>
                            <label for="requires_rsvp" class="form-check-label">Require RSVP</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="allow_waiting_list" id="allow_waiting_list" class="form-check-input" value="1" {{ old('allow_waiting_list', true) ? 'checked' : '' }}>
                            <label for="allow_waiting_list" class="form-check-label">Allow Waiting List</label>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <h5 class="mt-4 mb-3">Contact Information</h5>
                <hr>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="contact_person" class="form-label">Contact Person</label>
                        <input type="text" name="contact_person" id="contact_person" class="form-control @error('contact_person') is-invalid @enderror" 
                               value="{{ old('contact_person') }}">
                        @error('contact_person')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="contact_phone" class="form-label">Contact Phone</label>
                        <div class="input-group">
                            <span class="input-group-text">+254</span>
                            <input type="text" name="contact_phone" id="contact_phone" class="form-control @error('contact_phone') is-invalid @enderror" 
                                   value="{{ old('contact_phone') }}" placeholder="712345678">
                        </div>
                        @error('contact_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="contact_email" class="form-label">Contact Email</label>
                        <input type="email" name="contact_email" id="contact_email" class="form-control @error('contact_email') is-invalid @enderror" 
                               value="{{ old('contact_email') }}" placeholder="contact@example.com">
                        @error('contact_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Speakers & Sponsors -->
                <h5 class="mt-4 mb-3">Speakers & Sponsors</h5>
                <hr>
                
                <!-- Speakers -->
                <div class="mb-4">
                    <label class="form-label">Speakers</label>
                    <div id="speakers-container">
                        <div class="row mb-2 speaker-row">
                            <div class="col-md-5">
                                <input type="text" name="speakers[]" class="form-control" placeholder="Speaker name">
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="speaker_titles[]" class="form-control" placeholder="Title/Organization">
                            </div>
                            <div class="col-md-2">
                                <button type="button" onclick="addSpeaker()" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sponsors -->
                <div class="mb-4">
                    <label class="form-label">Sponsors</label>
                    <div id="sponsors-container">
                        <div class="row mb-2 sponsor-row">
                            <div class="col-md-5">
                                <input type="text" name="sponsors[]" class="form-control" placeholder="Sponsor name">
                            </div>
                            <div class="col-md-5">
                                <input type="text" name="sponsor_details[]" class="form-control" placeholder="Contribution/Details">
                            </div>
                            <div class="col-md-2">
                                <button type="button" onclick="addSponsor()" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Media & Status -->
                <h5 class="mt-4 mb-3">Media & Status</h5>
                <hr>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="featured_image" class="form-label">Featured Image</label>
                        <input type="file" name="featured_image" id="featured_image" class="form-control @error('featured_image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">PNG, JPG, GIF up to 5MB</small>
                        @error('featured_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="image-preview" class="mt-2"></div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Event Status <span class="text-danger">*</span></label>
                        <div class="form-check">
                            <input type="radio" name="status" id="status_draft" class="form-check-input" value="draft" {{ old('status', 'draft') == 'draft' ? 'checked' : '' }}>
                            <label for="status_draft" class="form-check-label">
                                <span class="badge bg-secondary">Draft</span> - Save as draft, not visible to members
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="radio" name="status" id="status_published" class="form-check-input" value="published" {{ old('status') == 'published' ? 'checked' : '' }}>
                            <label for="status_published" class="form-check-label">
                                <span class="badge bg-success">Published</span> - Event is live and members can register
                            </label>
                        </div>
                        @error('status')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Additional Notes -->
                <div class="row mt-4">
                    <div class="col-12 mb-3">
                        <label for="notes" class="form-label">Additional Notes</label>
                        <textarea name="notes" id="notes" rows="4" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Create Event
                    </button>
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Add speaker field
function addSpeaker() {
    const container = document.getElementById('speakers-container');
    const row = document.createElement('div');
    row.className = 'row mb-2 speaker-row';
    row.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="speakers[]" class="form-control" placeholder="Speaker name">
        </div>
        <div class="col-md-5">
            <input type="text" name="speaker_titles[]" class="form-control" placeholder="Title/Organization">
        </div>
        <div class="col-md-2">
            <button type="button" onclick="removeSpeaker(this)" class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(row);
}

// Add sponsor field
function addSponsor() {
    const container = document.getElementById('sponsors-container');
    const row = document.createElement('div');
    row.className = 'row mb-2 sponsor-row';
    row.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="sponsors[]" class="form-control" placeholder="Sponsor name">
        </div>
        <div class="col-md-5">
            <input type="text" name="sponsor_details[]" class="form-control" placeholder="Contribution/Details">
        </div>
        <div class="col-md-2">
            <button type="button" onclick="removeSponsor(this)" class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(row);
}

// Remove speaker field
function removeSpeaker(button) {
    const row = button.closest('.speaker-row');
    if (document.querySelectorAll('.speaker-row').length > 1) {
        row.remove();
    }
}

// Remove sponsor field
function removeSponsor(button) {
    const row = button.closest('.sponsor-row');
    if (document.querySelectorAll('.sponsor-row').length > 1) {
        row.remove();
    }
}

// Image preview
document.getElementById('featured_image').addEventListener('change', function(e) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'img-thumbnail mt-2';
            img.style.maxHeight = '150px';
            preview.appendChild(img);
        }
        reader.readAsDataURL(this.files[0]);
    }
});

// Auto-populate registration deadline based on event date
document.getElementById('date').addEventListener('change', function() {
    const eventDate = this.value;
    if (eventDate) {
        // Set registration deadline to 1 day before event
        const deadline = new Date(eventDate);
        deadline.setDate(deadline.getDate() - 1);
        const year = deadline.getFullYear();
        const month = String(deadline.getMonth() + 1).padStart(2, '0');
        const day = String(deadline.getDate()).padStart(2, '0');
        document.getElementById('registration_deadline').value = `${year}-${month}-${day}`;
    }
});
</script>
@endpush
@endsection