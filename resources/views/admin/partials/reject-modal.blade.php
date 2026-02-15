<!-- Reject Member Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="rejectModalLabel">
                    <i class="fas fa-times-circle me-2"></i> Reject Member
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        This action will reject the member's application and cannot be undone.
                    </div>
                    
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                        <select class="form-select mb-2" id="rejection_reason_select" onchange="toggleRejectionReason()">
                            <option value="">Select a reason</option>
                            <option value="Invalid ID documents">Invalid ID documents</option>
                            <option value="Incomplete application">Incomplete application</option>
                            <option value="Payment not received">Payment not received</option>
                            <option value="Duplicate application">Duplicate application</option>
                            <option value="Not meeting criteria">Not meeting membership criteria</option>
                            <option value="other">Other reason</option>
                        </select>
                        
                        <div id="other_reason_container" style="display: none;">
                            <label for="other_reason" class="form-label">Specify other reason</label>
                            <textarea class="form-control" id="other_reason" name="additional_reason" rows="2"></textarea>
                        </div>
                        
                        <input type="hidden" id="rejection_reason" name="reason">
                    </div>
                    
                    <input type="hidden" id="rejectMemberId" name="member_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times-circle me-1"></i> Reject Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function rejectMember(memberId) {
    document.getElementById('rejectMemberId').value = memberId;
    document.getElementById('rejectForm').action = `/admin/members/${memberId}/reject`;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function toggleRejectionReason() {
    const select = document.getElementById('rejection_reason_select');
    const otherContainer = document.getElementById('other_reason_container');
    const reasonInput = document.getElementById('rejection_reason');
    
    if (select.value === 'other') {
        otherContainer.style.display = 'block';
        reasonInput.value = '';
    } else {
        otherContainer.style.display = 'none';
        reasonInput.value = select.value;
    }
}

// Set the reason before form submission
document.getElementById('rejectForm')?.addEventListener('submit', function(e) {
    const select = document.getElementById('rejection_reason_select');
    const otherReason = document.getElementById('other_reason');
    const reasonInput = document.getElementById('rejection_reason');
    
    if (select.value === 'other') {
        reasonInput.value = otherReason.value;
    }
    
    if (!reasonInput.value) {
        e.preventDefault();
        alert('Please select or enter a rejection reason.');
    }
});
</script>