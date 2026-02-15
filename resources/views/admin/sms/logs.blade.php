@extends('layouts.admin')

@section('title', 'SMS Logs - Amka Mama Vision')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">SMS Logs</h1>
            <p class="mt-1 text-sm text-gray-600">
                View all SMS messages sent through the system.
            </p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('admin.sms.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to SMS
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="GET" action="{{ route('admin.sms.logs') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="input-field" 
                           placeholder="Phone number or message">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="input-field">
                        <option value="">All Status</option>
                        <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="input-field">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="input-field">
                </div>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.sms.logs') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Clear Filters
                </a>
                <button type="submit" class="px-4 py-2 bg-amka-primary-600 text-white rounded-lg text-sm font-medium hover:bg-amka-primary-700">
                    Apply Filters
                </button>
            </div>
        </form>
    </div>

    <!-- SMS Logs Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Time
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Phone Number
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Message
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Message ID
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Sent By
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $log->sent_at ? \Carbon\Carbon::parse($log->sent_at)->format('d/m/Y H:i:s') : 'N/A' }}</div>
                            <div class="text-xs text-gray-500">{{ $log->sent_at ? \Carbon\Carbon::parse($log->sent_at)->diffForHumans() : '' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-mono text-gray-900">{{ $log->phone_number }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-md break-words">{{ $log->message }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($log->status == 'sent')
                                <span class="badge badge-info">Sent</span>
                            @elseif($log->status == 'delivered')
                                <span class="badge badge-success">Delivered</span>
                            @elseif($log->status == 'failed')
                                <span class="badge badge-danger">Failed</span>
                            @else
                                <span class="badge badge-warning">{{ ucfirst($log->status) }}</span>
                            @endif
                            
                            @if($log->demo_mode)
                                <span class="ml-1 inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Demo
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-xs font-mono text-gray-500">{{ $log->message_id ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $log->sent_by ? $log->user->name ?? 'Admin' : 'System' }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <h3 class="mt-4 text-lg font-medium text-gray-900">No SMS logs found</h3>
                                <p class="mt-1 text-sm text-gray-500">No messages have been sent yet.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 bg-white border-t border-gray-200">
            {{ $logs->links() }}
        </div>
    </div>

    <!-- Demo Mode Info -->
    <div class="bg-yellow-50 rounded-xl p-6 border border-yellow-200">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-yellow-800">SMS Demo Mode Information</h3>
                <div class="mt-2 text-sm text-yellow-700">
                    <p>Currently running in demo mode. No actual SMS messages are being sent to real phone numbers.</p>
                    <p class="mt-1">To enable real SMS:</p>
                    <ul class="list-disc list-inside mt-1 space-y-1">
                        <li>Register for Africa's Talking API at <a href="https://africastalking.com" target="_blank" class="underline">africastalking.com</a></li>
                        <li>Update your <code class="bg-yellow-100 px-1 py-0.5 rounded">.env</code> file with your credentials</li>
                        <li>Change <code class="bg-yellow-100 px-1 py-0.5 rounded">SMS_DRIVER</code> from <code class="bg-yellow-100 px-1 py-0.5 rounded">placeholder</code> to <code class="bg-yellow-100 px-1 py-0.5 rounded">africastalking</code></li>
                        <li>Update <code class="bg-yellow-100 px-1 py-0.5 rounded">app/Services/SMS/SMSServiceProvider.php</code> to use the real service</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection