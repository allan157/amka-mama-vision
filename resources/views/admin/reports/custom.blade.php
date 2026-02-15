@extends('layouts.admin')

@section('title', 'Custom Report Builder - Amka Mama Vision')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.reports.index') }}" class="p-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Custom Report Builder</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Create personalized reports with custom filters, fields, and formats.
                </p>
            </div>
        </div>
    </div>

    <!-- Report Builder Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-amka-primary-50 to-amka-secondary-50">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Configure Your Report
            </h3>
        </div>
        
        <form method="POST" action="{{ route('admin.reports.custom.generate') }}" class="p-6 space-y-6">
            @csrf
            
            <!-- Report Type Selection -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Report Type</label>
                    <div class="space-y-3">
                        <div class="relative flex items-start">
                            <div class="flex items-center h-5">
                                <input type="radio" name="report_type" value="members" id="type_members" 
                                       class="h-4 w-4 text-amka-primary-600 border-gray-300 focus:ring-amka-primary-500"
                                       checked>
                            </div>
                            <div class="ml-3">
                                <label for="type_members" class="text-sm font-medium text-gray-700">Members Report</label>
                                <p class="text-xs text-gray-500">Complete member list with personal information and status</p>
                            </div>
                        </div>
                        
                        <div class="relative flex items-start">
                            <div class="flex items-center h-5">
                                <input type="radio" name="report_type" value="payments" id="type_payments" 
                                       class="h-4 w-4 text-amka-primary-600 border-gray-300 focus:ring-amka-primary-500">
                            </div>
                            <div class="ml-3">
                                <label for="type_payments" class="text-sm font-medium text-gray-700">Payments Report</label>
                                <p class="text-xs text-gray-500">All payment transactions with member details and status</p>
                            </div>
                        </div>
                        
                        <div class="relative flex items-start">
                            <div class="flex items-center h-5">
                                <input type="radio" name="report_type" value="contributions" id="type_contributions" 
                                       class="h-4 w-4 text-amka-primary-600 border-gray-300 focus:ring-amka-primary-500">
                            </div>
                            <div class="ml-3">
                                <label for="type_contributions" class="text-sm font-medium text-gray-700">Contributions Report</label>
                                <p class="text-xs text-gray-500">Member contributions and payment compliance</p>
                            </div>
                        </div>
                        
                        <div class="relative flex items-start">
                            <div class="flex items-center h-5">
                                <input type="radio" name="report_type" value="activities" id="type_activities" 
                                       class="h-4 w-4 text-amka-primary-600 border-gray-300 focus:ring-amka-primary-500">
                            </div>
                            <div class="ml-3">
                                <label for="type_activities" class="text-sm font-medium text-gray-700">Activities Report</label>
                                <p class="text-xs text-gray-500">Events, meetings, and attendance records</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Date Range -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Date Range</label>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">From Date</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <input type="date" name="date_from" value="{{ now()->startOfMonth()->format('Y-m-d') }}" 
                                       class="input-field pl-10" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">To Date</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <input type="date" name="date_to" value="{{ now()->format('Y-m-d') }}" 
                                       class="input-field pl-10" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filters Section -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-sm font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    Filters
                </h4>
                
                <div id="filters-container" class="space-y-4">
                    <!-- Dynamic filters will be added here based on report type -->
                </div>
                
                <button type="button" onclick="addFilter()" 
                        class="mt-2 inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Add Filter
                </button>
            </div>
            
            <!-- Fields Selection -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-sm font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    Select Fields to Include
                </h4>
                
                <div id="fields-container" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Dynamic fields will be loaded here based on report type -->
                </div>
            </div>
            
            <!-- Grouping & Sorting -->
            <div class="border-t border-gray-200 pt-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Group By</label>
                        <select name="group_by" class="input-field">
                            <option value="day">Day</option>
                            <option value="week">Week</option>
                            <option value="month" selected>Month</option>
                            <option value="year">Year</option>
                            <option value="none">No Grouping</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Group results by time period</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                        <select name="sort_by" class="input-field">
                            <option value="created_at">Date</option>
                            <option value="amount">Amount</option>
                            <option value="name">Name</option>
                        </select>
                        <select name="sort_direction" class="input-field mt-2">
                            <option value="desc">Descending</option>
                            <option value="asc">Ascending</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Export Options -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-sm font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export Format
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="relative block p-4 border-2 rounded-lg cursor-pointer hover:border-amka-primary-500 transition-colors">
                        <input type="radio" name="export_format" value="pdf" class="sr-only" checked>
                        <div class="text-center">
                            <div class="w-12 h-12 mx-auto bg-red-100 rounded-lg flex items-center justify-center mb-2">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="block text-sm font-medium text-gray-700">PDF</span>
                            <span class="text-xs text-gray-500">Printable document</span>
                        </div>
                    </label>
                    
                    <label class="relative block p-4 border-2 rounded-lg cursor-pointer hover:border-amka-primary-500 transition-colors">
                        <input type="radio" name="export_format" value="excel" class="sr-only">
                        <div class="text-center">
                            <div class="w-12 h-12 mx-auto bg-green-100 rounded-lg flex items-center justify-center mb-2">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <span class="block text-sm font-medium text-gray-700">Excel</span>
                            <span class="text-xs text-gray-500">Spreadsheet</span>
                        </div>
                    </label>
                    
                    <label class="relative block p-4 border-2 rounded-lg cursor-pointer hover:border-amka-primary-500 transition-colors">
                        <input type="radio" name="export_format" value="csv" class="sr-only">
                        <div class="text-center">
                            <div class="w-12 h-12 mx-auto bg-blue-100 rounded-lg flex items-center justify-center mb-2">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                                </svg>
                            </div>
                            <span class="block text-sm font-medium text-gray-700">CSV</span>
                            <span class="text-xs text-gray-500">Data export</span>
                        </div>
                    </label>
                </div>
            </div>
            
            <!-- Additional Options -->
            <div class="border-t border-gray-200 pt-6">
                <div class="flex items-center space-x-6">
                    <div class="flex items-center">
                        <input type="checkbox" name="include_charts" id="include_charts" 
                               class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300 rounded">
                        <label for="include_charts" class="ml-2 text-sm text-gray-700">
                            Include charts and visualizations
                        </label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="include_summary" id="include_summary" 
                               class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300 rounded" checked>
                        <label for="include_summary" class="ml-2 text-sm text-gray-700">
                            Include summary statistics
                        </label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="send_email" id="send_email" 
                               class="h-4 w-4 text-amka-primary-600 focus:ring-amka-primary-500 border-gray-300 rounded">
                        <label for="send_email" class="ml-2 text-sm text-gray-700">
                            Email report to me
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="border-t border-gray-200 pt-6 flex justify-end space-x-3">
                <button type="button" onclick="resetForm()" 
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Reset
                </button>
                <button type="submit" 
                        class="inline-flex items-center px-6 py-2 border border-transparent rounded-lg text-sm font-medium text-white bg-gradient-to-r from-amka-primary-600 to-amka-secondary-600 hover:from-amka-primary-700 hover:to-amka-secondary-700">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Generate Report
                </button>
            </div>
        </form>
    </div>
    
    <!-- Saved Reports -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-2 text-amka-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                </svg>
                Saved Reports
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Sample saved reports - these would come from database -->
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center mr-2">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-sm font-bold text-gray-900">Monthly Member Report</h4>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Members • Last 30 days • Grouped by week</p>
                            <p class="text-xs text-gray-400 mt-1">Generated 5 times • Last: 2 days ago</p>
                        </div>
                        <div class="flex space-x-2">
                            <button class="text-gray-400 hover:text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                            </button>
                            <button class="text-gray-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center mr-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-sm font-bold text-gray-900">Quarterly Financial Summary</h4>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Payments • Q1 2024 • By payment type</p>
                            <p class="text-xs text-gray-400 mt-1">Generated 3 times • Last: 1 week ago</p>
                        </div>
                        <div class="flex space-x-2">
                            <button class="text-gray-400 hover:text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                            </button>
                            <button class="text-gray-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center mr-2">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-sm font-bold text-gray-900">Nairobi Members Directory</h4>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Members • Nairobi County • Active status</p>
                            <p class="text-xs text-gray-400 mt-1">Generated 2 times • Last: 3 weeks ago</p>
                        </div>
                        <div class="flex space-x-2">
                            <button class="text-gray-400 hover:text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                            </button>
                            <button class="text-gray-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 text-center">
                <button class="text-sm text-amka-primary-600 hover:text-amka-primary-700">
                    View All Saved Reports →
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Dynamic filter and field management
document.addEventListener('DOMContentLoaded', function() {
    loadFields('members');
    loadFilters('members');
});

