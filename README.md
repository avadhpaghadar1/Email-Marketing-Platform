# Email Marketing Platform MVP

## Project Overview

A **fully functional** email marketing platform built with **PHP 8.3 and Laravel 11** for Titan Group Partners. This complete MVP includes authentication, email campaigns with modern templates, web scraping, account rotation, and responsive design.

### 🎯 Key Highlights
- ✅ **Complete Authentication System** - Custom designed login, register, forgot password pages
- ✅ **Modern Email Templates** - Beautiful gradient design for campaigns and notifications
- ✅ **Real Email Sending** - Configured with Mailtrap (production-ready)
- ✅ **Account Rotation** - Smart algorithm distributes emails across Outlook accounts
- ✅ **Fully Responsive** - Mobile-first design, works on all screen sizes
- ✅ **Professional UI** - Custom Tailwind CSS design with gradient themes
- ✅ **Web Scraping** - Extract leads from any website
- ✅ **Analytics Dashboard** - Real-time stats and activity tracking

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.3+
- Composer
- MySQL
- Node.js & npm (for frontend assets)

### Installation

```bash
# 1. Navigate to project
cd "D:\Titan Group\email-marketing-platform"

# 2. Install dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
# Edit .env with your database credentials

# 4. Generate app key
php artisan key:generate

# 5. Run migrations and seed database
php artisan migrate:fresh --seed

# 6. Start server
php artisan serve
```

**Access the platform:** http://localhost:8000

### Default Login Credentials
```
Email: admin@titangroup.com
Password: password123
```

---

## 📧 Email Configuration

The platform is configured with **Mailtrap** for testing. Emails send immediately (not queued).

### Current Configuration (.env)
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=7a95051fc3166c
MAIL_PASSWORD=d0ffcc7909f4e8
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="EmailPro"

QUEUE_CONNECTION=sync
```

### For Production (Real Outlook Accounts)
Update `.env` with Microsoft 365 SMTP:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.office365.com
MAIL_PORT=587
MAIL_USERNAME=your-outlook@email.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

---

## ✨ Features

### 1. 🔐 Authentication System
- **Custom Design** - Gradient background, modern UI matching platform
- **Login Page** - Email/password with remember me
- **Registration** - Create new accounts
- **Forgot Password** - Email reset link with modern template
- **Profile Management** - Update name, email, password
- **Account Deletion** - With confirmation modal

### 2. 📊 Dashboard
- **Stats Cards** - Total leads, campaigns, emails sent, active accounts
- **Recent Campaigns** - Last 5 campaigns with details
- **Activity Log** - Real-time email sending history
- **Quick Actions** - One-click access to create leads, campaigns, scrape websites
- **Fully Responsive** - 1 column mobile → 2 column tablet → 4 column desktop

### 3. 👥 Lead Management
- **CRUD Operations** - Create, read, update, delete leads
- **Fields** - Name, company, website, email, phone
- **Pagination** - 20 leads per page
- **Relationship Tracking** - View campaign history per lead
- **Import from Scraper** - Automatic lead creation from scraped data

### 4. 🕷️ Web Scraping
- **URL Input** - Scrape any website
- **Email Extraction** - Finds all email addresses
- **Phone Extraction** - Multiple formats (xxx-xxx-xxxx, (xxx) xxx-xxxx, etc.)
- **Auto-import** - Creates leads automatically
- **Duplicate Prevention** - Checks existing emails
- **Error Handling** - Graceful failures for unreachable sites

### 5. 📧 Email Campaign System
- **Create Campaigns** - Name, subject, HTML body
- **Modern Email Templates** - Purple gradient header, responsive design
- **Email Preview** - View how emails look before sending
- **Select Recipients** - Choose specific leads
- **Real Sending** - Actual emails via SMTP (not mocked)
- **Rate Limiting** - 1 second delay between emails
- **Status Tracking** - Draft, sending, sent
- **Campaign Logs** - Success/failure for each email

### 6. 📮 Email Template Features
**Campaign Emails:**
- Purple gradient header with EmailPro branding
- Personalized greeting with lead name
- HTML body content
- Social media icons (Facebook, Twitter, LinkedIn, Instagram)
- Unsubscribe links
- Professional footer
- Responsive design

**Notification Emails (Password Reset):**
- Same modern design
- Color-coded buttons (error=red, success=green, default=purple)
- Fallback URL in subcopy
- Mobile-friendly

### 7. 💼 Outlook Account Management
- **Add Multiple Accounts** - Unlimited Outlook/Microsoft 365 accounts
- **Daily Limits** - Set per-account sending limits
- **Active/Inactive Toggle** - Enable/disable accounts
- **Usage Tracking** - Real-time sent_today counter
- **Last Used Timestamp** - Track account rotation
- **Account Statistics** - View usage and availability

### 8. 🔄 Smart Account Rotation
**Algorithm:**
1. Filters active accounts only
2. Excludes accounts at daily limit
3. Selects account with lowest `sent_today` count
4. Updates counter after each send
5. Fair distribution across all accounts

**Example:**
```
Account A: 15/100 sent → Selected first
Account B: 45/150 sent → Selected second  
Account C: 180/200 sent → Selected third (if A & B unavailable)
```

### 9. 📱 Responsive Design
**Breakpoints:**
- **Mobile (< 640px)**: Single column, compact padding, hamburger menu
- **Tablet (640px - 1024px)**: 2-column grids, medium spacing
- **Desktop (> 1024px)**: 4-column grids, full spacing

**Mobile Navigation:**
- Hamburger menu icon
- Slide-out menu with all links
- User profile section
- Logout button

**Responsive Elements:**
- Dashboard stats (1→2→4 columns)
- Quick actions (2→4 columns)
- Forms stack on mobile
- Tables scroll horizontally
- Buttons full-width on mobile

---

## 🗂️ Database Schema

### Tables

**users**
- id, name, email, password, remember_token, timestamps

**leads**
- id, name, company, website, email (unique), phone, timestamps

**campaigns**
- id, name, subject, body, outlook_account_id, status, sent_count, timestamps

**outlook_accounts**
- id, email (unique), password (encrypted), daily_limit, sent_today, is_active, last_used_at, timestamps

**campaign_logs**
- id, campaign_id, lead_id, outlook_account_id, status, error_message, sent_at, timestamps

---

## 📁 Project Structure

```
email-marketing-platform/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/                      # Breeze authentication
│   │   ├── CampaignController.php     # Campaign CRUD + sending
│   │   ├── DashboardController.php    # Analytics & stats
│   │   ├── LeadController.php         # Lead management
│   │   ├── OutlookAccountController.php
│   │   ├── ProfileController.php      # User profile
│   │   └── ScraperController.php      # Web scraping
│   ├── Models/
│   │   ├── Campaign.php
│   │   ├── CampaignLog.php
│   │   ├── Lead.php
│   │   ├── OutlookAccount.php
│   │   └── User.php
│   └── Services/
│       ├── EmailCampaignService.php   # Email sending logic
│       └── WebScraperService.php      # Scraping logic
├── database/
│   ├── migrations/                    # All table schemas
│   └── seeders/
│       └── DatabaseSeeder.php         # Sample data
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php         # Main layout (responsive)
│       │   └── guest.blade.php       # Auth layout
│       ├── auth/                     # Login, register, password reset
│       ├── campaigns/                # Campaign views
│       ├── emails/
│       │   └── campaign.blade.php    # Modern email template
│       ├── leads/                    # Lead views
│       ├── outlook-accounts/         # Account views
│       ├── profile/
│       │   └── edit.blade.php       # Profile page
│       ├── scraper/
│       │   └── index.blade.php      # Scraper interface
│       ├── vendor/notifications/
│       │   └── email.blade.php      # Password reset email template
│       └── dashboard.blade.php      # Dashboard
└── routes/
    ├── web.php                      # Application routes
    └── auth.php                     # Auth routes (Breeze)
```

---

## 🎨 Design System

### Color Palette
- **Primary**: Indigo (#667eea to #764ba2 gradient)
- **Success**: Green (#10b981)
- **Error**: Red (#ef4444)
- **Warning**: Orange (#f97316)
- **Info**: Blue (#3b82f6)

### Typography
- **Headings**: 2xl-3xl, bold, gray-900
- **Body**: Base-lg, gray-600
- **Labels**: sm-base, medium, gray-700

### Components
- **Cards**: White background, shadow-md, rounded-lg
- **Buttons**: Indigo gradient, hover states, rounded-lg
- **Inputs**: Border, focus ring-2 ring-indigo-500
- **Icons**: Font Awesome 6.4.0

---

## 🔒 Security Features

- **Authentication Required** - All routes protected with middleware
- **CSRF Protection** - All forms include @csrf tokens
- **Password Hashing** - Bcrypt for user passwords
- **Email Validation** - Server-side validation
- **Input Sanitization** - Laravel's validation layer
- **SQL Injection Protection** - Eloquent ORM
- **XSS Protection** - Blade escaping {{ }}

---
```bash
php artisan key:generate
```

### Step 5: Run Migrations and Seeders
```bash
php artisan migrate:fresh --seed
```

### Step 6: Start Development Server
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Access the application at: **http://localhost:8000**

---

## Usage Guide

### Dashboard
- View real-time statistics
- Monitor recent campaigns and email activity
- Quick access to all features

### Managing Leads

**Add a New Lead:**
1. Navigate to **Leads** > **Add New Lead**
2. Fill in contact information (name and email are required)
3. Click **Create Lead**

**Import via Web Scraper:**
1. Navigate to **Web Scraper**
2. Enter a website URL (e.g., https://example.com)
3. Optionally enter company name
4. Click **Scrape Website**
5. Unique emails are automatically imported as leads

### Setting Up Outlook Accounts

1. Navigate to **Outlook Accounts** > **Add Account**
2. Enter Outlook email address
3. Enter password (use app-specific password if 2FA enabled)
4. Set daily send limit (recommended: 100-200)
5. Click **Add Account**

**Important Notes:**
- For Outlook accounts with 2FA, create an app-specific password
- Stay within Microsoft's sending limits (typically 300 emails/day for personal accounts)
- Test accounts before production use

### Creating and Sending Campaigns

**Create Campaign:**
1. Navigate to **Campaigns** > **Create Campaign**
2. Enter campaign name and email subject
3. Write email body (HTML supported)
4. Optionally select preferred Outlook account (or leave blank for auto-rotation)
5. Click **Create Campaign**

**Send Campaign:**
1. From Campaigns list, click the paper plane icon on a draft campaign
2. Select leads to include (use Select All for convenience)
3. Click **Send Campaign**
4. System automatically rotates through available Outlook accounts
5. View results and logs in campaign details

### Understanding Account Rotation

The system implements smart account rotation:

1. **Selection**: When sending emails, the system finds the active account with the lowest `sent_today` count that hasn't reached its `daily_limit`

2. **Distribution**: Emails are distributed across accounts based on availability:
   - Account A (15/100 sent) → Selected first
   - Account B (45/150 sent) → Selected second
   - Account C (180/200 sent) → Selected third

3. **Limit Enforcement**: When an account reaches its limit, it's automatically skipped until the daily counter resets

4. **Real-time Updates**: After each email, the account's `sent_today` count increments and `last_used_at` timestamp updates

---

## Project Structure

```
email-marketing-platform/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── CampaignController.php
│   │       ├── DashboardController.php
│   │       ├── LeadController.php
│   │       ├── OutlookAccountController.php
│   │       └── ScraperController.php
│   ├── Models/
│   │   ├── Campaign.php
│   │   ├── CampaignLog.php
│   │   ├── Lead.php
│   │   └── OutlookAccount.php
│   └── Services/
│       ├── EmailCampaignService.php
│       └── WebScraperService.php
├── database/
│   ├── migrations/
│   │   ├── 2025_12_22_055515_create_leads_table.php
│   │   ├── 2025_12_22_055528_create_campaigns_table.php
│   │   ├── 2025_12_22_055538_create_outlook_accounts_table.php
│   │   └── 2025_12_22_055547_create_campaign_logs_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── campaigns/
│       ├── leads/
│       ├── outlook-accounts/
│       ├── scraper/
│       └── dashboard.blade.php
└── routes/
    └── web.php
