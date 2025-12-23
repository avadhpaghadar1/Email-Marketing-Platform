<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Lead;
use App\Models\OutlookAccount;
use App\Models\Campaign;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create sample leads
        Lead::create([
            'name' => 'John Smith',
            'email' => 'john.smith@example.com',
            'company' => 'Acme Corp',
            'website' => 'https://acme.example.com',
            'phone' => '+1-555-0101',
        ]);

        Lead::create([
            'name' => 'Jane Doe',
            'email' => 'jane.doe@techstart.com',
            'company' => 'TechStart Inc',
            'website' => 'https://techstart.example.com',
            'phone' => '+1-555-0102',
        ]);

        Lead::create([
            'name' => 'Bob Johnson',
            'email' => 'bob.johnson@business.com',
            'company' => 'Business Solutions LLC',
            'website' => 'https://business.example.com',
            'phone' => '+1-555-0103',
        ]);

        Lead::create([
            'name' => 'Alice Williams',
            'email' => 'alice.williams@startup.io',
            'company' => 'Startup Ventures',
            'website' => 'https://startup.example.io',
            'phone' => '+1-555-0104',
        ]);

        Lead::create([
            'name' => 'Charlie Brown',
            'email' => 'charlie.brown@enterprise.com',
            'company' => 'Enterprise Group',
            'website' => 'https://enterprise.example.com',
            'phone' => '+1-555-0105',
        ]);

        // Create sample Outlook accounts
        OutlookAccount::create([
            'email' => 'sender1@outlook.com',
            'password' => bcrypt('password123'),
            'daily_limit' => 100,
            'sent_today' => 15,
            'is_active' => true,
        ]);

        OutlookAccount::create([
            'email' => 'sender2@outlook.com',
            'password' => bcrypt('password123'),
            'daily_limit' => 150,
            'sent_today' => 45,
            'is_active' => true,
        ]);

        OutlookAccount::create([
            'email' => 'sender3@outlook.com',
            'password' => bcrypt('password123'),
            'daily_limit' => 200,
            'sent_today' => 180,
            'is_active' => true,
        ]);

        // Create sample campaign
        Campaign::create([
            'name' => 'Welcome Campaign',
            'subject' => 'Welcome to Our Platform!',
            'body' => "Hi there,\n\nWe're excited to have you on board! This is a sample welcome email campaign.\n\nBest regards,\nThe Team",
            'status' => 'draft',
            'sent_count' => 0,
        ]);

        Campaign::create([
            'name' => 'Product Launch',
            'subject' => 'Introducing Our New Product',
            'body' => "Hello,\n\nWe're thrilled to announce the launch of our new product! Check it out today.\n\nCheers,\nProduct Team",
            'status' => 'sent',
            'sent_count' => 25,
        ]);
    }
}

