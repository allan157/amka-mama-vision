{{-- resources/views/admin/settings/backups.blade.php --}}
@extends('admin.settings.index')

@section('settings-content')
<div class="max-w-6xl">
    <!-- Create Backup Button -->
    <div class="mb-6 flex justify-end">
        <form action="{{ route('admin.settings.backups') }}" method="POST" class="inline">
            @csrf
            <input type="hidden" name="action" value="create">
            <button type="submit" 
                    class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-colors duration-200">
                <i class="fas fa-database mr-2"></i>
                Create Backup Now
            </button>
        </form>
    </div>

    <!-- Backups List -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Database Backups</h3>
            <p class="text-sm text-gray-500 mt-1">Manage your system backups</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Backup Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($backups as $backup)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <i class="fas fa-archive text-gray-400 mr-3"></i>
                                <span class="text-sm font-medium text-gray-900">{{ $backup->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($backup->type == 'manual') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($backup->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $backup->formatted_file_size }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $backup->creator->name ?? 'System' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $backup->created_at->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                {{ ucfirst($backup->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-3">
                                <form action="{{ route('admin.settings.backups') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="action" value="restore">
                                    <input type="hidden" name="backup_id" value="{{ $backup->id }}">
                                    <button type="submit" onclick="return confirm('Are you sure you want to restore this backup? Current data will be overwritten.')"
                                            class="text-indigo-600 hover:text-indigo-900">
                                        <i class="fas fa-undo-alt"></i>
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.settings.backups') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="action" value="download">
                                    <input type="hidden" name="backup_id" value="{{ $backup->id }}">
                                    <button type="submit" class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-download"></i>
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.settings.backups') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="backup_id" value="{{ $backup->id }}">
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this backup?')"
                                            class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-database text-gray-400 text-4xl mb-3"></i>
                                <p class="text-gray-500 text-sm">No backups found</p>
                                <p class="text-gray-400 text-xs mt-1">Create your first backup to protect your data</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($backups->hasPages())
        <div class="px-6 py-4 bg-white border-t border-gray-200">
            {{ $backups->links() }}
        </div>
        @endif
    </div>

    <!-- Backup Info -->
    <div class="mt-6 bg-blue-50 rounded-xl p-6">
        <div class="flex items-start space-x-3">
            <i class="fas fa-info-circle text-blue-600 mt-1"></i>
            <div>
                <h4 class="text-sm font-semibold text-blue-800">About Database Backups</h4>
                <p class="text-sm text-blue-700 mt-1">
                    Backups include all database tables and data. Files and media are not included in database backups.
                    For complete system backups, please use your hosting control panel or server backup solutions.
                </p>
                <ul class="mt-2 text-sm text-blue-700 list-disc list-inside">
                    <li>Backups are stored in the storage/app/backups directory</li>
                    <li>Automatic backups can be configured in System Settings</li>
                    <li>Old backups are automatically cleaned up based on retention policy</li>
                    <li>Always download important backups for off-site storage</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection