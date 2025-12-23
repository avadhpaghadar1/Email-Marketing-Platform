<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\OutlookAccountController;
use App\Http\Controllers\ScraperController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Protected routes - require authentication
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Leads
    Route::resource('leads', LeadController::class);

    // Campaigns
    Route::resource('campaigns', CampaignController::class);
    Route::get('campaigns/{campaign}/select-leads', [CampaignController::class, 'selectLeads'])->name('campaigns.select-leads');
    Route::post('campaigns/{campaign}/send', [CampaignController::class, 'send'])->name('campaigns.send');
    Route::get('campaigns/{campaign}/preview', [CampaignController::class, 'preview'])->name('campaigns.preview');

    // Outlook Accounts
    Route::resource('outlook-accounts', OutlookAccountController::class);

    // Web Scraper
    Route::get('scraper', [ScraperController::class, 'index'])->name('scraper.index');
    Route::post('scraper/scrape', [ScraperController::class, 'scrape'])->name('scraper.scrape');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

