<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Lead;
use App\Models\OutlookAccount;
use App\Services\EmailCampaignService;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::with('outlookAccount')->latest()->paginate(20);
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $outlookAccounts = OutlookAccount::where('is_active', true)->get();
        return view('campaigns.create', compact('outlookAccounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'outlook_account_id' => 'nullable|exists:outlook_accounts,id',
        ]);

        $validated['status'] = 'draft';
        $validated['sent_count'] = 0;

        Campaign::create($validated);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign created successfully!');
    }

    public function show(Campaign $campaign)
    {
        $campaign->load(['campaignLogs.lead', 'campaignLogs.outlookAccount']);
        return view('campaigns.show', compact('campaign'));
    }

    public function edit(Campaign $campaign)
    {
        $outlookAccounts = OutlookAccount::where('is_active', true)->get();
        return view('campaigns.edit', compact('campaign', 'outlookAccounts'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'outlook_account_id' => 'nullable|exists:outlook_accounts,id',
        ]);

        $campaign->update($validated);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign updated successfully!');
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign deleted successfully!');
    }

    public function send(Request $request, Campaign $campaign, EmailCampaignService $emailService)
    {
        $validated = $request->validate([
            'lead_ids' => 'required|array',
            'lead_ids.*' => 'exists:leads,id',
        ]);

        $campaign->update(['status' => 'sending']);

        $results = $emailService->sendCampaign($campaign, $validated['lead_ids']);

        $campaign->update(['status' => 'sent']);

        return redirect()->route('campaigns.show', $campaign)
            ->with('success', "Campaign sent! {$results['sent']} emails sent, {$results['failed']} failed.");
    }

    public function selectLeads(Campaign $campaign)
    {
        $leads = Lead::latest()->get();
        return view('campaigns.select-leads', compact('campaign', 'leads'));
    }

    public function preview(Campaign $campaign)
    {
        // Preview email with sample lead data
        $lead = Lead::first() ?? new Lead([
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]);
        
        $outlookAccount = OutlookAccount::first() ?? new OutlookAccount([
            'email' => 'sender@outlook.com'
        ]);

        return view('emails.campaign', compact('campaign', 'lead', 'outlookAccount'));
    }
}

