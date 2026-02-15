{{-- resources/views/admin/settings/health.blade.php --}}
@extends('admin.settings.index')

@section('settings-content')
<div class="max-w-4xl">
    <!-- System Health Header -->
    <div class="mb-6">
        <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-2xl shadow-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold">System Health Check</h2>
                    <p class="text-green-100 mt-2">Real-time status of your system components</p>
                </div>
                <div class="text-right">
                    <div class="text-5xl font-bold">{{ now()->format('H:i') }}</div>
                    <p class="text-green-100 text-sm">Last checked</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Health Checks Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($checks as $key => $check)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    @if($key == 'database')
                        <i class="fas fa-database text-2xl text-indigo-600 mr-3"></i>
                    @elseif($key == 'cache')
                        <i class="fas fa-bolt text-2xl text-yellow-600 mr-3"></i>
                    @elseif($key == 'storage')
                        <i class="fas fa-hdd text-2xl text-blue-600 mr-3"></i>
                    @elseif($key == 'uploads')
                        <i class="fas fa-upload text-2xl text-green-600 mr-3"></i>
                    @elseif($key == 'backups')
                        <i class="fas fa-archive text-2xl text-purple-600 mr-3"></i>
                    @elseif($key == 'smtp')
                        <i class="fas fa-envelope text-2xl text-red-600 mr-3"></i>
                    @elseif($key == 'disk_space')
                        <i class="fas fa-chart-pie text-2xl text-pink-600 mr-3"></i>
                    @elseif($key == 'memory_limit')
                        <i class="fas fa-memory text-2xl text-gray-600 mr-3"></i>
                    @endif
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ ucwords(str_replace('_', ' ', $key)) }}</h3>
                        <p class="text-sm text-gray-500">{{ $check['message'] }}</p>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    @if($check['status'])
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            Healthy
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            Critical
                        </span>
                    @endif
                </div>
            </div>
            
            @if($key == 'disk_space')
            <div class="mt-4">
                <div class="flex items-center justify-between text-sm mb-1">
                    <span class="text-gray-600">Available Space</span>
                    <span class="font-semibold text-gray-900">{{ round(disk_free_space(base_path()) / 1024 / 1024 / 1024, 2) }} GB</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    @php
                        $total = disk_total_space(base_path());
                        $free = disk_free_space(base_path());
                        $used = $total - $free;
                        $percentage = ($used / $total) * 100;
                    @endphp
                    <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                </div>
                <div class="flex items-center justify-between text-xs text-gray-500 mt-1">
                    <span>{{ round($used / 1024 / 1024 / 1024, 2) }} GB used</span>
                    <span>{{ round($free / 1024 / 1024 / 1024, 2) }} GB free</span>
                </div>
            </div>
            @endif

            @if($key == 'memory_limit')
            <div class="mt-4">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-600">Current Limit</span>
                    <span class="font-semibold text-gray-900">{{ ini_get('memory_limit') }}</span>
                </div>
                <div class="flex items-center justify-between text-sm mt-1">
                    <span class="text-gray-600">Recommended</span>
                    <span class="font-semibold text-gray-900">128M+</span>
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <!-- System Information -->
    <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">System Information</h3>
        </div>
        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Laravel Version</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ app()->version() }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">PHP Version</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ phpversion() }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Database</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ config('database.default') }} - {{ DB::connection()->getPdo()->getAttribute(PDO::ATTR_SERVER_VERSION) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Server Software</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Environment</dt>
                    <dd class="mt-1">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            @if(app()->environment('production')) bg-red-100 text-red-800
                            @elseif(app()->environment('local')) bg-green-100 text-green-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ app()->environment() }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Debug Mode</dt>
                    <dd class="mt-1">
                        @if(config('app.debug'))
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Enabled</span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Disabled</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Maintenance Mode Control -->
    <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Maintenance Mode</h3>
        </div>
        <div class="p-6">
            @if(app()->isDownForMaintenance())
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-700">Maintenance mode is currently <span class="font-semibold text-red-600">ENABLED</span></p>
                        <p class="text-xs text-gray-500 mt-1">Your site is not accessible to regular users</p>
                    </div>
                    <form action="{{ route('admin.settings.maintenance') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="disable">
                        <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                            <i class="fas fa-play mr-2"></i>
                            Disable Maintenance Mode
                        </button>
                    </form>
                </div>
            @else
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-700">Maintenance mode is currently <span class="font-semibold text-green-600">DISABLED</span></p>
                        <p class="text-xs text-gray-500 mt-1">Your site is accessible to all users</p>
                    </div>
                    <form action="{{ route('admin.settings.maintenance') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="enable">
                        <div class="flex items-center space-x-3">
                            <input type="text" name="secret" placeholder="Secret bypass code" 
                                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent text-sm"
                                   value="amka-mama-secret">
                            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                                <i class="fas fa-pause mr-2"></i>
                                Enable Maintenance Mode
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection