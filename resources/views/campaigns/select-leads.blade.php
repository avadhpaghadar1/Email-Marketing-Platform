@extends('layouts.app')

@section('title', 'Select Leads for Campaign')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Send Campaign: {{ $campaign->name }}</h1>
    <p class="mt-2 text-sm text-gray-600">Select leads to send this campaign to</p>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <form action="{{ route('campaigns.send', $campaign) }}" method="POST">
        @csrf
        
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Available Leads ({{ $leads->count() }})</h3>
                <p class="text-sm text-gray-500">Select the leads you want to include in this campaign</p>
            </div>
            <div>
                <button type="button" onclick="selectAll()" class="text-sm text-indigo-600 hover:text-indigo-800 mr-3">Select All</button>
                <button type="button" onclick="deselectAll()" class="text-sm text-gray-600 hover:text-gray-800">Deselect All</button>
            </div>
        </div>

        @if($leads->count() > 0)
            <div class="border rounded-md divide-y max-h-96 overflow-y-auto">
                @foreach($leads as $lead)
                <label class="flex items-center p-4 hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="lead_ids[]" value="{{ $lead->id }}" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded lead-checkbox">
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $lead->name }}</p>
                        <p class="text-sm text-gray-500">{{ $lead->email }} @if($lead->company) | {{ $lead->company }} @endif</p>
                    </div>
                </label>
                @endforeach
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('campaigns.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                    <i class="fas fa-paper-plane mr-2"></i> Send Campaign
                </button>
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-users text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-500">No leads available. <a href="{{ route('leads.create') }}" class="text-indigo-600 hover:text-indigo-800">Add some leads first</a></p>
            </div>
        @endif
    </form>
</div>

<script>
function selectAll() {
    document.querySelectorAll('.lead-checkbox').forEach(checkbox => checkbox.checked = true);
}

function deselectAll() {
    document.querySelectorAll('.lead-checkbox').forEach(checkbox => checkbox.checked = false);
}
</script>
@endsection
