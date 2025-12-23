<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\WebScraperService;
use Illuminate\Http\Request;

class ScraperController extends Controller
{
    protected $scraperService;

    public function __construct(WebScraperService $scraperService)
    {
        $this->scraperService = $scraperService;
    }

    public function index()
    {
        return view('scraper.index');
    }

    public function scrape(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required|url',
            'company_name' => 'nullable|string|max:255',
        ]);

        $scrapedData = $this->scraperService->scrapeWebsite($validated['url']);

        $results = [
            'emails' => $scrapedData['emails'],
            'phones' => $scrapedData['phones'],
            'imported' => 0,
        ];

        // Automatically import unique emails as leads
        foreach ($scrapedData['emails'] as $email) {
            try {
                // Extract name from email (before @)
                $name = explode('@', $email)[0];
                $name = ucwords(str_replace(['.', '_', '-'], ' ', $name));

                Lead::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'company' => $validated['company_name'] ?? parse_url($validated['url'], PHP_URL_HOST),
                        'website' => $validated['url'],
                        'phone' => $scrapedData['phones'][0] ?? null,
                    ]
                );
                $results['imported']++;
            } catch (\Exception $e) {
                // Skip if email already exists or other error
            }
        }

        return redirect()->route('scraper.index')
            ->with('results', $results)
            ->with('success', "Scraping completed! Found {$results['imported']} unique emails.");
    }
}
