<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\SyncCjStock;
use App\Jobs\SyncCjOrderStatuses;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ─── CJ Dropshipping Scheduled Jobs ───────────────────────────────────────────

// Sync order statuses every 30 minutes
Schedule::job(new SyncCjOrderStatuses)->everyThirtyMinutes()->name('cj-order-sync')->withoutOverlapping();

// Sync stock every 6 hours
Schedule::job(new SyncCjStock)->everySixHours()->name('cj-stock-sync')->withoutOverlapping();
