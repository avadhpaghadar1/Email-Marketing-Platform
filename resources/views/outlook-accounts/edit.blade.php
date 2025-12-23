@extends('layouts.app')

@section('title', 'Edit Outlook Account')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Edit Outlook Account</h1>
    <p class="mt-2 text-sm text-gray-600">Update account settings</p>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <form action="{{ route('outlook-accounts.update', $outlookAccount) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Outlook Email *</label>
                <input type="email" name="email" id="email" value="{{ old('email', $outlookAccount->email) }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password (Leave blank to keep current)</label>
                <input type="password" name="password" id="password"
                    placeholder="Enter new password to change"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
                <p class="mt-1 text-sm text-gray-500">Only fill this field if you want to change the password</p>
            </div>

            <div>
                <label for="daily_limit" class="block text-sm font-medium text-gray-700">Daily Send Limit *</label>
                <input type="number" name="daily_limit" id="daily_limit" value="{{ old('daily_limit', $outlookAccount->daily_limit) }}" required
                    min="1" max="500"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
            </div>

            <div>
                <label class="flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $outlookAccount->is_active) ? 'checked' : '' }}
                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-700">Account is Active</span>
                </label>
                <p class="mt-1 text-sm text-gray-500">Inactive accounts won't be used for sending emails</p>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('outlook-accounts.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                <i class="fas fa-save mr-2"></i> Update Account
            </button>
        </div>
    </form>
</div>
@endsection
