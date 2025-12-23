<?php

namespace App\Http\Controllers;

use App\Models\OutlookAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OutlookAccountController extends Controller
{
    public function index()
    {
        $accounts = OutlookAccount::latest()->paginate(20);
        return view('outlook-accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('outlook-accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:outlook_accounts,email',
            'password' => 'required|string|min:6',
            'daily_limit' => 'required|integer|min:1|max:500',
        ]);

        // In production, encrypt the password properly
        $validated['password'] = bcrypt($validated['password']);
        $validated['is_active'] = true;
        $validated['sent_today'] = 0;

        OutlookAccount::create($validated);

        return redirect()->route('outlook-accounts.index')
            ->with('success', 'Outlook account added successfully!');
    }

    public function show(OutlookAccount $outlookAccount)
    {
        $outlookAccount->load(['campaignLogs' => function($query) {
            $query->latest()->limit(50);
        }]);
        return view('outlook-accounts.show', compact('outlookAccount'));
    }

    public function edit(OutlookAccount $outlookAccount)
    {
        return view('outlook-accounts.edit', compact('outlookAccount'));
    }

    public function update(Request $request, OutlookAccount $outlookAccount)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:outlook_accounts,email,' . $outlookAccount->id,
            'password' => 'nullable|string|min:6',
            'daily_limit' => 'required|integer|min:1|max:500',
            'is_active' => 'required|boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $outlookAccount->update($validated);

        return redirect()->route('outlook-accounts.index')
            ->with('success', 'Outlook account updated successfully!');
    }

    public function destroy(OutlookAccount $outlookAccount)
    {
        $outlookAccount->delete();

        return redirect()->route('outlook-accounts.index')
            ->with('success', 'Outlook account deleted successfully!');
    }
}

