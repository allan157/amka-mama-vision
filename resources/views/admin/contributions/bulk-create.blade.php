@extends('admin.layouts.app')

@section('title', 'Bulk Create Contributions')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-layer-group me-2"></i>Bulk Create Contributions
        </h1>
        <a href="{{ route('admin.contributions.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back to List
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-cog me-1"></i>Bulk Contribution Generation
            </h6>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-1"></i>
                You are about to create contributions for <strong>{{ $memberCount }} active members</strong>.
                Existing contributions for the selected period will be skipped automatically.
            </div>

            <form action="{{ route('admin.contributions.bulk.store') }}" method="POST" id="bulkForm">
                @csrf

                <!-- Selection Criteria -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold">1. Select Members</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="selection_criteria" 
                                           id="criteria_all" value="all" checked>
                                    <label class="form-check-label" for="criteria_all">
                                        <strong>All Active Members</strong> ({{ $memberCount }} members)
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="selection_criteria" 
                                           id="criteria_county" value="county">
                                    <label class="form-check-label" for="criteria_county">
                                        <strong>By County</strong>
                                    </label>
                                </div>
                                <div class="mt-2 ms-4" id="county_select_container" style="display: none;">
                                    <select name="county" id="county" class="form-select" disabled>
                                        <option value="">Select County</option>
                                        @foreach($counties as $county)
                                            <option value="{{ $county }}">{{ $county }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="selection_criteria" 
                                           id="criteria_individual" value="individual">
                                    <label class="form-check-label" for="criteria_individual">
                                        <strong>Specific Members</strong>
                                    </label>
                                </div>
                                <div class="mt-2 ms-4" id="member_select_container" style="display: none;">
                                    <select name="member_ids[]" id="member_ids" class="form-select" 
                                            multiple size="5" disabled>
                                        @foreach(\App\Models\Member::where('status', 'active')->orderBy('first_name')->get() as $member)
                                            <option value="{{ $member->id }}">
                                                {{ $member->member_number }} - {{ $member->first_name }} {{ $member->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Hold Ctrl/Cmd to select multiple members</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contribution Details -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold">2. Contribution Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Contribution Type -->
                            <div class="col-md-4 mb-3">
                                <label for="contribution_type" class="form-label">Contribution Type <span class="text-danger">*</span></label>
                                <select name="contribution_type" id="contribution_type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    @foreach($types as $key => $type)
                                        <option value="{{ $key }}" {{ old('contribution_type') == $key ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Amount -->
                            <div class="col-md-4 mb-3">
                                <label for="amount" class="form-label">Amount (KSh) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">KSh</span>
                                    <input type="number" step="0.01" min="0" name="amount" id="amount" 
                                           class="form-control" value="{{ old('amount') }}" required>
                                </div>
                            </div>

                            <!-- Month -->
                            <div class="col-md-2 mb-3">
                                <label for="month" class="form-label">Month <span class="text-danger">*</span></label>
                                <select name="month" id="month" class="form-select" required>
                                    <option value="">Month</option>
                                    @foreach($months as $key => $month)
                                        <option value="{{ $key }}" {{ old('month', now()->month) == $key ? 'selected' : '' }}>
                                            {{ $month }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Year -->
                            <div class="col-md-2 mb-3">
                                <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                                <select name="year" id="year" class="form-select" required>
                                    <option value="">Year</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}" {{ old('year', now()->year) == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Due Date -->
                            <div class="col-md-6 mb-3">
                                <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                                <input type="date" name="due_date" id="due_date" 
                                       class="form-control" value="{{ old('due_date', now()->format('Y-m-d')) }}" required>
                            </div>

                            <!-- Notes -->
                            <div class="col-md-6 mb-3">
                                <label for="notes" class="form-label">Common Notes (Optional)</label>
                                <input type="text" name="notes" id="notes" 
                                       class="form-control" value="{{ old('notes') }}" 
                                       placeholder="Additional notes for all contributions">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preview Section -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold">3. Preview & Confirm</h6>
                    </div>
                    <div class="card-body">
                        <div id="previewSection">
                            <div class="alert alert-secondary">
                                <i class="fas fa-info-circle me-1"></i>
                                Complete the form above to see a preview of contributions to be created.
                            </div>
                        </div>
                        <button type="button" class="btn btn-info mt-3" id="previewBtn">
                            <i class="fas fa-eye me-1"></i>Preview Contributions
                        </button>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                        <i class="fas fa-save me-1"></i>Generate Contributions
                    </button>
                    <a href="{{ route('admin.contributions.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Bulk Contributions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="previewContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Generating preview...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmGenerate">Generate Contributions</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Toggle selection criteria fields
    document.querySelectorAll('input[name="selection_criteria"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const countyContainer = document.getElementById('county_select_container');
            const memberContainer = document.getElementById('member_select_container');
            const countySelect = document.getElementById('county');
            const memberSelect = document.getElementById('member_ids');

            countyContainer.style.display = 'none';
            memberContainer.style.display = 'none';
            countySelect.disabled = true;
            memberSelect.disabled = true;

            if (this.value === 'county') {
                countyContainer.style.display = 'block';
                countySelect.disabled = false;
            } else if (this.value === 'individual') {
                memberContainer.style.display = 'block';
                memberSelect.disabled = false;
            }
        });
    });

    // Preview functionality
    document.getElementById('previewBtn').addEventListener('click', function() {
        const form = document.getElementById('bulkForm');
        const formData = new FormData(form);
        
        // Show modal with loading spinner
        const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
        previewModal.show();

        // Fetch preview
        fetch('/admin/contributions/bulk/preview', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            let html = '';
            
            if (data.members && data.members.length > 0) {
                html = `
                    <h6 class="mb-3">Will create ${data.members.length} contributions:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Period</th>
                                    <th>Amount</th>
                                    <th>Due Date</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                
                data.members.forEach(member => {
                    html += `
                        <tr>
                            <td>${member.member_number} - ${member.name}</td>
                            <td>${data.month_name} ${data.year}</td>
                            <td>KSh ${data.amount.toLocaleString()}</td>
                            <td>${data.due_date}</td>
                        </tr>
                    `;
                });
                
                html += `
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info mt-3">
                        <strong>Total Amount:</strong> KSh ${data.total_amount.toLocaleString()}<br>
                        <small class="text-muted">* Existing contributions for this period will be skipped</small>
                    </div>
                `;
            } else {
                html = '<div class="alert alert-warning">No members selected for contribution creation.</div>';
            }
            
            document.getElementById('previewContent').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('previewContent').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Error generating preview. Please try again.
                </div>
            `;
        });
    });

    // Confirm generation
    document.getElementById('confirmGenerate').addEventListener('click', function() {
        document.getElementById('bulkForm').submit();
    });

    // Auto-populate due date based on month/year
    document.getElementById('month').addEventListener('change', updateDueDate);
    document.getElementById('year').addEventListener('change', updateDueDate);

    function updateDueDate() {
        const month = document.getElementById('month').value;
        const year = document.getElementById('year').value;
        
        if (month && year) {
            const lastDay = new Date(year, month, 0).getDate();
            const dueDate = `${year}-${String(month).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;
            document.getElementById('due_date').value = dueDate;
        }
    }
</script>
@endpush