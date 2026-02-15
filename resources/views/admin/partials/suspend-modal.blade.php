<!-- Suspend Member Modal -->
<div class="modal fade" id="suspendModal" tabindex="-1" aria-labelledby="suspendModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="suspendModalLabel">
                    <i class="fas fa-pause-circle me-2"></i> Suspend Member
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="suspendForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        This will temporarily suspend the member's account. They will not be able to access member benefits.
                    </div>
                    
                    <div class="mb-3">
                        <label for="suspension_reason" class="form-label">Suspension Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="suspension_reason" name="reason" rows="3" 
                                  placeholder="Please provide a reason for suspension..." required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="suspension_end_date" class="form-label">Suspension End Date (Optional)</label>
                        <input type="date" class="form-control" id="suspension_end_date" name="suspension_end_at">
                        <div class="form-text">Leave blank for indefinite suspension</div>
                    </div>
                    
                    <input type="hidden" id="suspendMemberId" name="member_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="fas fa-pause-circle me-1"></i> Suspend Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function suspendMember(memberId) {
    document.getElementById('suspendMemberId').value = memberId;
    document.getElementById('suspendForm').action = `/admin/members/${memberId}/suspend`;
    new bootstrap.Modal(document.getElementById('suspendModal')).show();
}
</script>