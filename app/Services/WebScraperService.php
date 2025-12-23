<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use DOMDocument;
use DOMXPath;

class WebScraperService
{
    public function scrapeWebsite(string $url): array
    {
        $data = [
            'emails' => [],
            'phones' => [],
        ];

        try {
            // Add http:// if no protocol specified
            if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
                $url = "http://" . $url;
            }

            $response = Http::timeout(10)->get($url);
            
            if (!$response->successful()) {
                return $data;
            }

            $html = $response->body();

            // Extract emails
            preg_match_all('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $html, $emails);
            $data['emails'] = array_values(array_unique($emails[0]));

            // Extract phone numbers (various formats)
            preg_match_all('/(\+?1[-.\s]?)?\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}/', $html, $phones);
            $data['phones'] = array_values(array_unique($phones[0]));

            // Clean up phone numbers
            $data['phones'] = array_map(function($phone) {
                return preg_replace('/[^0-9+]/', '', $phone);
            }, $data['phones']);

            // Remove common non-email patterns
            $data['emails'] = array_filter($data['emails'], function($email) {
                $excludePatterns = ['@example.com', '@test.com', 'noreply@', 'no-reply@'];
                foreach ($excludePatterns as $pattern) {
                    if (stripos($email, $pattern) !== false) {
                        return false;
                    }
                }
                return true;
            });

        } catch (\Exception $e) {
            // Return empty data on error
        }

        return $data;
    }
}
