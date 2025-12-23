@extends('layouts.app')

@section('title', 'View Lead')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ $lead->name }}</h1>
        <p class="mt-2 text-sm text-gray-600">Lead details</p>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('leads.edit', $lead) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
            <i class="fas fa-edit mr-2"></i> Edit
        </a>
        <form action="{{ route('leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                <i class="fas fa-trash mr-2"></i> Delete
            </button>
        </form>
    </div>
</div>

<div class="bg-white shadow rounded-lg p-6">
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div>
            <h3 class="text-sm font-medium text-gray-500">Name</h3>
            <p class="mt-1 text-sm text-gray-900">{{ $lead->name }}</p>
        </div>

        <div>
            <h3 class="text-sm font-medium text-gray-500">Email</h3>
            <p class="mt-1 text-sm text-gray-900">
                <a href="mailto:{{ $lead->email }}" class="text-indigo-600 hover:text-indigo-800">{{ $lead->email }}</a>
            </p>
        </div>

        <div>
            <h3 class="text-sm font-medium text-gray-500">Company</h3>
            <p class="mt-1 text-sm text-gray-900">{{ $lead->company ?? '-' }}</p>
        </div>

        <div>
            <h3 class="text-sm font-medium text-gray-500">Phone</h3>
            <p class="mt-1 text-sm text-gray-900">{{ $lead->phone ?? '-' }}</p>
        </div>

        <div class="sm:col-span-2">
            <h3 class="text-sm font-medium text-gray-500">Website</h3>
            <p class="mt-1 text-sm text-gray-900">
                @if($lead->website)
                    <a href="{{ $lead->website }}" target="_blank" class="text-indigo-600 hover:text-indigo-800">{{ $lead->website }}</a>
                @else
                    -
                @endif
            </p>
        </div>

        <div>
            <h3 class="text-sm font-medium text-gray-500">Created At</h3>
            <p class="mt-1 text-sm text-gray-900">{{ $lead->created_at->format('M d, Y h:i A') }}</p>
        </div>

        <div>
            <h3 class="text-sm font-medium text-gray-500">Updated At</h3>
            <p class="mt-1 text-sm text-gray-900">{{ $lead->updated_at->format('M d, Y h:i A') }}</p>
        </div>
    </div>
</div>
@endsection
