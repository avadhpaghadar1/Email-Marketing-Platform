@extends('layouts.app')

@section('title', 'Web Scraper')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Web Scraper</h1>
    <p class="mt-2 text-sm text-gray-600">Extract emails and phone numbers from websites</p>
</div>

@if(session('results'))
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-blue-900 mb-4">Scraping Results</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <p class="text-sm text-blue-700">Emails Found</p>
            <p class="text-2xl font-bold text-blue-900">{{ count(session('results')['emails']) }}</p>
        </div>
        <div>
            <p class="text-sm text-blue-700">Phones Found</p>
            <p class="text-2xl font-bold text-blue-900">{{ count(session('results')['phones']) }}</p>
        </div>
        <div>
            <p class="text-sm text-blue-700">Leads Imported</p>
            <p class="text-2xl font-bold text-blue-900">{{ session('results')['imported'] }}</p>
        </div>
    </div>
    
    @if(count(session('results')['emails']) > 0)
    <div class="mt-4">
        <h4 class="text-sm font-medium text-blue-900 mb-2">Found Emails:</h4>
        <div class="flex flex-wrap gap-2">
            @foreach(session('results')['emails'] as $email)
                <span class="px-3 py-1 bg-white border border-blue-300 rounded-full text-sm text-blue-800">{{ $email }}</span>
            @endforeach
        </div>
    </div>
    @endif

    @if(count(session('results')['phones']) > 0)
    <div class="mt-4">
        <h4 class="text-sm font-medium text-blue-900 mb-2">Found Phones:</h4>
        <div class="flex flex-wrap gap-2">
            @foreach(session('results')['phones'] as $phone)
                <span class="px-3 py-1 bg-white border border-blue-300 rounded-full text-sm text-blue-800">{{ $phone }}</span>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endif

<div class="bg-white shadow rounded-lg p-6">
    <form action="{{ route('scraper.scrape') }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            <div>
                <label for="url" class="block text-sm font-medium text-gray-700">Website URL *</label>
                <input type="url" name="url" id="url" value="{{ old('url') }}" required
                    placeholder="https://example.com"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
                @error('url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Enter the full URL of the website you want to scrape</p>
            </div>

            <div>
                <label for="company_name" class="block text-sm font-medium text-gray-700">Company Name (Optional)</label>
                <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}"
                    placeholder="e.g., Example Inc."
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
                <p class="mt-1 text-sm text-gray-500">This will be added to the imported leads</p>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">How it works</h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <ul class="list-disc pl-5 space-y-1">
                                <li>The scraper will fetch the website content</li>
                                <li>Extract all email addresses and phone numbers</li>
                                <li>Automatically import unique emails as leads</li>
                                <li>Duplicate emails will be skipped</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                <i class="fas fa-spider mr-2"></i> Scrape Website
            </button>
        </div>
    </form>
</div>

<div class="mt-8 bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="{{ route('leads.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
            <i class="fas fa-users text-2xl text-indigo-600 mr-4"></i>
            <div>
                <h3 class="text-sm font-medium text-gray-900">View All Leads</h3>
                <p class="text-sm text-gray-500">See all imported leads</p>
            </div>
        </a>
        <a href="{{ route('campaigns.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
            <i class="fas fa-paper-plane text-2xl text-green-600 mr-4"></i>
            <div>
                <h3 class="text-sm font-medium text-gray-900">Create Campaign</h3>
                <p class="text-sm text-gray-500">Start an email campaign</p>
            </div>
        </a>
    </div>
</div>
@endsection
