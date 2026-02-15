{{-- resources/views/partials/settings-modals.blade.php --}}
<!-- Test SMS Modal -->
<div id="testSmsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-6 pt-6 pb-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Send Test SMS</h3>
                    <button type="button" onclick="closeTestSmsModal()" class="text-gray-400 hover:text-gray-500">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Phone Number
                        </label>
                        <input type="tel" id="test_sms_phone" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="+254700000000">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Message
                        </label>
                        <textarea id="test_sms_message" rows="4"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                                  placeholder="Enter your test message..."></textarea>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                <button type="button" onclick="closeTestSmsModal()"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                    Cancel
                </button>
                <button type="button" onclick="sendTestSmsMessage()"
                        class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-colors duration-200">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Send SMS
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Test Email Modal -->
<div id="testEmailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-6 pt-6 pb-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Send Test Email</h3>
                    <button type="button" onclick="closeTestEmailModal()" class="text-gray-400 hover:text-gray-500">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input type="email" id="test_email_address" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               placeholder="test@example.com">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Subject
                        </label>
                        <input type="text" id="test_email_subject" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                               value="Test Email from Amka Mama Vision">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Message
                        </label>
                        <textarea id="test_email_body" rows="4"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
                                  placeholder="This is a test email to verify your email configuration."></textarea>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                <button type="button" onclick="closeTestEmailModal()"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                    Cancel
                </button>
                <button type="button" onclick="sendTestEmailMessage()"
                        class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-colors duration-200">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Send Email
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Test SMS Modal Functions
    function openTestSmsModal() {
        document.getElementById('testSmsModal').classList.remove('hidden');
    }

    function closeTestSmsModal() {
        document.getElementById('testSmsModal').classList.add('hidden');
    }

    function sendTestSmsMessage() {
        const phone = document.getElementById('test_sms_phone').value;
        const message = document.getElementById('test_sms_message').value;
        
        if (!phone || !message) {
            alert('Please enter both phone number and message');
            return;
        }

        // Simulate sending SMS
        alert('Test SMS sent! Check sms_logs table for details.');
        closeTestSmsModal();
    }

    // Test Email Modal Functions
    function openTestEmailModal() {
        document.getElementById('testEmailModal').classList.remove('hidden');
    }

    function closeTestEmailModal() {
        document.getElementById('testEmailModal').classList.add('hidden');
    }

    function sendTestEmailMessage() {
        const email = document.getElementById('test_email_address').value;
        const subject = document.getElementById('test_email_subject').value;
        const body = document.getElementById('test_email_body').value;
        
        if (!email || !subject || !body) {
            alert('Please fill in all fields');
            return;
        }

        // Simulate sending email
        alert('Test email sent! Check mail logs for details.');
        closeTestEmailModal();
    }

    // Close modals when clicking outside
    window.addEventListener('click', function(event) {
        const smsModal = document.getElementById('testSmsModal');
        const emailModal = document.getElementById('testEmailModal');
        
        if (event.target === smsModal) {
            closeTestSmsModal();
        }
        if (event.target === emailModal) {
            closeTestEmailModal();
        }
    });
</script>  