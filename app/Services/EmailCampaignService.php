<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Lead;
use App\Models\OutlookAccount;
use App\Models\CampaignLog;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailCampaignService
{
    public function sendCampaign(Campaign $campaign, array $leadIds): array
    {
        $results = [
            'sent' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        $leads = Lead::whereIn('id', $leadIds)->get();
        
        foreach ($leads as $lead) {
            try {
                // Get available Outlook account using rotation logic
                $outlookAccount = $this->getAvailableOutlookAccount();
                
                if (!$outlookAccount) {
                    $results['failed']++;
                    $results['errors'][] = "No available Outlook accounts for lead {$lead->email}";
                    continue;
                }

                // Send email
                $this->sendEmail($outlookAccount, $lead, $campaign);

                // Log success
                CampaignLog::create([
                    'campaign_id' => $campaign->id,
                    'lead_id' => $lead->id,
                    'outlook_account_id' => $outlookAccount->id,
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);

                // Update account usage
                $outlookAccount->increment('sent_today');
                $outlookAccount->update(['last_used_at' => now()]);
                
                // Update campaign sent count
                $campaign->increment('sent_count');

                $results['sent']++;

                // Add delay to avoid rate limiting (1 second between emails)
                sleep(1);

            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = "Failed to send to {$lead->email}: " . $e->getMessage();
                
                // Log failure
                CampaignLog::create([
                    'campaign_id' => $campaign->id,
                    'lead_id' => $lead->id,
                    'outlook_account_id' => $outlookAccount->id ?? null,
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                    'sent_at' => now(),
                ]);
            }
        }

        return $results;
    }

    protected function getAvailableOutlookAccount(): ?OutlookAccount
    {
        // Find an account that hasn't reached its daily limit
        $account = OutlookAccount::where('is_active', true)
            ->whereRaw('sent_today < daily_limit')
            ->orderBy('sent_today', 'asc')
            ->orderBy('last_used_at', 'asc')
            ->first();

        return $account;
    }

    protected function sendEmail(OutlookAccount $outlookAccount, Lead $lead, Campaign $campaign): void
    {
        // REAL EMAIL SENDING - Using Laravel Mail with SMTP (Mailtrap for testing)
        
        Log::info("Sending email from {$outlookAccount->email} to {$lead->email}", [
            'campaign' => $campaign->name,
            'subject' => $campaign->subject,
        ]);

        // Send email directly with modern template (NOT queued)
        Mail::send('emails.campaign', [
            'campaign' => $campaign,
            'lead' => $lead,
            'outlookAccount' => $outlookAccount
        ], function ($message) use ($outlookAccount, $lead, $campaign) {
            $message->from($outlookAccount->email, 'EmailPro Marketing')
                    ->to($lead->email, $lead->name)
                    ->subject($campaign->subject);
        });
    }

    public function resetDailyCounts(): void
    {
        // Reset sent_today for all accounts (would run via scheduler)
        OutlookAccount::query()->update(['sent_today' => 0]);
    }
}
