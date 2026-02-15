<!-- Verify Payment Modal -->
<div class="modal fade" id="verifyModal" tabindex="-1" aria-labelledby="verifyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-xl">
            <div class="modal-header bg-gradient-to-r from-green-500 to-green-600 text-white border-0">
                <h5 class="modal-title font-semibold" id="verifyModalLabel">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Verify Payment & Approve Member
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="verifyForm" method="POST">
                @csrf
                <input type="hidden" id="verifyMemberId" name="member_id">
                <div class="modal-body p-6">
                    <div class="space-y-4">
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-blue-700">
                                        Please confirm that you have verified the MPESA transaction code and the member's details before approving.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Verification Notes (Optional)</label>
                            <textarea name="notes" rows="4" class="input-field" placeholder="Add any notes about this verification..."></textarea>
                        </div>
                        
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h6 class="text-sm font-semibold text-yellow-800 mb-2">What happens next?</h6>
                            <ul class="text-xs text-yellow-700 space-y-1">
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 mr-1.5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Member status will be changed to "Active"
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 mr-1.5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Payment status will be marked as "Completed"
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 mr-1.5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Member will receive SMS with membership details
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-gray-50 border-0">
                    <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50 text-sm font-medium" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-lg text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-sm font-medium">
                        Verify & Approve Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>