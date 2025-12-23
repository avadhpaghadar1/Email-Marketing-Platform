@extends('layouts.app')

@section('title', 'Add Outlook Account')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Add Outlook Account</h1>
    <p class="mt-2 text-sm text-gray-600">Configure a new email sending account</p>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <form action="{{ route('outlook-accounts.store') }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Outlook Email *</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    placeholder="example@outlook.com"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password *</label>
                <input type="password" name="password" id="password" required
                    placeholder="Enter account password"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Password is encrypted and stored securely</p>
            </div>

            <div>
                <label for="daily_limit" class="block text-sm font-medium text-gray-700">Daily Send Limit *</label>
                <input type="number" name="daily_limit" id="daily_limit" value="{{ old('daily_limit', 100) }}" required
                    min="1" max="500"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
                @error('daily_limit')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Recommended: 100-200 emails per day for Outlook accounts</p>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Important Notes</h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <ul class="list-disc pl-5 space-y-1">
                                <li>Use app-specific passwords if 2FA is enabled</li>
                                <li>Stay within Microsoft's sending limits to avoid account suspension</li>
                                <li>Test the account before using in production campaigns</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('outlook-accounts.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                <i class="fas fa-save mr-2"></i> Add Account
            </button>
        </div>
    </form>
</div>
@endsection
