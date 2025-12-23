@extends('layouts.app')

@section('title', 'Create Campaign')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Create Campaign</h1>
    <p class="mt-2 text-sm text-gray-600">Create a new email campaign</p>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <form action="{{ route('campaigns.store') }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Campaign Name *</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="subject" class="block text-sm font-medium text-gray-700">Email Subject *</label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
                @error('subject')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="body" class="block text-sm font-medium text-gray-700">Email Body *</label>
                <textarea name="body" id="body" rows="10" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">{{ old('body') }}</textarea>
                @error('body')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">HTML is supported</p>
            </div>

            <div>
                <label for="outlook_account_id" class="block text-sm font-medium text-gray-700">Preferred Outlook Account (Optional)</label>
                <select name="outlook_account_id" id="outlook_account_id"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
                    <option value="">Auto-select (Recommended)</option>
                    @foreach($outlookAccounts as $account)
                        <option value="{{ $account->id }}" {{ old('outlook_account_id') == $account->id ? 'selected' : '' }}>
                            {{ $account->email }} ({{ $account->sent_today }}/{{ $account->daily_limit }} sent today)
                        </option>
                    @endforeach
                </select>
                @error('outlook_account_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Leave empty for automatic rotation based on limits</p>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('campaigns.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                <i class="fas fa-save mr-2"></i> Create Campaign
            </button>
        </div>
    </form>
</div>
@endsection
