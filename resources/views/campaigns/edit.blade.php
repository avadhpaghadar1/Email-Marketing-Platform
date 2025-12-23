@extends('layouts.app')

@section('title', 'Edit Campaign')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Edit Campaign</h1>
    <p class="mt-2 text-sm text-gray-600">Update campaign details</p>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <form action="{{ route('campaigns.update', $campaign) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Campaign Name *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $campaign->name) }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
            </div>

            <div>
                <label for="subject" class="block text-sm font-medium text-gray-700">Email Subject *</label>
                <input type="text" name="subject" id="subject" value="{{ old('subject', $campaign->subject) }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
            </div>

            <div>
                <label for="body" class="block text-sm font-medium text-gray-700">Email Body *</label>
                <textarea name="body" id="body" rows="10" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">{{ old('body', $campaign->body) }}</textarea>
            </div>

            <div>
                <label for="outlook_account_id" class="block text-sm font-medium text-gray-700">Preferred Outlook Account (Optional)</label>
                <select name="outlook_account_id" id="outlook_account_id"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    style="border: 1px solid #d1d5db; padding: 0.5rem;">
                    <option value="">Auto-select (Recommended)</option>
                    @foreach($outlookAccounts as $account)
                        <option value="{{ $account->id }}" {{ old('outlook_account_id', $campaign->outlook_account_id) == $account->id ? 'selected' : '' }}>
                            {{ $account->email }} ({{ $account->sent_today }}/{{ $account->daily_limit }} sent today)
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('campaigns.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                <i class="fas fa-save mr-2"></i> Update Campaign
            </button>
        </div>
    </form>
</div>
@endsection
