@extends('layouts.app')

@section('title', 'Outlook Account Details')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ $outlookAccount->email }}</h1>
        <p class="mt-2 text-sm text-gray-600">Account details and usage statistics</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('outlook-accounts.edit', $outlookAccount) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
            <i class="fas fa-edit mr-2"></i> Edit
        </a>
    </div>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-4 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-chart-line text-2xl text-blue-600"></i>
            </div>
            <div class="ml-5">
                <p class="text-sm font-medium text-gray-500">Sent Today</p>
                <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $outlookAccount->sent_today }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-limit text-2xl text-purple-600"></i>
            </div>
            <div class="ml-5">
                <p class="text-sm font-medium text-gray-500">Daily Limit</p>
                <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $outlookAccount->daily_limit }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-percentage text-2xl text-green-600"></i>
            </div>
            <div class="ml-5">
                <p class="text-sm font-medium text-gray-500">Usage</p>
                <p class="mt-1 text-2xl font-semibold text-gray-900">{{ round(($outlookAccount->sent_today / $outlookAccount->daily_limit) * 100) }}%</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-toggle-on text-2xl {{ $outlookAccount->is_active ? 'text-green-600' : 'text-red-600' }}"></i>
            </div>
            <div class="ml-5">
                <p class="text-sm font-medium text-gray-500">Status</p>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $outlookAccount->is_active ? 'Active' : 'Inactive' }}</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white shadow rounded-lg p-6 mb-8">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Account Information</h2>
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div>
            <h3 class="text-sm font-medium text-gray-500">Email Address</h3>
            <p class="mt-1 text-sm text-gray-900">{{ $outlookAccount->email }}</p>
        </div>

        <div>
            <h3 class="text-sm font-medium text-gray-500">Last Used</h3>
            <p class="mt-1 text-sm text-gray-900">
                {{ $outlookAccount->last_used_at ? $outlookAccount->last_used_at->format('M d, Y h:i A') : 'Never used' }}
            </p>
        </div>

        <div>
            <h3 class="text-sm font-medium text-gray-500">Created At</h3>
            <p class="mt-1 text-sm text-gray-900">{{ $outlookAccount->created_at->format('M d, Y h:i A') }}</p>
        </div>

        <div>
            <h3 class="text-sm font-medium text-gray-500">Updated At</h3>
            <p class="mt-1 text-sm text-gray-900">{{ $outlookAccount->updated_at->format('M d, Y h:i A') }}</p>
        </div>
    </div>
</div>

<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900">Recent Activity</h2>
    </div>
    <div class="p-6">
        @if($outlookAccount->campaignLogs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Campaign</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lead</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sent At</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($outlookAccount->campaignLogs as $log)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $log->campaign->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $log->lead->name }}</div>
                                <div class="text-sm text-gray-500">{{ $log->lead->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($log->status == 'sent') bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $log->sent_at->format('M d, Y h:i A') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">No email activity yet.</p>
        @endif
    </div>
</div>
@endsection
