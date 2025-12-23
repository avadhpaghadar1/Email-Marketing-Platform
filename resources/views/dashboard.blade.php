@extends('layouts.app')

@section('title', 'Dashboard - Email Marketing Platform')

@section('content')
<div class="mb-4 sm:mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
        <i class="fas fa-chart-line text-indigo-600"></i> Dashboard
    </h1>
    <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">Overview of your email marketing campaigns</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
    <!-- Total Leads -->
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Total Leads</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($stats['total_leads']) }}</p>
            </div>
            <div class="bg-blue-100 rounded-full p-3">
                <i class="fas fa-users text-blue-600 text-2xl"></i>
            </div>
        </div>
        <a href="{{ route('leads.index') }}" class="text-blue-600 text-sm mt-4 inline-block hover:underline">
            View all leads →
        </a>
    </div>

    <!-- Total Campaigns -->
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Total Campaigns</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($stats['total_campaigns']) }}</p>
            </div>
            <div class="bg-green-100 rounded-full p-3">
                <i class="fas fa-paper-plane text-green-600 text-2xl"></i>
            </div>
        </div>
        <a href="{{ route('campaigns.index') }}" class="text-green-600 text-sm mt-4 inline-block hover:underline">
            View all campaigns →
        </a>
    </div>

    <!-- Emails Sent -->
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Emails Sent</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($stats['total_emails_sent']) }}</p>
            </div>
            <div class="bg-purple-100 rounded-full p-3">
                <i class="fas fa-envelope text-purple-600 text-2xl"></i>
            </div>
        </div>
        <p class="text-purple-600 text-sm mt-4">
            <i class="fas fa-check-circle"></i> Successfully delivered
        </p>
    </div>

    <!-- Active Outlook Accounts -->
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 border-l-4 border-orange-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 font-medium">Active Accounts</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($stats['active_outlook_accounts']) }}</p>
            </div>
            <div class="bg-orange-100 rounded-full p-3">
                <i class="fas fa-at text-orange-600 text-2xl"></i>
            </div>
        </div>
        <a href="{{ route('outlook-accounts.index') }}" class="text-orange-600 text-sm mt-4 inline-block hover:underline">
            Manage accounts →
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
    <!-- Recent Campaigns -->
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900">
                <i class="fas fa-rocket text-indigo-600"></i> Recent Campaigns
            </h2>
            <a href="{{ route('campaigns.index') }}" class="text-indigo-600 text-sm hover:underline">View all</a>
        </div>
        
        @if($recentCampaigns->count() > 0)
            <div class="space-y-3">
                @foreach($recentCampaigns as $campaign)
                <div class="border-l-4 border-indigo-500 pl-4 py-2">
                    <h3 class="font-semibold text-gray-900">{{ $campaign->name }}</h3>
                    <p class="text-sm text-gray-600 mt-1">{{ Str::limit($campaign->subject, 50) }}</p>
                    <div class="flex items-center mt-2 text-xs text-gray-500">
                        <span class="mr-3">
                            <i class="fas fa-paper-plane mr-1"></i> {{ $campaign->sent_count }} sent
                        </span>
                        <span class="mr-3">
                            <i class="fas fa-at mr-1"></i> {{ $campaign->outlookAccount->email ?? 'N/A' }}
                        </span>
                        <span>
                            <i class="fas fa-clock mr-1"></i> {{ $campaign->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-inbox text-4xl mb-3"></i>
                <p>No campaigns yet. <a href="{{ route('campaigns.create') }}" class="text-indigo-600 hover:underline">Create your first campaign</a></p>
            </div>
        @endif
    </div>

    <!-- Recent Activity Log -->
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900">
                <i class="fas fa-history text-indigo-600"></i> Recent Activity
            </h2>
        </div>
        
        @if($recentLogs->count() > 0)
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @foreach($recentLogs as $log)
                <div class="flex items-start space-x-3 pb-3 border-b border-gray-200 last:border-0">
                    <div class="flex-shrink-0">
                        @if($log->status === 'sent')
                            <div class="bg-green-100 rounded-full p-2">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                        @else
                            <div class="bg-red-100 rounded-full p-2">
                                <i class="fas fa-times text-red-600"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">
                            {{ $log->campaign->name ?? 'N/A' }}
                        </p>
                        <p class="text-sm text-gray-600">
                            To: {{ $log->lead->email ?? 'N/A' }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-clock mr-1"></i> {{ $log->sent_at->diffForHumans() }}
                        </p>
                        @if($log->error_message)
                            <p class="text-xs text-red-600 mt-1">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $log->error_message }}
                            </p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-clipboard-list text-4xl mb-3"></i>
                <p>No activity yet. Start sending campaigns to see activity here.</p>
            </div>
        @endif
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-6 sm:mt-8 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg shadow-lg p-4 sm:p-6 text-white">
    <h2 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4">
        <i class="fas fa-bolt"></i> Quick Actions
    </h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
        <a href="{{ route('leads.create') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-3 sm:p-4 text-center transition">
            <i class="fas fa-user-plus text-2xl sm:text-3xl mb-2"></i>
            <p class="font-semibold text-sm sm:text-base">Add New Lead</p>
        </a>
        <a href="{{ route('campaigns.create') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-3 sm:p-4 text-center transition">
            <i class="fas fa-plus-circle text-2xl sm:text-3xl mb-2"></i>
            <p class="font-semibold text-sm sm:text-base">Create Campaign</p>
        </a>
        <a href="{{ route('scraper.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-3 sm:p-4 text-center transition">
            <i class="fas fa-spider text-2xl sm:text-3xl mb-2"></i>
            <p class="font-semibold text-sm sm:text-base">Scrape Website</p>
        </a>
        <a href="{{ route('outlook-accounts.create') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-3 sm:p-4 text-center transition">
            <i class="fas fa-envelope-open-text text-2xl sm:text-3xl mb-2"></i>
            <p class="font-semibold text-sm sm:text-base">Add Outlook</p>
        </a>
    </div>
</div>
@endsection
