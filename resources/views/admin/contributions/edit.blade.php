@extends('admin.layouts.app')

@section('title', 'Edit Contribution')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit me-2"></i>Edit Contribution
        </h1>
        <div>
            <a href="{{ route('admin.contributions.show', $contribution) }}" class="btn btn-info btn-sm">
                <i class="fas fa-eye me-1"></i>View
            </a>
            <a href="{{ route('admin.contributions.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back to List
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Contribution Information</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.contributions.update', $contribution) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Member Selection (Read-only) -->
                    <div class="col-md-6 mb-3">
                        <label for="member_id" class="form-label">Member <span class="text-danger">*</span></label>
                        <select name="member_id" id="member_id" class="form-select @error('member_id') is-invalid @enderror" required>
                            <option value="">Select Member</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ old('member_id', $contribution->member_id) == $member->id ? 'selected' : '' }}>
                                    {{ $member->member_number }} - {{ $member->first_name }} {{ $member->last_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('member_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Contribution Type -->
                    <div class="col-md-6 mb-3">
                        <label for="contribution_type" class="form-label">Contribution Type <span class="text-danger">*</span></label>
                        <select name="contribution_type" id="contribution_type" class="form-select @error('contribution_type') is-invalid @enderror" required>
                            <option value="">Select Type</option>
                            @foreach($types as $key => $type)
                                <option value="{{ $key }}" {{ old('contribution_type', $contribution->contribution_type) == $key ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                        @error('contribution_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Amount -->
                    <div class="col-md-6 mb-3">
                        <label for="amount" class="form-label">Amount (KSh) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">KSh</span>
                            <input type="number" step="0.01" min="0" name="amount" id="amount" 
                                   class="form-control @error('amount') is-invalid @enderror" 
                                   value="{{ old('amount', $contribution->amount) }}" required>
                        </div>
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Month -->
                    <div class="col-md-3 mb-3">
                        <label for="month" class="form-label">Month <span class="text-danger">*</span></label>
                        <select name="month" id="month" class="form-select @error('month') is-invalid @enderror" required>
                            <option value="">Select Month</option>
                            @foreach($months as $key => $month)
                                <option value="{{ $key }}" {{ old('month', $contribution->month) == $key ? 'selected' : '' }}>
                                    {{ $month }}
                                </option>
                            @endforeach
                        </select>
                        @error('month')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Year -->
                    <div class="col-md-3 mb-3">
                        <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                        <select name="year" id="year" class="form-select @error('year') is-invalid @enderror" required>
                            <option value="">Select Year</option>
                            @foreach($years as $year)
                                <option value="{{ $year }}" {{ old('year', $contribution->year) == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                        @error('year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Due Date -->
                    <div class="col-md-6 mb-3">
                        <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" id="due_date" 
                               class="form-control @error('due_date') is-invalid @enderror" 
                               value="{{ old('due_date', $contribution->due_date->format('Y-m-d')) }}" required>
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Payment Date -->
                    <div class="col-md-6 mb-3">
                        <label for="payment_date" class="form-label">Payment Date</label>
                        <input type="date" name="payment_date" id="payment_date" 
                               class="form-control @error('payment_date') is-invalid @enderror" 
                               value="{{ old('payment_date', $contribution->payment_date?->format('Y-m-d')) }}">
                        <small class="text-muted">Leave blank if not paid</small>
                        @error('payment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach($statuses as $key => $status)
                                <option value="{{ $key }}" {{ old('status', $contribution->status) == $key ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Transaction Reference -->
                    <div class="col-md-6 mb-3">
                        <label for="transaction_reference" class="form-label">Transaction Reference</label>
                        <input type="text" name="transaction_reference" id="transaction_reference" 
                               class="form-control @error('transaction_reference') is-invalid @enderror" 
                               value="{{ old('transaction_reference', $contribution->transaction_reference) }}" 
                               placeholder="e.g., MPESA receipt number">
                        @error('transaction_reference')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="col-12 mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" rows="3" 
                                  class="form-control @error('notes') is-invalid @enderror" 
                                  placeholder="Additional notes or comments">{{ old('notes', $contribution->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i>Update Contribution
                    </button>
                    <a href="{{ route('admin.contributions.show', $contribution) }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-populate due date based on month/year selection
    document.getElementById('month').addEventListener('change', updateDueDate);
    document.getElementById('year').addEventListener('change', updateDueDate);

    function updateDueDate() {
        const month = document.getElementById('month').value;
        const year = document.getElementById('year').value;
        
        if (month && year) {
            // Set due date to last day of selected month
            const lastDay = new Date(year, month, 0).getDate();
            const dueDate = `${year}-${String(month).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;
            document.getElementById('due_date').value = dueDate;
        }
    }
</script>
@endpush