```

---

## Architecture & Key Decisions

### MVC with Service Layer Pattern
- **Controllers**: Handle HTTP requests and responses
- **Models**: Eloquent ORM for database interactions
- **Services**: Business logic for email sending and web scraping
- **Views**: Blade templates for the UI

### Database Design
- **Normalized schema** with proper foreign keys
- **Cascade deletes** for data integrity
- **Indexes** on frequently queried columns (email, status)
- **Timestamps** for audit trail

### Security Considerations
- **Password encryption** using bcrypt for Outlook credentials
- **SQL injection protection** via Eloquent ORM
- **CSRF protection** on all forms
- **Input validation** on all user inputs
- **Email uniqueness** constraints

### Email Sending (Mocked for Demo)
The current implementation **mocks** actual email sending for demonstration:
- Logs email sends to Laravel log file
- Updates database with sent status
- Simulates sending delay (0.1 seconds)

**For Production:**
- Configure Laravel Mail with actual Outlook SMTP settings
- Or integrate Microsoft Graph API for better reliability
- Implement queue system for background processing
- Add retry logic for failed sends

### Web Scraping
- Uses Guzzle HTTP client for fetching web pages
- Regex patterns for extracting emails and phone numbers
- Filters out common test/example emails
- Handles various phone number formats
- Error handling for unreachable websites

---

## Sample Data

The database seeder creates:
- **5 sample leads** with realistic data
- **3 Outlook accounts** with different usage levels
- **2 campaigns** (1 draft, 1 sent)

---

## API Endpoints (Routes)

| Method | URI | Description |
|--------|-----|-------------|
| GET | / | Dashboard home page |
| GET | /leads | List all leads |
| GET | /leads/create | Lead creation form |
| POST | /leads | Store new lead |
| GET | /leads/{id} | View lead details |
| GET | /leads/{id}/edit | Edit lead form |
| PUT | /leads/{id} | Update lead |
| DELETE | /leads/{id} | Delete lead |
| GET | /campaigns | List all campaigns |
| GET | /campaigns/create | Campaign creation form |
| POST | /campaigns | Store new campaign |
| GET | /campaigns/{id} | View campaign details |
| GET | /campaigns/{id}/edit | Edit campaign form |
| PUT | /campaigns/{id} | Update campaign |
| DELETE | /campaigns/{id} | Delete campaign |
| GET | /campaigns/{id}/select-leads | Lead selection for sending |
| POST | /campaigns/{id}/send | Send campaign to selected leads |
| GET | /outlook-accounts | List all accounts |
| GET | /outlook-accounts/create | Account creation form |
| POST | /outlook-accounts | Store new account |
| GET | /outlook-accounts/{id} | View account details |
| GET | /outlook-accounts/{id}/edit | Edit account form |
| PUT | /outlook-accounts/{id} | Update account |
| DELETE | /outlook-accounts/{id} | Delete account |
| GET | /scraper | Web scraper interface |
| POST | /scraper/scrape | Execute web scraping |

---

## 💡 Advanced Features

### Account Rotation Algorithm

```php
// EmailCampaignService.php
protected function getAvailableOutlookAccount(): ?OutlookAccount
{
    return OutlookAccount::where('is_active', true)
        ->whereRaw('sent_today < daily_limit')
        ->orderBy('sent_today', 'asc')
        ->orderBy('last_used_at', 'asc')
        ->first();
}
```

**Logic Flow:**
1. Query active accounts only
2. Filter out accounts at daily limit
3. Sort by sent_today ascending (lowest first)
4. Secondary sort by last_used_at (fairness)
5. Return best available account

**Example Scenario:**
```
Available Accounts:
- Account A: 15/100 sent, last used 2 hours ago
- Account B: 15/100 sent, last used 1 hour ago  
- Account C: 50/150 sent, last used 30 min ago

