<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Campaign;
use App\Models\OutlookAccount;
use App\Models\CampaignLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_leads' => Lead::count(),
            'total_campaigns' => Campaign::count(),
            'total_emails_sent' => CampaignLog::where('status', 'sent')->count(),
            'active_outlook_accounts' => OutlookAccount::where('is_active', true)->count(),
        ];

        $recentCampaigns = Campaign::with('outlookAccount')
            ->latest()
            ->limit(5)
            ->get();

        $recentLogs = CampaignLog::with(['campaign', 'lead', 'outlookAccount'])
            ->latest('sent_at')
            ->limit(10)
            ->get();

        $campaignStats = Campaign::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->get();

        return view('dashboard', compact('stats', 'recentCampaigns', 'recentLogs', 'campaignStats'));
    }
}
