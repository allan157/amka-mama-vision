{{-- resources/views/admin/settings/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'System Settings')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl shadow-xl p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white">System Settings</h1>
                    <p class="text-purple-100 mt-2">Configure and manage your system settings</p>
                </div>
                <div class="flex space-x-3">
                    <form id="clear-cache-form" action="{{ route('admin.settings.cache') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" 
                                class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-broom mr-2"></i>Clear Cache
                        </button>
                    </form>
                    <form id="optimize-form" action="{{ route('admin.settings.cache') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="action" value="optimize">
                        <button type="submit"
                                class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-tachometer-alt mr-2"></i>Optimize
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Settings Tabs -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="border-b border-gray-200">
                <nav class="flex -mb-px overflow-x-auto">
                    <a href="{{ route('admin.settings.organization') }}" 
                       class="group inline-flex items-center px-6 py-4 border-b-2 {{ request()->routeIs('admin.settings.organization') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        <i class="fas fa-building mr-2"></i>
                        Organization
                    </a>
                    <a href="{{ route('admin.settings.payment') }}" 
                       class="group inline-flex items-center px-6 py-4 border-b-2 {{ request()->routeIs('admin.settings.payment') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        <i class="fas fa-credit-card mr-2"></i>
                        Payment
                    </a>
                    <a href="{{ route('admin.settings.sms') }}" 
                       class="group inline-flex items-center px-6 py-4 border-b-2 {{ request()->routeIs('admin.settings.sms') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        <i class="fas fa-sms mr-2"></i>
                        SMS
                    </a>
                    <a href="{{ route('admin.settings.email') }}" 
                       class="group inline-flex items-center px-6 py-4 border-b-2 {{ request()->routeIs('admin.settings.email') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        <i class="fas fa-envelope mr-2"></i>
                        Email
                    </a>
                    <a href="{{ route('admin.settings.system') }}" 
                       class="group inline-flex items-center px-6 py-4 border-b-2 {{ request()->routeIs('admin.settings.system') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        <i class="fas fa-cog mr-2"></i>
                        System
                    </a>
                    <a href="{{ route('admin.settings.users') }}" 
                       class="group inline-flex items-center px-6 py-4 border-b-2 {{ request()->routeIs('admin.settings.users') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        <i class="fas fa-users-cog mr-2"></i>
                        Users & Roles
                    </a>
                    <a href="{{ route('admin.settings.roles') }}" 
                       class="group inline-flex items-center px-6 py-4 border-b-2 {{ request()->routeIs('admin.settings.roles') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        <i class="fas fa-shield-alt mr-2"></i>
                        Permissions
                    </a>
                    <a href="{{ route('admin.settings.activity-logs') }}" 
                       class="group inline-flex items-center px-6 py-4 border-b-2 {{ request()->routeIs('admin.settings.activity-logs') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        <i class="fas fa-history mr-2"></i>
                        Activity Logs
                    </a>
                    <a href="{{ route('admin.settings.backups') }}" 
                       class="group inline-flex items-center px-6 py-4 border-b-2 {{ request()->routeIs('admin.settings.backups') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        <i class="fas fa-database mr-2"></i>
                        Backups
                    </a>
                    <a href="{{ route('admin.settings.health') }}" 
                       class="group inline-flex items-center px-6 py-4 border-b-2 {{ request()->routeIs('admin.settings.health') ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        <i class="fas fa-heartbeat mr-2"></i>
                        System Health
                    </a>
                </nav>
            </div>
            
            <div class="p-6">
                @yield('settings-content')
            </div>
        </div>
    </div>
</div>

@include('partials.settings-modals')
@endsection

@push('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltips = document.querySelectorAll('[data-toggle="tooltip"]');
        tooltips.forEach(function(tooltip) {
            new bootstrap.Tooltip(tooltip);
        });
    });
</script>
@endpush