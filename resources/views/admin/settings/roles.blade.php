{{-- resources/views/admin/settings/roles.blade.php --}}
@extends('admin.settings.index')

@section('settings-content')
<div class="max-w-6xl">
    <!-- Add Role Button -->
    <div class="mb-6 flex justify-end">
        <button type="button" onclick="openRoleModal()"
                class="px-4 py-2 bg-gradient-to-r from-green-600 to-teal-600 text-white rounded-lg hover:from-green-700 hover:to-teal-700 transition-colors duration-200">
            <i class="fas fa-plus-circle mr-2"></i>
            Add New Role
        </button>
    </div>

    <!-- Roles List -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        @foreach($roles as $role)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $role->name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $role->description }}</p>
                    </div>
                    <div class="flex space-x-2">
                        @if($role->slug !== 'super-admin')
                        <button onclick="editRole({{ $role->id }})" 
                                class="text-indigo-600 hover:text-indigo-900 p-2">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteRole({{ $role->id }})" 
                                class="text-red-600 hover:text-red-900 p-2">
                            <i class="fas fa-trash"></i>
                        </button>
                        @else
                        <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-semibold rounded-full">
                            System Role
                        </span>
                        @endif
                    </div>
                </div>
                
                <div class="border-t border-gray-200 pt-4">
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Permissions ({{ $role->permissions->count() }})
                    </h4>
                    <div class="flex flex-wrap gap-1 max-h-32 overflow-y-auto">
                        @foreach($role->permissions->take(10) as $permission)
                            <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                                {{ $permission->name }}
                            </span>
                        @endforeach
                        @if($role->permissions->count() > 10)
                            <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                                +{{ $role->permissions->count() - 10 }} more
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="border-t border-gray-200 pt-4 mt-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Users assigned:</span>
                        <span class="font-semibold text-gray-900">{{ $role->users->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Permissions Matrix -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Permissions Matrix</h3>
            <p class="text-sm text-gray-500 mt-1">View and manage permissions across all roles</p>
        </div>
        
        <div class="p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Permission Group
                        </th>
                        @foreach($roles as $role)
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $role->name }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($permissions as $group => $groupPermissions)
                        <tr>
                            <td colspan="{{ count($roles) + 1 }}" class="px-4 py-2 bg-gray-50">
                                <span class="text-xs font-semibold text-gray-700 uppercase">{{ $group }}</span>
                            </td>
                        </tr>
                        @foreach($groupPermissions as $permission)
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-700">
                                {{ $permission->name }}
                            </td>
                            @foreach($roles as $role)
                            <td class="px-4 py-2 text-center">
                                @if($role->permissions->contains('id', $permission->id))
                                    <i class="fas fa-check-circle text-green-500"></i>
                                @else
                                    <i class="fas fa-times-circle text-gray-300"></i>
                                @endif
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Role Modal -->
<div id="roleModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <form action="{{ route('admin.settings.roles') }}" method="POST">
                @csrf
                <input type="hidden" name="role_id" id="role_id">
                
                <div class="bg-white px-6 pt-6 pb-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900" id="role-modal-title">Add New Role</h3>
                        <button type="button" onclick="closeRoleModal()" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Role Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="role_name" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Slug <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="slug" id="role_slug" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent lowercase">
                            <p class="mt-1 text-xs text-gray-500">Unique identifier (e.g., admin, manager, viewer)</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea name="description" id="role_description" rows="2"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                Permissions
                            </label>
                            <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-lg p-4">
                                @foreach($permissions as $group => $groupPermissions)
                                    <div class="mb-4">
                                        <h4 class="text-xs font-semibold text-gray-500 uppercase mb-2">{{ $group }}</h4>
                                        <div class="grid grid-cols-2 gap-2">
                                            @foreach($groupPermissions as $permission)
                                                <label class="flex items-center space-x-2">
                                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                    <span class="text-sm text-gray-700">{{ $permission->name }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                    <button type="button" onclick="closeRoleModal()"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-colors duration-200">
                        <i class="fas fa-save mr-2"></i>
                        Save Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Role Form -->
<form id="delete-role-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
    function openRoleModal() {
        document.getElementById('roleModal').classList.remove('hidden');
        document.getElementById('role-modal-title').textContent = 'Add New Role';
        document.getElementById('role_id').value = '';
        document.getElementById('role_name').value = '';
        document.getElementById('role_slug').value = '';
        document.getElementById('role_description').value = '';
        document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = false);
    }

    function closeRoleModal() {
        document.getElementById('roleModal').classList.add('hidden');
    }

    function editRole(roleId) {
        fetch(`/admin/settings/roles/${roleId}/edit`)
            .then(response => response.json())
            .then(role => {
                document.getElementById('roleModal').classList.remove('hidden');
                document.getElementById('role-modal-title').textContent = 'Edit Role';
                document.getElementById('role_id').value = role.id;
                document.getElementById('role_name').value = role.name;
                document.getElementById('role_slug').value = role.slug;
                document.getElementById('role_description').value = role.description || '';
                
                // Check permissions
                document.querySelectorAll('input[name="permissions[]"]').forEach(cb => {
                    cb.checked = role.permissions.includes(parseInt(cb.value));
                });
            });
    }

    function deleteRole(roleId) {
        if (confirm('Are you sure you want to delete this role? Users with this role will lose their permissions.')) {
            const form = document.getElementById('delete-role-form');
            form.action = `/admin/settings/roles/${roleId}`;
            form.submit();
        }
    }

    // Auto-generate slug from name
    document.getElementById('role_name').addEventListener('input', function() {
        if (!document.getElementById('role_id').value) {
            document.getElementById('role_slug').value = this.value
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-|-$/g, '');
        }
    });

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('roleModal');
        if (event.target === modal) {
            closeRoleModal();
        }
    });
</script>
@endpush
@endsection