// Handle report type change
document.querySelectorAll('input[name="report_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        loadFields(this.value);
        loadFilters(this.value);
    });
});

// Load fields based on report type
function loadFields(reportType) {
    const fieldsContainer = document.getElementById('fields-container');
    let fields = '';
    
    switch(reportType) {
        case 'members':
            fields = `
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="membership_number" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Membership Number</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="full_name" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Full Name</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="national_id" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">National ID</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="phone" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Phone Number</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="email" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Email</span>
                    </label>
                </div>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="county" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">County</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="status" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Status</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="membership_type" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Membership Type</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="registration_date" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Registration Date</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="total_payments" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Total Payments</span>
                    </label>
                </div>
            `;
            break;
            
        case 'payments':
            fields = `
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="transaction_id" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Transaction ID</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="member_name" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Member Name</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="amount" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Amount</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="payment_type" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Payment Type</span>
                    </label>
                </div>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="payment_method" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Payment Method</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="status" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Status</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="payment_date" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Payment Date</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="receipt_number" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Receipt Number</span>
                    </label>
                </div>
            `;
            break;
            
        case 'contributions':
            fields = `
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="member_name" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Member Name</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="contribution_type" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Contribution Type</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="amount" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Amount</span>
                    </label>
                </div>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="month" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Month/Year</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="payment_date" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Payment Date</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="status" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Status</span>
                    </label>
                </div>
            `;
            break;
            
        case 'activities':
            fields = `
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="title" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Activity Title</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="activity_type" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Activity Type</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="date" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Date</span>
                    </label>
                </div>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="venue" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Venue</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="participants" checked class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Participants</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[]" value="status" class="h-4 w-4 text-amka-primary-600 rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Status</span>
                    </label>
                </div>
            `;
            break;
    }
    
    fieldsContainer.innerHTML = fields;
}

