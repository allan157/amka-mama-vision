<!-- Send SMS Message Modal -->
<div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="messageModalLabel">
                    <i class="fas fa-sms me-2"></i> Send SMS Message
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="messageForm" method="POST" action="{{ route('admin.sms.send') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="recipient_phone" class="form-label">Recipient Phone</label>
                        <input type="tel" class="form-control" id="recipient_phone" name="phone_number" 
                               value="{{ old('phone_number') }}" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="message_template" class="form-label">Message Template</label>
                        <select class="form-select" id="message_template" onchange="loadTemplate()">
                            <option value="">Select a template</option>
                            <option value="Dear {name}, your Amka Mama Vision membership has been approved. Welcome!">Approval Message</option>
                            <option value="Dear {name}, this is a reminder for our upcoming meeting on {date} at {venue}.">Meeting Reminder</option>
                            <option value="Dear {name}, your contribution of KES {amount} is due on {due_date}. Please make payment.">Contribution Reminder</option>
                            <option value="Happy Birthday {name}! Amka Mama Vision celebrates you today.">Birthday Wish</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="message" name="message" rows="4" 
                                  maxlength="160" required></textarea>
                        <div class="form-text d-flex justify-content-between">
                            <span>Character limit: 160</span>
                            <span id="charCount">0/160</span>
                        </div>
                    </div>
                    
                    <input type="hidden" id="messageMemberId" name="member_id">
                    <input type="hidden" name="demo_mode" value="{{ setting('sms_demo_mode', true) ? 1 : 0 }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i> Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function sendMessage(memberId, phoneNumber) {
    document.getElementById('messageMemberId').value = memberId;
    document.getElementById('recipient_phone').value = phoneNumber;
    
    // Pre-fill with member name if available
    const memberName = document.querySelector('.member-name')?.textContent || 'Member';
    document.getElementById('messageMemberName').value = memberName;
    
    new bootstrap.Modal(document.getElementById('messageModal')).show();
}

function loadTemplate() {
    const template = document.getElementById('message_template').value;
    const messageField = document.getElementById('message');
    
    if (template) {
        messageField.value = template;
        updateCharCount();
    }
}

function updateCharCount() {
    const message = document.getElementById('message').value;
    document.getElementById('charCount').textContent = message.length + '/160';
}

document.getElementById('message')?.addEventListener('input', updateCharCount);
</script>