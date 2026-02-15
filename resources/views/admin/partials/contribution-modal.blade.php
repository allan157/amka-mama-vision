<!-- Add Contribution Modal -->
<div class="modal fade" id="contributionModal" tabindex="-1" aria-labelledby="contributionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="contributionModalLabel">
                    <i class="fas fa-hand-holding-usd me-2"></i> Record Contribution
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="contributionForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="contribution_type" class="form-label">Contribution Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="contribution_type" name="contribution_type" required>
                            <option value="">Select Type</option>
                            <option value="monthly">Monthly Contribution</option>
                            <option value="special">Special Contribution</option>
                            <option value="welfare">Welfare</option>
                            <option value="project">Project Fund</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (KES) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">KES</span>
                            <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="1" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="month" class="form-label">Month/Year <span class="text-danger">*</span></label>
                        <input type="month" class="form-control" id="month" name="month" value="{{ date('Y-m') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select class="form-select" id="payment_method" name="payment_method">
                            <option value="cash">Cash</option>
                            <option value="mpesa">MPESA</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="cheque">Cheque</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transaction_reference" class="form-label">Transaction Reference</label>
                        <input type="text" class="form-control" id="transaction_reference" name="transaction_reference" 
                               placeholder="MPESA Code / Cheque No / Reference">
                    </div>
                    
                    <div class="mb-3">
                        <label for="contribution_notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="contribution_notes" name="notes" rows="2"></textarea>
                    </div>
                    
                    <input type="hidden" id="contributionMemberId" name="member_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-info text-white">
                        <i class="fas fa-save me-1"></i> Record Contribution
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function addContribution(memberId) {
    document.getElementById('contributionMemberId').value = memberId;
    document.getElementById('contributionForm').action = `/admin/members/${memberId}/contributions`;
    new bootstrap.Modal(document.getElementById('contributionModal')).show();
}
</script>