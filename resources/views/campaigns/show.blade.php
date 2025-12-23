@extends('layouts.app')

@section('title', 'Campaign Details')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ $campaign->name }}</h1>
        <p class="mt-2 text-sm text-gray-600">Campaign details and logs</p>
    </div>
    <div class="flex space-x-3">
        @if($campaign->status == 'draft')
            <a href="{{ route('campaigns.select-leads', $campaign) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                <i class="fas fa-paper-plane mr-2"></i> Send Campaign
            </a>
            <a href="{{ route('campaigns.edit', $campaign) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
        @endif
        <a href="{{ route('campaigns.preview', $campaign) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-indigo-600 rounded-md shadow-sm text-sm font-medium text-indigo-600 bg-white hover:bg-indigo-50">
            <i class="fas fa-eye mr-2"></i> Preview Email
        </a>
    </div>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-envelope text-2xl text-blue-600"></i>
            </div>
            <div class="ml-5">
                <p class="text-sm font-medium text-gray-500">Status</p>
                <p class="mt-1 text-2xl font-semibold text-gray-900">{{ ucfirst($campaign->status) }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-paper-plane text-2xl text-green-600"></i>
            </div>
            <div class="ml-5">
                <p class="text-sm font-medium text-gray-500">Emails Sent</p>
                <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $campaign->sent_count }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-calendar text-2xl text-purple-600"></i>
            </div>
            <div class="ml-5">
                <p class="text-sm font-medium text-gray-500">Created</p>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $campaign->created_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white shadow rounded-lg p-6 mb-8">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Campaign Details</h2>
    <div class="space-y-4">
        <div>
            <h3 class="text-sm font-medium text-gray-500">Subject</h3>
            <p class="mt-1 text-sm text-gray-900">{{ $campaign->subject }}</p>
        </div>
        <div>
            <h3 class="text-sm font-medium text-gray-500">Body</h3>
            <div class="mt-1 text-sm text-gray-900 border rounded p-4 bg-gray-50">
                {!! nl2br(e($campaign->body)) !!}
            </div>
        </div>
    </div>
</div>

<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900">Email Logs</h2>
    </div>
    <div class="p-6">
        @if($campaign->campaignLogs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lead</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Outlook Account</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sent At</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($campaign->campaignLogs as $log)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $log->lead->name }}</div>
                                <div class="text-sm text-gray-500">{{ $log->lead->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $log->outlookAccount->email }}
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
            <p class="text-gray-500">No emails sent yet.</p>
        @endif
    </div>
</div>
@endsection
