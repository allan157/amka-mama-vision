<!-- Activate/Reactivate Member Modal -->
<div class="modal fade" id="activateModal" tabindex="-1" aria-labelledby="activateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="activateModalLabel">
                    <i class="fas fa-play-circle me-2"></i> Activate Member
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="activateForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to activate this member?</p>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-1"></i>
                        This will restore full membership privileges.
                    </div>
                    
                    <div class="mb-3">
                        <label for="activation_notes" class="form-label">Activation Notes (Optional)</label>
                        <textarea class="form-control" id="activation_notes" name="notes" rows="2" placeholder="Add any notes about this activation..."></textarea>
                    </div>
                    
                    <input type="hidden" id="activateMemberId" name="member_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-play-circle me-1"></i> Activate Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function activateMember(memberId) {
    document.getElementById('activateMemberId').value = memberId;
    document.getElementById('activateForm').action = `/admin/members/${memberId}/activate`;
    new bootstrap.Modal(document.getElementById('activateModal')).show();
}
</script>