// Load filters based on report type
function loadFilters(reportType) {
    const filtersContainer = document.getElementById('filters-container');
    let filters = '';
    
    switch(reportType) {
        case 'members':
            filters = `
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 filter-row">
                    <div>
                        <select class="input-field text-sm filter-field">
                            <option value="status">Status</option>
                            <option value="county">County</option>
                            <option value="membership_type">Membership Type</option>
                            <option value="marital_status">Marital Status</option>
                            <option value="occupation">Occupation</option>
                        </select>
                    </div>
                    <div>
                        <select class="input-field text-sm filter-operator">
                            <option value="=">Equals</option>
                            <option value="!=">Not Equals</option>
                            <option value="like">Contains</option>
                        </select>
                    </div>
                    <div>
                        <input type="text" class="input-field text-sm filter-value" placeholder="Value">
                    </div>
                    <div class="flex items-center justify-end">
                        <button type="button" onclick="removeFilter(this)" class="text-red-600 hover:text-red-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            `;
            break;
            
        default:
            filters = `
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 filter-row">
                    <div>
                        <select class="input-field text-sm filter-field">
                            <option value="status">Status</option>
                            <option value="type">Type</option>
                            <option value="method">Method</option>
                        </select>
                    </div>
                    <div>
                        <select class="input-field text-sm filter-operator">
                            <option value="=">Equals</option>
                            <option value="!=">Not Equals</option>
                        </select>
                    </div>
                    <div>
                        <input type="text" class="input-field text-sm filter-value" placeholder="Value">
                    </div>
                    <div class="flex items-center justify-end">
                        <button type="button" onclick="removeFilter(this)" class="text-red-600 hover:text-red-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            `;
    }
    
    filtersContainer.innerHTML = filters;
}

// Add new filter row
function addFilter() {
    const filtersContainer = document.getElementById('filters-container');
    const currentReportType = document.querySelector('input[name="report_type"]:checked').value;
    
    let newFilter = '';
    
    if (currentReportType === 'members') {
        newFilter = `
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 filter-row">
                <div>
                    <select class="input-field text-sm filter-field">
                        <option value="status">Status</option>
                        <option value="county">County</option>
                        <option value="membership_type">Membership Type</option>
                        <option value="marital_status">Marital Status</option>
                        <option value="occupation">Occupation</option>
                    </select>
                </div>
                <div>
                    <select class="input-field text-sm filter-operator">
                        <option value="=">Equals</option>
                        <option value="!=">Not Equals</option>
                        <option value="like">Contains</option>
                    </select>
                </div>
                <div>
                    <input type="text" class="input-field text-sm filter-value" placeholder="Value">
                </div>
                <div class="flex items-center justify-end">
                    <button type="button" onclick="removeFilter(this)" class="text-red-600 hover:text-red-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `;
    } else {
        newFilter = `
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 filter-row">
                <div>
                    <select class="input-field text-sm filter-field">
                        <option value="status">Status</option>
                        <option value="type">Type</option>
                        <option value="method">Method</option>
                    </select>
                </div>
                <div>
                    <select class="input-field text-sm filter-operator">
                        <option value="=">Equals</option>
                        <option value="!=">Not Equals</option>
                    </select>
                </div>
                <div>
                    <input type="text" class="input-field text-sm filter-value" placeholder="Value">
                </div>
                <div class="flex items-center justify-end">
                    <button type="button" onclick="removeFilter(this)" class="text-red-600 hover:text-red-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `;
    }
    
    filtersContainer.insertAdjacentHTML('beforeend', newFilter);
}

// Remove filter row
function removeFilter(button) {
    button.closest('.filter-row').remove();
}

// Reset form
function resetForm() {
    if (confirm('Reset all report builder settings?')) {
        document.querySelector('form').reset();
        loadFields('members');
        loadFilters('members');
    }
}
</script>

<style>
.filter-row {
    transition: all 0.3s ease;
}
</style>
@endsection