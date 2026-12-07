<?php

use App\Services\BillingService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Creates the subscription bills that are coming due.
Artisan::command('bills:generate', function (BillingService $billing) {
    $count = $billing->generateDueBills();
    $this->info("Created {$count} new bill(s).");
})->purpose('Create subscription bills that are coming due');

// Marks unpaid bills past their due date as overdue.
Artisan::command('bills:mark-overdue', function (BillingService $billing) {
    $count = $billing->markOverdue();
    $this->info("Marked {$count} bill(s) as overdue.");
})->purpose('Mark unpaid bills past their due date as overdue');

// Scheduled runs (needs "php artisan schedule:work" locally, or one cron entry on the server).
Schedule::command('bills:mark-overdue')->dailyAt('00:30');
Schedule::command('bills:generate')->dailyAt('06:00');