Selection: Account A (same sent count as B, but older last_used)
```

### Email Template System

**Campaign Template** (`resources/views/emails/campaign.blade.php`):
- Modern gradient header
- Personalized greeting
- HTML body content
- Optional CTA button
- Social links
- Unsubscribe footer
- Responsive CSS

**Notification Template** (`resources/views/vendor/notifications/email.blade.php`):
- Same design language
- Dynamic button colors
- Subcopy for URL fallback
- Used for password reset, etc.

### Web Scraping Engine

```php
// WebScraperService.php
public function scrape(string $url): array
{
    // 1. Fetch HTML with Guzzle
    // 2. Extract emails with regex
    // 3. Extract phones with regex
    // 4. Filter test/example emails
    // 5. Return unique results
}
```

**Email Regex:**
```regex
/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/
```

**Phone Regex:**
```regex
/(\+?\d{1,3}[-.]?)?\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}/
```

---

## 🎓 Learning Resources

### Laravel Concepts Used
- **Eloquent ORM** - Models and relationships
- **Blade Templates** - View rendering
- **Middleware** - Authentication
- **Service Layer** - Business logic
- **Form Validation** - Input sanitization
- **Migration System** - Database versioning
- **Seeding** - Sample data
- **Mail System** - Email sending

### Design Patterns
- **MVC** - Model-View-Controller
- **Service Layer** - Business logic separation
- **Repository Pattern** - Data access abstraction
- **Dependency Injection** - Service resolution

---

## 📈 Performance Considerations

### Current Implementation
- **Synchronous sending** - Emails sent one by one
- **1 second delay** - Prevents rate limiting
- **No queue** - QUEUE_CONNECTION=sync
- **Good for**: Testing, small campaigns (< 100 emails)

### Production Recommendations
```bash
# 1. Enable queues
QUEUE_CONNECTION=database

# 2. Run queue worker
php artisan queue:work

# 3. Monitor failed jobs
php artisan queue:failed

# 4. Implement scheduler for daily resets
# Add to App\Console\Kernel.php:
$schedule->call(function () {
    OutlookAccount::query()->update(['sent_today' => 0]);
})->daily();
```

---

## 🔮 Future Enhancements

### Planned Features
- [ ] CSV import/export for leads
- [ ] Email templates library
- [ ] Variable substitution ({{name}}, {{company}})
- [ ] Email scheduling
- [ ] A/B testing
- [ ] Click tracking
- [ ] Open rate tracking
- [ ] Bounce handling
- [ ] Lead segmentation
- [ ] Tags and categories
- [ ] API access
- [ ] Multi-tenant support

---

## 🙏 Acknowledgments

**Built for**: Titan Group Partners  
**Framework**: Laravel 11  
**PHP Version**: 8.3  
**Database**: MySQL  
**Frontend**: Tailwind CSS, Alpine.js, Font Awesome  
**Email Testing**: Mailtrap  

---

## 📄 License

This project was created as a technical assessment for Titan Group Partners.

---

## 📞 Support

For questions or issues:
- Review documentation above
- Check troubleshooting section
- Verify .env configuration
- Check logs in `storage/logs/laravel.log`

---

**Built with ❤️ for Titan Group Partners**

**Ready to deploy and scale!** 🚀
