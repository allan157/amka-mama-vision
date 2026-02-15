<!-- Add Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="paymentModalLabel">
                    <i class="fas fa-money-bill-wave me-2"></i> Record Payment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="paymentForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="payment_type" class="form-label">Payment Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="payment_type" name="type" required>
                            <option value="">Select Type</option>
                            <option value="registration">Registration Fee</option>
                            <option value="monthly">Monthly Contribution</option>
                            <option value="special">Special Contribution</option>
                            <option value="loan">Loan Repayment</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_amount" class="form-label">Amount (KES) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">KES</span>
                            <input type="number" class="form-control" id="payment_amount" name="amount" step="0.01" min="1" required>
                        </div>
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
                        <label for="transaction_id" class="form-label">Transaction ID / Reference</label>
                        <input type="text" class="form-control" id="transaction_id" name="transaction_id" 
                               placeholder="MPESA Code / Cheque No / Reference">
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_date" class="form-label">Payment Date</label>
                        <input type="date" class="form-control" id="payment_date" name="payment_date" value="{{ date('Y-m-d') }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_description" class="form-label">Description</label>
                        <textarea class="form-control" id="payment_description" name="description" rows="2"></textarea>
                    </div>
                    
                    <input type="hidden" id="paymentMemberId" name="member_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showAddPaymentModal(memberId) {
    document.getElementById('paymentMemberId').value = memberId;
    document.getElementById('paymentForm').action = `/admin/members/${memberId}/payments`;
    new bootstrap.Modal(document.getElementById('paymentModal')).show();
}
</script>